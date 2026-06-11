<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Services\FCMService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RenewWeeklyAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:renew-appointments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Renew last week\'s appointments for the upcoming week and send notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('Starting weekly appointment renewal process...');
        $this->info('Starting weekly appointment renewal process...');

        // Look back at the past 7 days
        // If this runs exactly at Friday 00:00, past 7 days means last Friday up to yesterday (Thursday)
        $startDate = Carbon::today()->subDays(7);
        $endDate = Carbon::today()->subDays(1);

        $pastAppointments = Appointment::with(['patient.user', 'nurse'])
            ->whereBetween('appointment_date', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->get();

        $count = 0;
        $notifiedUsers = [];

        foreach ($pastAppointments as $oldApp) {
            $newDate = Carbon::parse($oldApp->appointment_date)->addDays(7);

            // Avoid duplicating if it already exists
            $exists = Appointment::where('patients_info_id', $oldApp->patients_info_id)
                ->where('nurse_id', $oldApp->nurse_id)
                ->whereDate('appointment_date', $newDate)
                ->where('appointment_time', $oldApp->appointment_time)
                ->exists();

            if (!$exists) {
                Appointment::create([
                    'patients_info_id' => $oldApp->patients_info_id,
                    'bed_id' => $oldApp->bed_id,
                    'nurse_id' => $oldApp->nurse_id,
                    'appointment_date' => $newDate,
                    'appointment_time' => $oldApp->appointment_time,
                    'period' => $oldApp->period,
                    'state' => 'pending',
                    'notes' => null,
                ]);

                // Send Notification to Patient
                if ($oldApp->patient && $oldApp->patient->user && $oldApp->patient->user->fcm_token) {
                    $userId = $oldApp->patient->user->id;
                    // Prevent spamming the same patient multiple times in one go if they have multiple sessions
                    if (!isset($notifiedUsers['patient'][$userId])) {
                        FCMService::send(
                            $oldApp->patient->user->fcm_token,
                            "إضافة موعد جديد",
                            "تم تجديد موعدك ليوم " . $newDate->translatedFormat('l') . " القادم بنجاح.",
                            null
                        );
                        $notifiedUsers['patient'][$userId] = true;
                    }
                }

                // Send Notification to Nurse
                if ($oldApp->nurse && $oldApp->nurse->fcm_token) {
                    $nurseId = $oldApp->nurse->id;
                    if (!isset($notifiedUsers['nurse'][$nurseId])) {
                        FCMService::send(
                            $oldApp->nurse->fcm_token,
                            "إضافة نوبة جديدة",
                            "تم تعيين نوبة جديدة لك يوم " . $newDate->translatedFormat('l') . " القادم.",
                            null
                        );
                        $notifiedUsers['nurse'][$nurseId] = true;
                    }
                }

                $count++;
            }
        }

        Log::info("Weekly renewal process completed. Created $count new appointments.");
        $this->info("Successfully renewed $count appointments for the upcoming week.");
    }
}
