<?php

namespace App\Services;

use App\Models\Room;
use App\Models\PatientInfo;
use App\Models\Appointment;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Mpdf\Mpdf;
use App\Services\FCMService;

class AppointmentGroupService
{
    // ==========================================
    // 1. قسم إنشاء الحجوزات
    // ==========================================

    public function calculateAppointmentDate($dayName)
    {
        $daysMap = [
            'saturday' => 'Saturday',
            'sunday' => 'Sunday',
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
        ];

        $englishDay = $daysMap[strtolower($dayName)] ?? $dayName;
        $date = Carbon::today();

        if (strtolower($date->format('l')) !== strtolower($englishDay)) {
            $date->next($englishDay);
        }

        return $date;
    }

    public function create(array $data)
    {
        $room = Room::with('beds')->findOrFail($data['room_id']);
        $data['appointment_date'] = $this->calculateAppointmentDate($room->day);


        $patients = PatientInfo::with('user')->whereIn('id', $data['patients_info_ids'])->get();

        $this->validatePatients($patients, $room, $data['appointment_date']);

        if (isset($data['nurse_id'])) {
            $nurseConflict = Appointment::where('nurse_id', $data['nurse_id'])
                ->whereDate('appointment_date', $data['appointment_date'])
                ->whereRaw('ABS(TIME_TO_SEC(TIMEDIFF(appointment_time, ?)) / 60) < 240', [$room->appointment_time])
                ->where(function ($q) use ($room) {
                    $q->whereRaw('ABS(TIME_TO_SEC(TIMEDIFF(appointment_time, ?)) / 60) > 0', [$room->appointment_time])
                      ->orWhereHas('bed', function ($q2) use ($room) {
                          $q2->where('room_id', '!=', $room->id);
                      });
                })
                ->exists();

            if ($nurseConflict) {
                throw ValidationException::withMessages([
                    'nurse_id' => 'الممرض مرتبط بالفعل بموعد في غرفة أخرى في هذه الفترة.'
                ]);
            }
        }

        return DB::transaction(function () use ($data, $room, $patients) {

            $beds = $room->beds()
                ->whereDoesntHave('appointments', function ($q) use ($data) {
                    $q->whereDate('appointment_date', $data['appointment_date']);
                })
                ->get();

            $appointments = [];

            foreach ($patients as $i => $patient) {

                if (!isset($beds[$i])) {
                    throw ValidationException::withMessages([
                        'room_id' => 'لا توجد أسرة كافية في هذه الغرفة للمرضى المحددين.'
                    ]);
                }

                $app = Appointment::create([
                    'patients_info_id' => $patient->id,
                    'bed_id'           => $beds[$i]->id,
                    'nurse_id'         => $data['nurse_id'],
                    'appointment_date' => $data['appointment_date'],
                    'appointment_time' => $room->appointment_time,
                    'state'            => 'pending',
                    'notes'            => $data['notes'] ?? null,
                ]);

                $appointments[] = $app;

                // إرسال إشعار للمريض
                if ($patient->user && $patient->user->fcm_token) {
                    FCMService::send(
                        $patient->user->fcm_token,
                        "تم إضافة موعد جديد",
                        "عزيزي {$patient->user->name}، تم حجز موعد لك في الغرفة {$room->room_number}.",
                        ['type' => 'appointment_added', 'appointment_id' => $app->id]
                    );
                }
            }

            // إرسال إشعار للممرض
            if (isset($data['nurse_id'])) {
                $nurse = \App\Models\User::find($data['nurse_id']);
                if ($nurse && $nurse->fcm_token) {
                    FCMService::send(
                        $nurse->fcm_token,
                        "إضافة نوبة جديدة",
                        "تم تعيينك في نوبة جديدة بتاريخ {$data['appointment_date']->format('Y-m-d')} في الغرفة {$room->room_number}.",
                        ['type' => 'appointment_added']
                    );
                }
            }

            return $appointments;
        });
    }

