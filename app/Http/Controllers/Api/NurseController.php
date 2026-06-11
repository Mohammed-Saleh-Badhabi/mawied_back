<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ApiNurseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Exception;

class NurseController extends Controller
{
    protected $nurseService;

    public function __construct(ApiNurseService $nurseService)
    {
        $this->nurseService = $nurseService;
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate(['avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048']);
        $user = $request->user();
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الصورة الشخصية بنجاح',
            'data'    => ['avatar_url' => Storage::url($path)],
        ]);
    }

    public function deleteAvatar(Request $request)
    {
        $user = $request->user();
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
            return response()->json(['success' => true, 'message' => 'تم حذف الصورة بنجاح']);
        }
        return response()->json(['success' => false, 'message' => 'لا توجد صورة لحذفها'], 400);
    }

    public function getTodaySessions(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'nurse') return response()->json(['success' => false, 'message' => 'غير مصرح لك بالوصول إلى هذه البيانات.'], 403);

        $data = $this->nurseService->getTodaySessions($user->id);
        if (empty($data)) {
            return response()->json(['success' => true, 'message' => 'لا يوجد لديك جلسات مجدولة لهذا اليوم.', 'data' => []], 200);
        }
        return response()->json(['success' => true, 'message' => 'تم جلب الجلسات بنجاح', 'data' => $data], 200);
    }

    public function getSessionsByDate(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'nurse') return response()->json(['success' => false, 'message' => 'غير مصرح لك بالوصول إلى هذه البيانات.'], 403);
        
        $request->validate(['date' => 'nullable|date_format:Y-m-d']);
        $data = $this->nurseService->getSessionsByDate($user->id, $request->date);

        if (empty($data)) {
            return response()->json(['success' => true, 'message' => 'لا يوجد لديك جلسات مجدولة.', 'data' => []], 200);
        }
        return response()->json(['success' => true, 'message' => 'تم جلب الجلسات بنجاح', 'data' => $data], 200);
    }

    public function getUpcomingShift(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'nurse') return response()->json(['success' => false, 'message' => 'غير مصرح لك بالوصول إلى هذه البيانات.'], 403);

        $data = $this->nurseService->getUpcomingShift($user->id);
        return response()->json(['success' => true, 'message' => 'تم جلب البيانات بنجاح', 'data' => $data], 200);
    }

    public function getRecentPatients(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'nurse') return response()->json(['success' => false, 'message' => 'غير مصرح لك بالوصول إلى هذه البيانات.'], 403);

        $data = $this->nurseService->getRecentPatients($user->id);
        return response()->json(['success' => true, 'message' => 'تم جلب المرضى السابقين بنجاح', 'data' => $data], 200);
    }

    public function storePreparation(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'nurse') return response()->json(['success' => false, 'message' => 'غير مصرح لك.'], 403);

        $validated = $request->validate([
            'appointment_id'        => 'required|exists:appointments,id',
            'is_prepared'           => 'required|boolean',
            'weight_before'         => 'nullable|numeric|min:10|max:300',
            'blood_pressure_before' => 'nullable|string|max:20',
            'weight_after'          => 'nullable|numeric|min:10|max:300',
            'blood_pressure_after'  => 'nullable|string|max:20',
            'notes'                 => 'nullable|string',
        ]);

        try {
            $this->nurseService->storePreparation($user->id, $validated);
            return response()->json(['success' => true, 'message' => 'تم حفظ بيانات الجلسة بنجاح وإنهاء الموعد.'], 201);
        } catch (Exception $e) {
            $code = $e->getCode() == 400 || $e->getCode() == 403 || $e->getCode() == 404 ? $e->getCode() : 500;
            return response()->json([
                'success' => false, 
                'message' => $e->getMessage() ?: 'حدث خطأ أثناء حفظ البيانات.', 
                'error' => $e->getMessage()
            ], $code);
        }
    }

    public function getProfile(Request $request)
    {
        return response()->json(['success' => true, 'data' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name'         => 'sometimes|required|string|max:255',
            'phone_number' => ['sometimes', 'required', 'digits:9', Rule::unique('users')->ignore($user->id)],
            'email'        => ['sometimes', 'nullable', 'email', Rule::unique('users')->ignore($user->id)],
            'status'       => 'sometimes|required|in:inactive',
            'current_password' => 'required_with:password|string',
            'password'         => 'sometimes|required|string|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['success' => false, 'message' => 'كلمة المرور الحالية غير صحيحة'], 400);
            }
        }

        $userData = $request->only(['name', 'phone_number', 'email']);
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        if ($request->input('status') === 'inactive') {
            $userData['is_active'] = 0;
        }

        $user->update($userData);
        return response()->json(['success' => true, 'message' => 'تم التحديث بنجاح', 'data' => $user]);
    }
}
