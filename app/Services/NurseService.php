<?php

namespace App\Services;

use App\Models\User;
use Mpdf\Mpdf;

class NurseService
{
    public function storeNurse(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'phone_number' => $data['phone_number'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'nurse',
            'is_active' => true,
        ]);
    }

    public function deleteNurse(User $nurse)
    {
        // نرجع false إذا كان الممرض مرتبطاً بمواعيد
        if ($nurse->appointments()->exists()) {
            return false;
        }

        $nurse->delete();
        return true;
    }

    public function generatePdf()
    {
        $nurses = User::nurses()->get();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'freeserif',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        $mpdf->SetDirectionality('rtl');
        $html = view('nurses.pdf', compact('nurses'))->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('قائمة_الممرضين.pdf', 'D');
    }
}
