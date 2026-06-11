<?php

namespace App\Jobs;

use App\Models\PatientInfo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendAppointmentNotification implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public PatientInfo $patient;
    public string $appointmentDate;

    /**
     * Create a new job instance.
     */
    public function __construct(PatientInfo $patient, Carbon|string $appointmentDate)
    {
        $this->patient = $patient;


        $this->appointmentDate = $appointmentDate instanceof Carbon
            ? $appointmentDate->format('Y-m-d')
            : $appointmentDate;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $patientName = $this->patient->user->name ?? 'مريضنا العزيز';
        $phone = $this->patient->phone_number_companion;

        if (!$phone) {
            Log::warning("تنبيه: لم يتم إرسال إشعار للمريض ({$patientName}) لأنه لا يملك رقم هاتف.");
            return;
        }


        $message = "عزيزي {$patientName}، تم تأكيد موعد جلستك القادمة بتاريخ {$this->appointmentDate}. نتمنى لك دوام الصحة والعافية.";


        Log::info("إشعار جديد 📩 | الرقم: {$phone} | الرسالة: {$message}");

      
    }
}