    private function validatePatients(Collection $patients, Room $room, Carbon $date): void
    {
        foreach ($patients as $p) {

            $patientName = $p->user->name ?? 'مريض غير معروف';

            if ($p->status !== 'active') {
                throw ValidationException::withMessages([
                    'patients_info_ids' => "المريض ({$patientName}) غير نشط."
                ]);
            }

            if ($room->is_infectious && !$p->is_infectious) {
                throw ValidationException::withMessages([
                    'patients_info_ids' => "لا يمكن إدخال مريض غير معدي لغرفة العزل ({$patientName})."
                ]);
            }

            if (!$room->is_infectious && $p->is_infectious) {
                throw ValidationException::withMessages([
                    'patients_info_ids' => "المريض المعدي يجب إدخاله في غرفة عزل ({$patientName})."
                ]);
            }

            $exists = Appointment::where('patients_info_id', $p->id)
                ->whereDate('appointment_date', $date)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'patients_info_ids' => "المريض ({$patientName}) لديه حجز مسبق في هذا اليوم."
                ]);
            }

            $startOfWeek = $date->copy()->startOfWeek(Carbon::SATURDAY);
            $endOfWeek = $date->copy()->endOfWeek(Carbon::THURSDAY);

            $weeklyCount = Appointment::where('patients_info_id', $p->id)
                ->whereBetween('appointment_date', [$startOfWeek, $endOfWeek])
                ->count();

            if ($weeklyCount >= 3) {
                throw ValidationException::withMessages([
                    'patients_info_ids' => "المريض ({$patientName}) تجاوز الحد الأقصى للجلسات (ثلاث مرات في الأسبوع)."
                ]);
            }
        }
    }

    // ==========================================
    // 2. (PDF)
    // ==========================================

    /**
     * إعدادات مكتبة MPDF الأساسية لمنع تكرار الكود
     */
    private function getMpdfInstance($format = 'A4')
    {
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => $format,
            'default_font' => 'freeserif',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        $mpdf->SetDirectionality('rtl');
        return $mpdf;
    }

    /**
     * تصدير جميع الحجوزات (المركز بالكامل) لليوم الحالي
     */
    public function exportAllToPDF()
    {
        // جلب جميع الحجوزات الحالية للغرف
        $appointments = Appointment::with(['patient', 'bed.room', 'nurse'])
            ->get();

        $roomsGrouped = $appointments
            ->filter(fn($a) => $a->bed && $a->bed->room)
            ->groupBy(fn($a) => $a->bed->room->id);

        $sortedRooms = $roomsGrouped->sort(function ($a, $b) {
            $roomA = $a->first()->bed->room;
            $roomB = $b->first()->bed->room;

            $daysOrder = ['saturday' => 1, 'sunday' => 2, 'monday' => 3, 'tuesday' => 4, 'wednesday' => 5, 'thursday' => 6, 'friday' => 7];
            $dayA = $daysOrder[strtolower($roomA->day)] ?? 99;
            $dayB = $daysOrder[strtolower($roomB->day)] ?? 99;

            if ($dayA != $dayB) return $dayA - $dayB;

            return strcmp($roomA->appointment_time, $roomB->appointment_time);
        });

        $mpdf = $this->getMpdfInstance('A4-L'); // صفحة أفقية للجدول الشامل
        $html = view('appointments.pdf', ['roomsGrouped' => $sortedRooms])->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('جدول_حجوزات_اليوم.pdf', 'D');
    }

    /**
     * تصدير حجوزات غرفة محددة
     */
    public function exportRoomToPDF(Room $room, $date = null)
    {
        $roomAppointments = Appointment::with(['patient.user', 'bed', 'nurse'])
            ->whereHas('bed', function ($q) use ($room) {
                $q->where('room_id', $room->id);
            })
            ->get();

        $mpdf = $this->getMpdfInstance('A4');
        $html = view('appointments.room_pdf', compact('room', 'roomAppointments'))->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('كشف_غرفة_' . $room->room_number . '.pdf', 'D');
    }
}
