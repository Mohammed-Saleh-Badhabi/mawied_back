<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PatientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    protected $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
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
            'message' => 'تم رفع الصورة بنجاح',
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

    public function getUpcomingAppointment(Request $request)
    {
        $data = $this->patientService->getUpcomingAppointment($request->user());
        if (!$data) {
            return response()->json(['success' => true, 'message' => 'لا يوجد مواعيد قادمة.', 'data' => null]);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function getAppointments(Request $request)
    {
        $data = $this->patientService->getAppointments($request->user());
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function getMedicalHistory(Request $request)
    {
        $data = $this->patientService->getMedicalHistory($request->user());
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function getProfile(Request $request)
    {
        $user = $request->user()->load('patientInfo');
        return response()->json(['success' => true, 'data' => $user]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name'         => 'sometimes|required|string|max:255',
            'phone_number' => ['sometimes', 'required', 'string', 'min:9', 'max:10', Rule::unique('users')->ignore($user->id)],
            'email'        => ['sometimes', 'nullable', 'email', Rule::unique('users')->ignore($user->id)],
            'current_password' => 'required_with:password|string',
            'password'         => 'sometimes|required|string|min:8|confirmed',
            'birth_day'              => 'sometimes|required|date',
            'address'                => 'sometimes|required|string|max:255',
            'status'                 => 'sometimes|required|in:active,inactive,recovered,traveling',
            'name_companion'         => 'sometimes|required|string|max:255',
            'phone_number_companion' => 'sometimes|required|digits:9',
            'relation_companion'     => 'sometimes|required|string|max:100',
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['success' => false, 'message' => 'كلمة المرور الحالية غير صحيحة'], 400);
            }
        }

        try {
            $userData = $request->only(['name', 'phone_number', 'email', 'is_active']);
            if (isset($userData['phone_number']) && str_starts_with($userData['phone_number'], '0')) {
                $userData['phone_number'] = substr($userData['phone_number'], 1);
            }
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $infoData = $request->only(['birth_day', 'address', 'status', 'name_companion', 'phone_number_companion', 'relation_companion']);
            
            $updatedUser = $this->patientService->updateApiProfile($user, $userData, $infoData);
            return response()->json(['success' => true, 'message' => 'تم تحديث البيانات بنجاح', 'data' => $updatedUser]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'خطأ في التحديث', 'error' => $e->getMessage()], 500);
        }
    }
}
