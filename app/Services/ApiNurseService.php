<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Preparation;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class ApiNurseService
{
    private function mapRoomAppointments($roomAppointments, $includeDate = false)
    {
        $room = $roomAppointments->first()->bed->room;
        $firstApp = $roomAppointments->first();

        $roomTimeStr = $firstApp->appointment_time ? Carbon::parse($firstApp->appointment_time)->format('g:i A') : $firstApp->appointment_date->format('g:i A');
        $roomTimeStr = str_replace(['AM', 'PM'], ['صباحاً', 'مساءً'], $roomTimeStr);

        $mapped = [
            'room_id'        => $room->id,
            'room_number'    => $room->room_number,
            'is_infectious'  => (bool) $room->is_infectious,
            'period'         => $roomTimeStr,
            'start_time'     => $firstApp->appointment_time ? Carbon::parse($firstApp->appointment_date->format('Y-m-d') . ' ' . $firstApp->appointment_time)->format('Y-m-d H:i:s') : $firstApp->appointment_date->format('Y-m-d H:i:s'),
            'patients_count' => $roomAppointments->count(),
        ];

        if ($includeDate) {
            $mapped['date'] = $firstApp->appointment_date->format('Y-m-d');
        }

        $mapped['patients'] = $roomAppointments->map(function ($app) {
            $timeStr = $app->appointment_time ? Carbon::parse($app->appointment_time)->format('g:i A') : $app->appointment_date->format('g:i A');
            $timeStr = str_replace(['AM', 'PM'], ['صباحاً', 'مساءً'], $timeStr);
            return [
                'appointment_id'=> $app->id,
                'patient_id'    => $app->patients_info_id,
                'patient_name'  => $app->patient?->user?->name ?? 'مريض غير معروف',
                'avatar_url'    => $app->patient?->user?->avatar_url,
                'bed_number'    => $app->bed?->bed_number,
                'time'          => $timeStr,
                'state'         => $app->state,
                'notes'         => $app->preparation ? $app->preparation->notes : $app->notes,
                'preparation'   => $app->preparation ? [
                    'is_prepared' => $app->preparation->is_prepared,
                    'weight_before' => $app->preparation->weight_before,
                    'weight_after' => $app->preparation->weight_after,
                    'blood_pressure_before' => $app->preparation->blood_pressure_before,
                    'blood_pressure_after' => $app->preparation->blood_pressure_after,
                ] : null,
            ];
        })->values()->all();

        return $mapped;
    }

    public function getTodaySessions($userId)
    {
        $appointments = Appointment::with(['patient.user', 'bed.room', 'preparation'])
            ->where('nurse_id', $userId)
            ->whereDate('appointment_date', Carbon::today())
            ->get();

        $now = Carbon::now();
        $appointments = $appointments->filter(function ($app) use ($now) {
            $startDateTimeStr = $app->appointment_time
                ? $app->appointment_date->format('Y-m-d') . ' ' . $app->appointment_time
                : $app->appointment_date->format('Y-m-d H:i:s');
            $startDateTime = Carbon::parse($startDateTimeStr);
            return $now->lessThanOrEqualTo($startDateTime->addHours(4));
        })->values();

        if ($appointments->isEmpty()) return [];

        return $appointments->groupBy('bed.room_id')->map(function ($roomAppointments) {
            return $this->mapRoomAppointments($roomAppointments);
        })->values()->all();
    }

    public function getSessionsByDate($userId, $dateStr = null)
    {
        if ($dateStr) {
            $date = Carbon::parse($dateStr);
            $query = Appointment::with(['patient.user', 'bed.room', 'preparation'])
                ->where('nurse_id', $userId)
                ->whereDate('appointment_date', $date);
        } else {
            $startOfWeek = Carbon::now()->startOfWeek(Carbon::SATURDAY);
            $endOfWeek = Carbon::now()->endOfWeek(Carbon::FRIDAY);
            $query = Appointment::with(['patient.user', 'bed.room', 'preparation'])
                ->where('nurse_id', $userId)
                ->whereBetween('appointment_date', [$startOfWeek, $endOfWeek]);
        }

        $appointments = $query->get();
        if ($appointments->isEmpty()) return [];

        return $appointments->groupBy('bed.room_id')->map(function ($roomAppointments) {
            return $this->mapRoomAppointments($roomAppointments, true);
        })->values()->all();
    }

    public function getUpcomingShift($userId)
    {
        $now = Carbon::now();
        $appointments = Appointment::with(['patient.user', 'bed.room', 'preparation'])
            ->where('nurse_id', $userId)
            ->whereDate('appointment_date', '>=', $now->toDateString())
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        $appointments = $appointments->filter(function ($app) use ($now) {
            $startDateTimeStr = $app->appointment_time
                ? $app->appointment_date->format('Y-m-d') . ' ' . $app->appointment_time
                : $app->appointment_date->format('Y-m-d H:i:s');
            $startDateTime = Carbon::parse($startDateTimeStr);
            return $now->lessThanOrEqualTo($startDateTime->addHours(4));
        })->values();

        return $appointments->groupBy(function($item) {
            return $item->appointment_date->format('Y-m-d') . '_' . $item->bed->room_id;
        })->map(function ($roomAppointments) {
            return $this->mapRoomAppointments($roomAppointments, true);
        })->values()->take(5)->all();
    }

    public function getRecentPatients($userId)
    {
        $appointments = Appointment::with(['patient.user', 'preparation'])
            ->where('nurse_id', $userId)
            ->where('state', 'completed')
            ->orderBy('appointment_date', 'desc')
            ->limit(5)
            ->get();

        return $appointments->map(function ($app) {
            return [
                'appointment_id' => $app->id,
                'patient_name'   => $app->patient?->user?->name ?? 'غير معروف',
                'avatar_url'     => $app->patient?->user?->avatar_url,
                'date'           => $app->appointment_date->format('Y-m-d'),
                'state'          => $app->state,
                'is_prepared'    => $app->preparation ? $app->preparation->is_prepared : null,
                'weight_before'  => $app->preparation ? $app->preparation->weight_before : null,
                'weight_after'   => $app->preparation ? $app->preparation->weight_after : null,
                'pressure_before'=> $app->preparation ? $app->preparation->blood_pressure_before : null,
                'pressure_after' => $app->preparation ? $app->preparation->blood_pressure_after : null,
            ];
        })->all();
    }

    public function storePreparation($userId, $data)
    {
        $appointment = Appointment::find($data['appointment_id']);
        if (!$appointment) throw new Exception('الموعد غير موجود', 404);

        if ($appointment->nurse_id !== $userId) {
            throw new Exception('عذراً، أنت لست الممرض المسؤول عن هذا الموعد.', 403);
        }

        if ($appointment->state === 'completed') {
            throw new Exception('هذه الجلسة مكتملة بالفعل ولا يمكن تعديلها.', 400);
        }

        DB::beginTransaction();
        try {
            Preparation::create([
                'appointment_id'        => $appointment->id,
                'nurse_id'              => $userId,
                'is_prepared'           => $data['is_prepared'],
                'weight_before'         => $data['weight_before'] ?? null,
                'blood_pressure_before' => $data['blood_pressure_before'] ?? null,
                'weight_after'          => $data['weight_after'] ?? null,
                'blood_pressure_after'  => $data['blood_pressure_after'] ?? null,
                'notes'                 => $data['notes'] ?? null,
            ]);

            $appointment->update(['state' => 'completed']);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
