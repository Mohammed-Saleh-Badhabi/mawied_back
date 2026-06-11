<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|min:9|max:10|unique:users',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',

            'birth_day' => 'required|date',
            'is_infectious' => 'nullable|boolean',
            'gender' => 'required|in:male,female',
            'address' => 'required|string|max:255',
            'status' => 'required|boolean',
            'name_companion' => 'required|string|max:255',
            'phone_number_companion' => 'required|digits:9',
            'relation_companion' => 'required|string|max:100',
            'fcm_token' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $phoneNumber = $request->phone_number;
            if (str_starts_with($phoneNumber, '0')) {
                $phoneNumber = substr($phoneNumber, 1);
            }

            $user = User::create([
                'name' => $request->name,
                'phone_number' => $phoneNumber,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'patient',
                'is_active' => false,
                'fcm_token' => $request->fcm_token,
            ]);

            $user->patientInfo()->create([
                'birth_day' => $request->birth_day,
                'is_infectious' => $request->boolean('is_infectious'),
                'gender' => $request->gender,
                'address' => $request->address,
                'status' => 'active',
                'name_companion' => $request->name_companion,
                'phone_number_companion' => $request->phone_number_companion,
                'relation_companion' => $request->relation_companion,
            ]);

            DB::commit();

            // إرسال إشعار للمدير (Admin)
            $admins = User::where('role', 'admin')->whereNotNull('fcm_token')->get();
            foreach ($admins as $admin) {
                \App\Services\FCMService::send(
                    $admin->fcm_token,
                    'طلب تسجيل مريض جديد',
                    "قام المريض {$user->name} بالتسجيل وهو بانتظار موافقتك."
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء حساب المريض بنجاح، يرجى الانتظار حتى تقوم الإدارة بتفعيل حسابك.'
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إنشاء الحساب، يرجى المحاولة لاحقاً.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {

        $request->validate([
            'login'    => 'required|string',
            'password' => 'required',
            'fcm_token' => 'nullable|string',
        ]);


        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone_number';


        $user = User::where($loginType, $request->login)->first();


        if (! $user || $user->role === 'admin' || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات الدخول (البريد/الجوال) أو كلمة المرور غير صحيحة.'
            ], 401);
        }


        if (! $user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'عذراً، هذا الحساب بانتظار تفعيل الإدارة.'
            ], 403);
        }

        // التحقق من حالة المريض (نشط/غير نشط)
        if ($user->role === 'patient') {
            $patientInfo = $user->patientInfo;
            if ($patientInfo && $patientInfo->status === 'inactive') {
                return response()->json([
                    'success' => false,
                    'message' => 'عذراً، هذا الحساب غير نشط حالياً. يرجى مراجعة الإدارة لتنشيط الحساب.'
                ], 403);
            }
        }

      
        // حفظ FCM Token إذا أُرسل مع الطلب
        if ($request->filled('fcm_token')) {
            // Nullify this FCM token for any other user to prevent ghost notifications
            User::where('fcm_token', $request->fcm_token)->update(['fcm_token' => null]);
            $user->update(['fcm_token' => $request->fcm_token]);
        }

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'data' => [
                'token' => $token,
                'user' => [
                    'id'           => $user->id,
                    'name'         => $user->name,
                    'phone_number' => $user->phone_number,
                    'email'        => $user->email,
                    'role'         => $user->role,
                ]
            ]
        ], 200);
    }
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->update(['fcm_token' => null]);
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الخروج بنجاح'
        ], 200);
    }
}
