<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\User;
use App\Models\PatientInfo;
use App\Models\Bed;
use App\Services\FCMService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class ApiAdminService
{
    public function getPendingAccounts()
    {
        return User::with('patientInfo')
            ->where('role', 'patient')
            ->where('is_active', false)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    'id'           => $user->id,
                    'name'         => $user->name,
                    'phone_number' => $user->phone_number,
                    'email'        => $user->email,
                    'created_at'   => $user->created_at->format('Y/m/d H:i'),
                    'patient_info' => $user->patientInfo ? [
                        'gender'    => $user->patientInfo->gender,
                        'birth_day' => $user->patientInfo->birth_day?->format('Y/m/d'),
                        'address'   => $user->patientInfo->address,
                    ] : null,
                ];
            });
    }

    public function approveAccount($userId)
    {
        $user = User::findOrFail($userId);

        if ($user->is_active) {
            throw new Exception('الحساب مفعّل بالفعل.', 400);
        }

        $user->update(['is_active' => true]);

        if ($user->fcm_token) {
            FCMService::send(
                $user->fcm_token,
                '🎉 تم قبول طلبك!',
                "مرحباً {$user->name}، تم قبول طلب حسابك. يمكنك تسجيل الدخول الآن والاستفادة من خدماتنا.",
                ['type' => 'account_approved', 'user_id' => (string) $user->id]
            );
        }

        return $user;
    }

    public function rejectAccount($userId, $reason)
    {
        $user = User::with('patientInfo')->findOrFail($userId);
        
        if ($user->fcm_token) {
            FCMService::send(
                $user->fcm_token,
                '❌ تم رفض طلبك',
                "عزيزي {$user->name}، نأسف لإبلاغك بأنه تم رفض طلب إنشاء حسابك. السبب: {$reason}",
                ['type' => 'account_rejected']
            );
        }

        DB::transaction(function () use ($user) {
            if ($user->patientInfo) {
                $user->patientInfo->delete();
            }
            $user->delete();
        });
    }

    public function addAppointment(array $validated)
    {
        $this->validateRules($validated);

        $appointment = Appointment::create(array_merge($validated, ['state' => 'pending']));
        $appointment->load(['patient.user', 'bed.room']);

        $patient = $appointment->patient;
        if ($patient && $patient->user && $patient->user->fcm_token) {
            $date = Carbon::parse($appointment->appointment_date)->format('Y/m/d');
            $timeStr = $appointment->appointment_time ? Carbon::parse($appointment->appointment_time)->format('g:i A') : Carbon::parse($appointment->appointment_date)->format('g:i A');
            $time = str_replace(['AM', 'PM'], ['صباحاً', 'مساءً'], $timeStr);

            FCMService::send(
                $patient->user->fcm_token,
                '📅 موعد جديد',
                "مرحباً {$patient->user->name}، تم تحديد موعد جلستك بتاريخ {$date} الفتـرة: {$time}.",
                [
                    'type'           => 'appointment_added',
                    'appointment_id' => (string) $appointment->id,
                ]
            );
        }

        return $appointment;
    }

    public function updateAppointment($appointmentId, array $validated)
    {
        $appointment = Appointment::with(['patient.user'])->findOrFail($appointmentId);
        
        $checkData = array_merge([
            'patients_info_id' => $appointment->patients_info_id,
            'bed_id'           => $appointment->bed_id,
            'appointment_date' => $appointment->appointment_date,
            'appointment_time' => $appointment->appointment_time,
            'nurse_id'         => $appointment->nurse_id,
        ], $validated);

        $this->validateRules($checkData, $appointmentId);

        $appointment->update($validated);

        $patient = $appointment->patient;
        if ($patient && $patient->user && $patient->user->fcm_token) {
            $date = Carbon::parse($appointment->appointment_date)->format('Y/m/d');
            $timeStr = $appointment->appointment_time ? Carbon::parse($appointment->appointment_time)->format('g:i A') : Carbon::parse($appointment->appointment_date)->format('g:i A');
            $time = str_replace(['AM', 'PM'], ['صباحاً', 'مساءً'], $timeStr);

            FCMService::send(
                $patient->user->fcm_token,
                '✏️ تعديل في موعدك',
                "مرحباً {$patient->user->name}، تم تعديل بيانات موعدك. الموعد الجديد: {$date} الفتـرة: {$time}.",
                [
                    'type'           => 'appointment_updated',
                    'appointment_id' => (string) $appointment->id,
                ]
            );
        }
    }

    public function deleteAppointment($appointmentId, $reason)
    {
        $appointment = Appointment::with(['patient.user'])->findOrFail($appointmentId);
        
        $patient = $appointment->patient;
        $date = Carbon::parse($appointment->appointment_date)->format('Y/m/d');

        if ($patient && $patient->user && $patient->user->fcm_token) {
            FCMService::send(
                $patient->user->fcm_token,
                '🗑️ تم إلغاء موعدك',
                "مرحباً {$patient->user->name}، نأسف لإبلاغك بأنه تم إلغاء موعدك المحدد بتاريخ {$date}. السبب: {$reason}",
                [
                    'type'           => 'appointment_deleted',
                    'appointment_id' => (string) $appointment->id,
                ]
            );
        }

        $appointment->delete();
    }

    public function getAllAppointments()
    {
        $appointments = Appointment::with(['patient.user', 'bed.room', 'nurse'])
            ->orderBy('appointment_date', 'desc')
            ->paginate(20);

        $data = $appointments->getCollection()->map(function ($app) {
            return [
                'id'           => $app->id,
                'patient_name' => $app->patient?->user?->name ?? 'غير معروف',
                'date'         => $app->appointment_date->format('Y/m/d'),
                'time'         => $app->appointment_time_formatted ?? $app->appointment_date->format('g:i A'),
                'room_number'  => $app->bed?->room?->room_number ?? '',
                'bed_number'   => $app->bed?->bed_number ?? '',
                'nurse_name'   => $app->nurse?->name ?? 'لم يحدد بعد',
                'state'        => $app->state,
                'notes'        => $app->notes,
            ];
        });

        return [
            'data'         => $data,
            'current_page' => $appointments->currentPage(),
            'last_page'    => $appointments->lastPage(),
            'total'        => $appointments->total(),
        ];
    }

    private function validateRules(array $validated, $ignoreId = null)
    {
        $patient = PatientInfo::findOrFail($validated['patients_info_id']);
        $bed = Bed::with('room')->findOrFail($validated['bed_id']);
        $room = $bed->room;
        $appointmentDate = Carbon::parse($validated['appointment_date']);

        $existingPatientApp = Appointment::where('patients_info_id', $validated['patients_info_id'])
            ->whereDate('appointment_date', $appointmentDate)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($existingPatientApp) {
            throw new Exception('هذا المريض لديه موعد آخر في نفس اليوم.', 422);
        }

        if (isset($validated['nurse_id']) && isset($validated['appointment_time'])) {
            $nurseConflict = Appointment::where('nurse_id', $validated['nurse_id'])
                ->whereDate('appointment_date', $appointmentDate)
                ->where('appointment_time', $validated['appointment_time'])
                ->whereHas('bed.room', function ($q) use ($room) {
                    $q->where('id', '!=', $room->id);
                })
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($nurseConflict) {
                throw new Exception('الممرض مرتبط بالفعل بموعد في غرفة أخرى في هذه الفترة.', 422);
            }
        }
    }
}
