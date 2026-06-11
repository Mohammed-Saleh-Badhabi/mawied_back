<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGroupAppointmentRequest;
use App\Services\AppointmentGroupService;
use App\Models\Appointment;
use App\Models\PatientInfo;
use App\Models\Room;
use App\Models\Bed;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Mpdf\Mpdf;
use App\Services\FCMService;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {

        $appointments = Appointment::with(['patient', 'bed.room', 'nurse'])
            ->withRoomDetails()
            ->search($request->search)
            ->filterInfectious($request->is_infectious)
            ->sortByFullness($request->sort_fullness)
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        return view('appointments.index', [
            'pageTitle' => 'الحجوزات',
            'hedarTitle' => 'إدارة الحجوزات',
            'appointments' => $appointments,
        ]);
    }

    public function showRoom(Room $room)
    {
        $roomAppointments = Appointment::with(['patient.user', 'bed', 'nurse'])
            ->whereHas('bed', function ($q) use ($room) {
                $q->where('room_id', $room->id);
            })
            ->get();

        return view('appointments.show', [
            'room' => $room,
            'roomAppointments' => $roomAppointments,
        ]);
    }

    public function create(Request $request, AppointmentGroupService $service)
    {
        $nurses = User::where('role', 'nurse')->get();
        $patients = collect();

        $rooms = Room::with('beds')
            ->get()
            ->filter(function ($room) use ($service) {
                $targetDate = $service->calculateAppointmentDate($room->day);

                // إخفاء الغرفة تماماً إذا كان بها حجز واحد على الأقل في هذا اليوم
                $hasAppointments = $room->appointments()
                    ->whereDate('appointment_date', $targetDate)
                    ->exists();

                return !$hasAppointments;
            });

        if ($request->filled('room_id')) {
            $room = Room::findOrFail($request->room_id);
            $targetDate = $service->calculateAppointmentDate($room->day);

            $patients = PatientInfo::where('status', 'active')
                ->where('is_infectious', $room->is_infectious)
                ->whereDoesntHave('appointments', function ($q) use ($targetDate) {
                    $q->whereDate('appointment_date', $targetDate);
                })
                ->with('user')
                ->get();
        }

        return view('appointments.create', compact('rooms', 'nurses', 'patients'));
    }


    // ===============================
    // 🔥 تعديل غرفة كاملة
    // ===============================

    public function edit(Appointment $appointment)
    {
        $room = $appointment->bed->room;

        $roomAppointments = Appointment::with(['patient.user'])
            ->whereHas('bed', function ($q) use ($room) {
                $q->where('room_id', $room->id);
            })
            ->whereDate('appointment_date', $appointment->appointment_date)
            ->where('appointment_time', $appointment->appointment_time)
            ->get();


        $existingPatients = $roomAppointments->pluck('patients_info_id');


        $patients = PatientInfo::where('status', 'active')
            ->where('is_infectious', $room->is_infectious)
            ->whereNotIn('id', $existingPatients)
            ->with('user')
            ->get();

        return view('appointments.edit', [
            'appointment' => $appointment,
            'room' => $room,
            'roomAppointments' => $roomAppointments,
            'patients' => $patients,
            'nurses' => User::where('role', 'nurse')->get(),
        ]);
    }

    public function update(Request $request, Appointment $appointment, AppointmentGroupService $service)
    {


        $validated = $request->validate([
            'nurse_id' => 'required|exists:users,id',
            'remove_patients' => 'array',
            'new_patients' => 'array',
            'notes' => 'nullable|string',
            'appointment_time' => 'required|date_format:H:i',
        ]);

        $room = $appointment->bed->room;
        $validated['appointment_date'] = $service->calculateAppointmentDate($room->day);

        $roomAppointments = Appointment::whereHas('bed', function ($q) use ($room) {
            $q->where('room_id', $room->id);
        })
        ->whereDate('appointment_date', $appointment->appointment_date)
        ->where('appointment_time', $appointment->appointment_time)
        ->get();

        $currentSessionIds = $roomAppointments->pluck('id')->toArray();

        // منع تعارض الممرض
        if (isset($validated['nurse_id'])) {
            $nurseConflict = Appointment::where('nurse_id', $validated['nurse_id'])
                ->whereDate('appointment_date', $validated['appointment_date'])
                ->whereNotIn('id', $currentSessionIds)
                ->whereRaw('ABS(TIME_TO_SEC(TIMEDIFF(appointment_time, ?)) / 60) < 240', [$validated['appointment_time']])
                ->where(function ($q) use ($validated, $room) {
                    $q->whereRaw('ABS(TIME_TO_SEC(TIMEDIFF(appointment_time, ?)) / 60) > 0', [$validated['appointment_time']])
                      ->orWhereHas('bed', function ($q2) use ($room) {
                          $q2->where('room_id', '!=', $room->id);
                      });
                })
                ->exists();

            if ($nurseConflict) {
                throw ValidationException::withMessages([
                    'nurse_id' => 'الممرض مرتبط بالفعل بموعد آخر (أو غرفة أخرى) في هذه الفترة.'
                ]);
            }
        }

        DB::transaction(function () use ($validated, $roomAppointments, $room) {

            foreach ($roomAppointments as $app) {
                $app->update([
                    'nurse_id' => $validated['nurse_id'],
                    'notes' => $validated['notes'] ?? null,
                    'appointment_time' => $validated['appointment_time'],
                ]);
            }

            // تحديث وقت الغرفة أيضا لينعكس في جدول الحجوزات
            $room->update([
                'appointment_time' => $validated['appointment_time'],
            ]);

            // إرسال إشعار للممرض بأنه تم تعديل الموعد
            if (isset($validated['nurse_id'])) {
                $nurse = \App\Models\User::find($validated['nurse_id']);
                if ($nurse && $nurse->fcm_token) {
                    FCMService::send(
                        $nurse->fcm_token,
                        "تحديث نوبة",
                        "تم تعديل نوبتك بتاريخ {$validated['appointment_date']->format('Y-m-d')} في الغرفة {$room->room_number}.",
                        ['type' => 'appointment_updated']
                    );
                }
            }

            // إرسال إشعار للمرضى الموجودين مسبقاً بأن وقت الجلسة تم تعديله
            $existingApps = Appointment::whereHas('bed', function ($q) use ($room) {
                $q->where('room_id', $room->id);
            })->whereNotIn('id', $validated['remove_patients'] ?? [])->get();

            foreach ($existingApps as $app) {
                $pInfo = PatientInfo::with('user')->find($app->patients_info_id);
                if ($pInfo && $pInfo->user && $pInfo->user->fcm_token) {
                    FCMService::send(
                        $pInfo->user->fcm_token,
                        "تحديث موعدك",
                        "عزيزي {$pInfo->user->name}، نود إبلاغك بأنه تم تعديل موعدك في الغرفة {$room->room_number} إلى الوقت {$validated['appointment_time']}.",
                        ['type' => 'appointment_updated']
                    );
                }
            }

            if (!empty($validated['remove_patients'])) {
                $appsToRemove = Appointment::with('patient.user')->whereIn('id', $validated['remove_patients'])->get();
                foreach ($appsToRemove as $remApp) {
                    if ($remApp->patient && $remApp->patient->user && $remApp->patient->user->fcm_token) {
                        FCMService::send(
                            $remApp->patient->user->fcm_token,
                            "تم إلغاء موعدك",
                            "عزيزي {$remApp->patient->user->name}، نود إبلاغك بأنه تم إلغاء موعدك في الغرفة {$room->room_number}.",
                            ['type' => 'appointment_cancelled']
                        );
                    }
                    $remApp->delete();
                }
            }

            if (!empty($validated['new_patients'])) {

                foreach ($validated['new_patients'] as $patientId) {
                    $exists = Appointment::where('patients_info_id', $patientId)
                        ->whereDate('appointment_date', $validated['appointment_date'])
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            'new_patients' => 'أحد المرضى المضافين لديه حجز مسبق في هذا اليوم.'
                        ]);
                    }

                    $startOfWeek = $validated['appointment_date']->copy()->startOfWeek(Carbon::SATURDAY);
                    $endOfWeek = $validated['appointment_date']->copy()->endOfWeek(Carbon::THURSDAY);

                    $weeklyCount = Appointment::where('patients_info_id', $patientId)
                        ->whereBetween('appointment_date', [$startOfWeek, $endOfWeek])
                        ->count();

                    if ($weeklyCount >= 3) {
                        throw ValidationException::withMessages([
                            'new_patients' => 'لقد تجاوز المريض الحد الأقصى للجلسات في الأسبوع (ثلاث جلسات).'
                        ]);
                    }
                }

                $beds = $room->beds()
                    ->whereDoesntHave('appointments', function ($q) use ($validated) {
                        $q->whereDate('appointment_date', $validated['appointment_date']);
                    })
                    ->get();

                foreach ($validated['new_patients'] as $i => $patientId) {

                    if (!isset($beds[$i])) {
                        throw ValidationException::withMessages([
                            'room' => 'لا توجد أسرة كافية في الغرفة'
                        ]);
                    }

                    $newApp = Appointment::create([
                        'patients_info_id' => $patientId,
                        'bed_id' => $beds[$i]->id,
                        'nurse_id' => $validated['nurse_id'],
                        'appointment_date' => $validated['appointment_date'],
                        'appointment_time' => $validated['appointment_time'],
                        'state' => 'pending',
                        'notes' => $validated['notes'] ?? null,
                    ]);

                    $pInfo = PatientInfo::with('user')->find($patientId);
                    if ($pInfo && $pInfo->user && $pInfo->user->fcm_token) {
                        FCMService::send(
                            $pInfo->user->fcm_token,
                            "تم إضافة موعد جديد",
                            "عزيزي {$pInfo->user->name}، تم حجز موعد جديد لك في الغرفة {$room->room_number}.",
                            ['type' => 'appointment_added', 'appointment_id' => $newApp->id]
                        );
                    }
                }
            }
        });

        return redirect()->route('appointments.index')->with('success', 'تم تعديل الغرفة بنجاح');
    }



    // ===============================
    //  الحجز
    // ===============================
    public function storeGroup(StoreGroupAppointmentRequest $request, AppointmentGroupService $service)
    {
        $service->create($request->validated());

        return redirect()
            ->route('appointments.index')
            ->with('success', 'تم إنشاء المواعيد الجماعية بنجاح');
    }






    public function exportPDF(AppointmentGroupService $service)
    {
        return $service->exportAllToPDF();
    }

    public function exportRoomPDF(Room $room, AppointmentGroupService $service)
    {
        return $service->exportRoomToPDF($room);
    }
}
