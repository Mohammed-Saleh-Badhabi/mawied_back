<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\PatientInfo;
use App\Models\Room;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class SessionRecordController extends Controller
{

    

    public function index(Request $request)
    {
        $query = Appointment::with(['patient.user', 'bed.room', 'nurse']);


        if ($request->filled('search')) {
            $searchTerm = $request->search;

            $query->where(function ($q) use ($searchTerm) {
                // البحث في اسم المريض
                $q->whereHas('patient.user', function ($userQuery) use ($searchTerm) {
                    $userQuery->where('name', 'like', '%' . $searchTerm . '%');
                })
                    // البحث في اسم الممرض
                    ->orWhereHas('nurse', function ($nurseQuery) use ($searchTerm) {
                        $nurseQuery->where('name', 'like', '%' . $searchTerm . '%');
                    })
                    // البحث في رقم الغرفة
                    ->orWhereHas('bed.room', function ($roomQuery) use ($searchTerm) {
                        $roomQuery->where('room_number', 'like', '%' . $searchTerm . '%');
                    });
            });
        }


        if ($request->filled('filter_day')) {

            $daysMap = [
                'الأحد' => 1,
                'الإثنين' => 2,
                'الثلاثاء' => 3,
                'الأربعاء' => 4,
                'الخميس' => 5,
                'الجمعة' => 6,
                'السبت' => 7
            ];

            if (array_key_exists($request->filter_day, $daysMap)) {
                $dayNumber = $daysMap[$request->filter_day];

                $query->whereRaw('DAYOFWEEK(appointment_date) = ?', [$dayNumber]);
            }
        }

        // 3. تطبيق التصفية للوقت
        if ($request->filled('filter_time')) {
            $query->where('appointment_time', $request->filter_time);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(100)
            ->withQueryString();

        return view(
            'patient_records.index',
            [
                'pageTitle' => "سجلات الجلسات",
                'hedarTitle' => "قائمة الجلسات",
            ],
            compact('appointments')
        );
    }


    public function showSession(string $roomId, string $date)
    {

        $room = Room::findOrFail($roomId);

        $appointments = Appointment::with([
            'patient.user',
            'bed.room',
            'nurse',
            'preparation'
        ])
            ->whereHas('bed', function ($q) use ($roomId) {
                $q->where('room_id', $roomId);
            })
            ->whereDate('appointment_date', $date)
            ->get();

        return view('patient_records.show_session', [
            'pageTitle' => "سجلات المرضى ",
            'hedarTitle' => "سجلات المرضى",
        ], compact('room', 'appointments', 'date'));
    }

    public function exportSessionPdf(string $roomId, string $date)
    {

        $room = Room::findOrFail($roomId);

        $appointments = Appointment::with([
            'patient.user',
            'bed.room',
            'nurse',
            'preparation'
        ])
            ->whereHas('bed', function ($q) use ($roomId) {
                $q->where('room_id', $roomId);
            })
            ->whereDate('appointment_date', $date)
            ->get();

        $html = view('patient_records.session_pdf', compact('room', 'appointments', 'date'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
        ]);

        $mpdf->WriteHTML($html);
        return $mpdf->Output('session_record_room_' . $room->room_number . '_' . $date . '.pdf', 'D');
    }




    public function showPatient(int $patientId)
    {

        $patient = PatientInfo::with([
            'user',
            'appointments' => function ($query) {
                $query->with(['bed.room', 'nurse', 'preparation'])->orderBy('appointment_date', 'desc');
            }
        ])->findOrFail($patientId);

        return view(
            'patient_records.show_patient',
            [
                'pageTitle' => "سجل المريض",
                'hedarTitle' => "سجل المريض",
            ],
            compact('patient')
        );
    }

    public function exportPatientPdf(int $patientId)
    {

        $patient = PatientInfo::with([
            'user',
            'appointments.bed.room',
            'appointments.nurse',
            'appointments.preparation'
        ])->findOrFail($patientId);

        $html = view('patient_records.pdf', compact('patient'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
        ]);

        $mpdf->WriteHTML($html);
        return $mpdf->Output('patient_full_record_' . $patient->id . '.pdf', 'D');
    }
}
