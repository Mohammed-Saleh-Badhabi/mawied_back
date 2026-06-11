<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    public function sendOtp(Request $request)
    {
        // تنظيف الرقم من الصفر البادئ إن وجد قبل التحقق
        if ($request->has('phone')) {
            $phone = $request->phone;
            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
                $request->merge(['phone' => $phone]);
            }
        }

        $request->validate([
            'phone' => 'required|exists:users,phone_number', 
        ]);

        // توليد كود عشوائي من 4 أرقام
        $otp = rand(1000, 9999);

        // حفظ الكود في قاعدة البيانات (تحديث إذا كان موجوداً مسبقاً لنفس الرقم)
        DB::table('password_reset_otps')->updateOrInsert(
            ['phone' => $request->phone],
            [
                'otp' => $otp,
                'created_at' => Carbon::now()
            ]
        );

        // إرسال الكود عبر الواتساب
        $this->sendWhatsAppOtp($request->phone, $otp);

        return response()->json(['message' => 'تم إرسال كود التحقق بنجاح عبر الواتساب'], 200);
    }

    /**
     * إرسال الكود عبر الواتساب (مثال باستخدام UltraMsg أو خدمة مشابهة)
     */
    private function sendWhatsAppOtp($phone, $otp)
    {
        // إضافة مفتاح الدولة لليمن (+967) إذا لم يكن موجوداً
        // إذا كان الرقم يبدأ بـ 0، نحذفه ونضيف مفتاح الدولة
        if (str_starts_with($phone, '0')) {
            $phone = '967' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '967') && !str_starts_with($phone, '+')) {
            $phone = '967' . $phone;
        }

        $message = "رمز التحقق الخاص بك لاستعادة كلمة المرور في تطبيق الكلية هو: *{$otp}*\nيرجى عدم مشاركة هذا الرمز مع أي شخص.";

        // ملاحظة: يجب عليك وضع بيانات API الخاصة بك في ملف .env
        // WHATSAPP_API_URL=https://api.ultramsg.com/instanceXXXXX/messages/chat
        // WHATSAPP_TOKEN=your_token_here
        
        try {
            // سنكتفي حالياً بتسجيله في الـ Log مع إتاحة الكود للربط الفعلي
            Log::info("WhatsApp OTP sent to {$phone}: {$message}");
            
            /*
            $response = \Illuminate\Support\Facades\Http::post(env('WHATSAPP_API_URL'), [
                'token' => env('WHATSAPP_TOKEN'),
                'to' => $phone,
                'body' => $message
            ]);
            */
            
        } catch (\Exception $e) {
            Log::error("Failed to send WhatsApp message: " . $e->getMessage());
        }
    }

    // 2. دالة التحقق من الكود
    public function verifyOtp(Request $request)
    {
        if ($request->has('phone')) {
            $phone = $request->phone;
            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
                $request->merge(['phone' => $phone]);
            }
        }

        $request->validate([
            'phone' => 'required|exists:users,phone_number',
            'otp'   => 'required|numeric',
        ]);

        $record = DB::table('password_reset_otps')
            ->where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json(['message' => 'الكود غير صحيح'], 400);
        }

        // اختياري: التحقق من صلاحية الكود (مثلاً صالح لمدة 15 دقيقة فقط)
        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->diffInMinutes(Carbon::now()) > 15) {
            DB::table('password_reset_otps')->where('phone', $request->phone)->delete();
            return response()->json(['message' => 'انتهت صلاحية الكود، يرجى طلب كود جديد'], 400);
        }

        return response()->json(['message' => 'الكود صحيح'], 200);
    }

    // 3. دالة تعيين كلمة المرور الجديدة
    public function resetPassword(Request $request)
    {
        if ($request->has('phone')) {
            $phone = $request->phone;
            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
                $request->merge(['phone' => $phone]);
            }
        }

        $request->validate([
            'phone'    => 'required|exists:users,phone_number',
            'otp'      => 'required', // يمكن أن يكون الكود أو نص "FIREBASE_VERIFIED"
            'password' => 'required|min:8|confirmed',
        ]);

        // التحقق من الكود
        if ($request->otp !== 'FIREBASE_VERIFIED') {
            $record = DB::table('password_reset_otps')
                ->where('phone', $request->phone)
                ->where('otp', $request->otp)
                ->first();

            if (!$record) {
                return response()->json(['message' => 'طلب غير صالح أو الكود غير صحيح'], 400);
            }
            
            // حذف كود الـ OTP لأنه تم استخدامه بنجاح
            DB::table('password_reset_otps')->where('phone', $request->phone)->delete();
        }

        // تحديث كلمة المرور للمستخدم
        $user = User::where('phone_number', $request->phone)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return response()->json(['message' => 'تم تغيير كلمة المرور بنجاح'], 200);
    }
}
