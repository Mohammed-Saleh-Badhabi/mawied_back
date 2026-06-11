<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\FCMService;

class RequestController extends Controller
{
    
    public function index()
    {
        $requests = User::where('is_active', false)
            ->where('role', 'patient')
            ->latest()
            ->get();

        return view('requests.index', [
            'pageTitle' => 'إدارة الطلبات',
            'hederTitle' => 'إدارة الطلبات',
            'requests' => $requests,
        ]);
    }

    public function show(int $id)
    {

        $user = User::with('patientInfo')->findOrFail($id);

        return view('requests.show', [
            'pageTitle'  => 'تفاصيل المريض',
            'hedarTitle' => 'بيانات المريض: ' . $user->name,
            'user'       => $user,
        ]);
    }

    /**
     * قبول الطلب (تفعيل المستخدم)
     */
    public function accept(int $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'is_active' => true,
        ]);

        if ($user->fcm_token) {
            FCMService::send(
                $user->fcm_token,
                "تم قبول طلبك بنجاح",
                "مرحباً {$user->name}، تم قبول طلبك بنجاح. يمكنك الآن تسجيل الدخول إلى التطبيق.",
                ['type' => 'account_accepted']
            );
        }

        return redirect()
            ->back()
            ->with('success', 'تم قبول الطلب بنجاح');
    }

    /**
     * رفض الطلب (حذف المستخدم أو تعطيله)
     */

    public function reject(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->fcm_token) {
            FCMService::send(
                $user->fcm_token,
                "نأسف لرفض طلبك",
                "عزيزي {$user->name}، نأسف لعدم قبول طلبك في الوقت الحالي لعدم توفر شواغر.",
                ['type' => 'account_rejected']
            );
        }

        $user->delete();

        return redirect()->back()->with('success', 'تم حذف الحساب نهائيًا بنجاح');
    }
}
