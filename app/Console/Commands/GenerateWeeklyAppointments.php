<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PatientSchedule;
use App\Models\Appointment;
use App\Models\Bed;
use App\Jobs\SendAppointmentNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GenerateWeeklyAppointments extends Command
{
    protected $signature = 'appointments:generate-weekly';
    protected $description = 'توليد مواعيد الأسبوع القادم تلقائياً بناءً على جدول المرضى الثابت';

    public function handle()
    {
        $this->info('بدء عملية توليد المواعيد...');


        $schedules = PatientSchedule::with(['patient.user', 'room'])
            ->whereHas('patient', function ($q) {
                $q->where('status', 'active');
            })->get();


        $nextWeekStart = Carbon::now()->addWeek()->startOfWeek(Carbon::SATURDAY);


        $daysMap = [
            'saturday'  => 0,
            'sunday'    => 1,
            'monday'    => 2,
            'tuesday'   => 3,
            'wednesday' => 4,
            'thursday'  => 5,
            'friday'    => 6,
        ];


        DB::beginTransaction();

        try {
            foreach ($schedules as $schedule) {

                $daysToAdd = $daysMap[strtolower($schedule->room->day)] ?? 0;
                $appointmentDate = $nextWeekStart->copy()->addDays($daysToAdd);


                $alreadyExists = Appointment::where('patients_info_id', $schedule->patients_info_id)
                    ->whereDate('appointment_date', $appointmentDate)
                    ->exists();

                if ($alreadyExists) {
                    $this->warn("تخطي: المريض ({$schedule->patient->user->name}) لديه موعد مسبق في يوم {$appointmentDate->format('Y-m-d')}");
                    continue;
                }


                $availableBed = Bed::where('room_id', $schedule->room_id)
                    ->whereDoesntHave('appointments', function ($q) use ($appointmentDate) {
                        $q->whereDate('appointment_date', $appointmentDate);
                    })
                    ->first();

                if ($availableBed) {

                    $appointment = Appointment::create([
                        'patients_info_id' => $schedule->patients_info_id,
                        'bed_id'           => $availableBed->id,
                        'nurse_id'         => $schedule->nurse_id ?? null,
                        'appointment_date' => $appointmentDate,
                        'appointment_time' => $schedule->room->appointment_time,
                        'state'            => 'pending',
                    ]);


                    SendAppointmentNotification::dispatch($schedule->patient, $appointmentDate);

                    $this->info("نجاح: تم إنشاء موعد للمريض {$schedule->patient->user->name} في {$appointmentDate->format('Y-m-d')}");
                } else {
                    $this->error("فشل: لا يوجد سرير متاح للمريض {$schedule->patient->user->name} في غرفة {$schedule->room_id} ليوم {$appointmentDate->format('Y-m-d')}");
                }
            }

            DB::commit();
            $this->info(' تمت عملية توليد المواعيد الأسبوعية بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error(' حدث خطأ فادح أثناء التوليد. تم التراجع عن العملية حفظاً للبيانات.');
            $this->error('التفاصيل: ' . $e->getMessage());
        }
    }
}
