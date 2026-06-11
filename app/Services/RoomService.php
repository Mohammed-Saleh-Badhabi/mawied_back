<?php

namespace App\Services;

use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class RoomService
{
    // إنشاء الغرفة والأسرة (تم تبسيطها لأن التحقق أصبح في FormRequest)
    public function storeRoom(array $validated)
    {
        DB::transaction(function () use ($validated) {
            $room = Room::create($validated);
            for ($i = 1; $i <= $validated['beds_count']; $i++) {
                $room->beds()->create(['bed_number' => $i]);
            }
        });

        return ['status' => true, 'message' => 'تم إنشاء الغرفة والأسرة بنجاح'];
    }

    // تعديل الغرفة والأسرة (مضادة لانهيار النظام عند تقليل الأسرة المحجوزة)
    public function updateRoom(Room $room, array $validated)
    {
        $current = $room->beds()->count();
        $new = $validated['beds_count'];

        // الفحص الآمن قبل تقليل عدد الأسرة
        if ($new < $current) {
            $bedsToDelete = $room->beds()->where('bed_number', '>', $new)->get();
            foreach ($bedsToDelete as $bed) {
                // نتحقق إذا كان السرير مرتبطاً بموعد أو جدول ثابت
                if ($bed->appointments()->exists() /* أو أضف ->patientSchedules()->exists() هنا لاحقاً */) {
                    return [
                        'status' => false,
                        'message' => "لا يمكن تقليل الأسرة إلى {$new} لأن السرير رقم {$bed->bed_number} مرتبط بمواعيد."
                    ];
                }
            }
        }

        DB::transaction(function () use ($validated, $room, $current, $new) {
            $room->update($validated);

            if ($new > $current) {
                for ($i = $current + 1; $i <= $new; $i++) {
                    $room->beds()->create(['bed_number' => $i]);
                }
            }

            if ($new < $current) {
                $room->beds()->where('bed_number', '>', $new)->delete();
            }
        });

        return ['status' => true, 'message' => 'تم تحديث الغرفة بنجاح'];
    }

    // حذف الغرفة (مضادة للانهيار)
    public function deleteRoom(Room $room)
    {
        if ($room->appointments()->exists()) {
            return ['status' => 'error', 'message' => 'لا يمكن حذف الغرفة لوجود مواعيد مرتبطة بأسرتها'];
        }

        DB::transaction(function () use ($room) {
            $room->beds()->delete();
            $room->delete();
        });

        return ['status' => 'success', 'message' => 'تم حذف الغرفة بنجاح'];
    }

    public function generatePDF()
    {
        $rooms = Room::with(['beds', 'appointments'])
            ->orderByRaw("CASE
            WHEN day = 'saturday' THEN 1
            WHEN day = 'sunday' THEN 2
            WHEN day = 'monday' THEN 3
            WHEN day = 'tuesday' THEN 4
            WHEN day = 'wednesday' THEN 5
            WHEN day = 'thursday' THEN 6
            ELSE 7 END")
            ->orderBy('appointment_time')
            ->get();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'freeserif',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        $mpdf->SetDirectionality('rtl');
        $html = view('rooms.pdf', compact('rooms'))->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('الغرف.pdf', 'D');
    }
}
