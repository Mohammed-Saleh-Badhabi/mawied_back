<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class PatientService
{
    // دالة إنشاء المريض
    public function storePatient(array $validated, bool $isInfectious)
    {
        return DB::transaction(function () use ($validated, $isInfectious) {
            $user = User::create([
                'name' => $validated['name'],
                'phone_number' => $validated['phone_number'],
                'email' => $validated['email'] ?? null,
                'password' => bcrypt($validated['password']),
                'role' => 'patient',
                'is_active' => true,
            ]);

            $user->patientInfo()->create([
                'birth_day' => $validated['birth_day'],
                'gender' => $validated['gender'],
                'is_infectious' => $isInfectious,
                'status' => $validated['status'] ?? 'active',
                'address' => $validated['address'],
                'name_companion' => $validated['name_companion'] ?? null,
                'phone_number_companion' => $validated['phone_number_companion'] ?? null,
                'relation_companion' => $validated['relation_companion'] ?? null,
            ]);

            return $user;
        });
    }

    // دالة تحديث المريض
    public function updatePatient(User $patient, array $validated)
    {
        return DB::transaction(function () use ($patient, $validated) {
            $data = [
                'name' => $validated['name'],
                'phone_number' => $validated['phone_number'],
                'email' => $validated['email'] ?? null,
            ];

            if (!empty($validated['password'])) {
                $data['password'] = bcrypt($validated['password']);
            }

            $patient->update($data);

            $patient->patientInfo()->updateOrCreate(
                ['user_id' => $patient->id],
                [
                    'birth_day' => $validated['birth_day'],
                    'gender' => $validated['gender'],
                    'is_infectious' => $validated['is_infectious'] ?? 0,
                    'status' => $validated['status'],
                    'address' => $validated['address'],
                    'name_companion' => $validated['name_companion'] ?? null,
                    'phone_number_companion' => $validated['phone_number_companion'] ?? null,
                    'relation_companion' => $validated['relation_companion'] ?? null,
                ]
            );

            return $patient;
        });
    }

    // دالة حذف المريض
    public function deletePatient(User $patient)
    {
        try {
            $patient->delete();
            return ['status' => 'success', 'message' => 'تم حذف المريض بنجاح'];
        } catch (\Illuminate\Database\QueryException $e) {
            // التحقق من خطأ المفتاح الأجنبي (مرتبط بموعد)
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1451) {
                return ['status' => 'error', 'message' => 'لا يمكن حذف المريض لأنه مرتبط بموعد'];
            }
            return ['status' => 'error', 'message' => 'حدث خطأ أثناء الحذف'];
        }
    }

    // دالة تصدير PDF
    public function generatePDF()
    {
        $patients = User::patients()->get();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'freeserif',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'autoArabic' => true,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->SetFooter('صفحة {PAGENO} من {nbpg}');

        $html = view('patients.pdf_report', compact('patients'))->render();
        $mpdf->WriteHTML($html);

        $fileName = 'قائمة_المرضى_' . date('Y-m-d') . '.pdf';
        return $mpdf->Output($fileName, 'D');
    }

    // API Methods

    public function formatAppointmentData($app)
    {
        $dayName = $app->appointment_date->isToday() ? 'اليوم' : $app->appointment_date->translatedFormat('l');
        if ($app->appointment_time) {
            $timeStr = \Carbon\Carbon::parse($app->appointment_time)->format('g:i A');
        } else {
            $timeStr = $app->appointment_date->format('g:i A');
        }
        $time = str_replace(['AM', 'PM'], ['صباحاً', 'مساءً'], $timeStr);

        return [
            'id' => $app->id,
            'appointment_id' => $app->id,
            'date' => $app->appointment_date->format('Y/m/d'),
            'day_name' => $dayName,
            'time' => $time,
            'room_number' => $app->bed->room->room_number ?? '',
            'bed_number' => $app->bed->bed_number ?? '',
            'nurse_name' => $app->nurse->name ?? 'لم يحدد بعد',
            'status' => $app->state == 'pending' ? 'قيد الانتظار' : 'مكتمل',
            'state' => $app->state,
        ];
    }

    public function getUpcomingAppointment($user)
    {
        $upcomings = \App\Models\Appointment::with(['bed.room', 'nurse'])
            ->whereHas('patient', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('state', 'pending')
            ->whereDate('appointment_date', '>=', \Carbon\Carbon::today())
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        $upcoming = null;
        foreach ($upcomings as $app) {
            if ($app->appointment_date->isToday() && $app->appointment_time) {
                $appDateTime = \Carbon\Carbon::parse($app->appointment_date->format('Y-m-d') . ' ' . $app->appointment_time);
                if (now()->diffInHours($appDateTime, false) < -4) {
                    continue;
                }
            }
            $upcoming = $app;
            break;
        }

        if (!$upcoming) {
            return null;
        }

        return collect($this->formatAppointmentData($upcoming))->only(['id', 'date', 'day_name', 'time', 'room_number', 'bed_number', 'nurse_name'])->toArray();
    }

    public function getAppointments($user)
    {
        $appointments = \App\Models\Appointment::with(['bed.room', 'nurse'])
            ->whereHas('patient', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereDate('appointment_date', '>=', \Carbon\Carbon::today())
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        $now = \Carbon\Carbon::now();

        $appointments = $appointments->filter(function ($app) use ($now) {
            $startDateTimeStr = $app->appointment_time 
                ? $app->appointment_date->format('Y-m-d') . ' ' . $app->appointment_time 
                : $app->appointment_date->format('Y-m-d H:i:s');
            $startDateTime = \Carbon\Carbon::parse($startDateTimeStr);
            
            return $now->lessThanOrEqualTo($startDateTime->addHours(4));
        });

        return $appointments->map(function ($app) {
            return collect($this->formatAppointmentData($app))->only(['id', 'date', 'day_name', 'time', 'room_number', 'bed_number', 'nurse_name', 'status'])->toArray();
        })->values()->toArray();
    }

    public function getMedicalHistory($user)
    {
        $history = \App\Models\Appointment::with(['bed.room', 'preparation'])
            ->whereHas('patient', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereIn('state', ['completed', 'pending'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        return $history->map(function ($app) {
            $formatted = $this->formatAppointmentData($app);
            $formatted['details'] = $app->preparation ? [
                'is_prepared' => $app->preparation->is_prepared,
                'weight_before' => $app->preparation->weight_before,
                'weight_after' => $app->preparation->weight_after,
                'blood_pressure_before' => $app->preparation->blood_pressure_before,
                'blood_pressure_after' => $app->preparation->blood_pressure_after,
                'notes' => $app->preparation->notes,
            ] : null;
            return collect($formatted)->only(['appointment_id', 'date', 'day_name', 'time', 'room_number', 'bed_number', 'status', 'state', 'details'])->toArray();
        })->toArray();
    }

    public function updateApiProfile($user, $userData, $infoData)
    {
        return DB::transaction(function () use ($user, $userData, $infoData) {
            $user->update($userData);
            $user->patientInfo()->update($infoData);
            return $user->load('patientInfo');
        });
    }
}
