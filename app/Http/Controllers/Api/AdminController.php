<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ApiAdminService;
use Illuminate\Http\Request;
use Exception;

class AdminController extends Controller
{
    protected $adminService;

    public function __construct(ApiAdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    private function checkAdmin(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            abort(response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول. هذه الصلاحية للمسؤول فقط.'
            ], 403));
        }
    }

    public function getPendingAccounts(Request $request)
    {
        $this->checkAdmin($request);
        $data = $this->adminService->getPendingAccounts();
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function approveAccount(Request $request, $userId)
    {
        $this->checkAdmin($request);

        try {
            $user = $this->adminService->approveAccount($userId);
            return response()->json([
                'success' => true,
                'message' => "تم قبول حساب {$user->name} وإرسال إشعار له."
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() == 400 ? 400 : 500;
            return response()->json(['success' => false, 'message' => $e->getMessage()], $code);
        }
    }

    public function rejectAccount(Request $request, $userId)
    {
        $this->checkAdmin($request);
        $request->validate(['reason' => 'nullable|string|max:500']);
        $reason = $request->reason ?? 'لم يتم توضيح السبب.';
        
        $this->adminService->rejectAccount($userId, $reason);

        return response()->json([
            'success' => true,
            'message' => "تم رفض الحساب وحذف البيانات وإرسال إشعار للمستخدم."
        ]);
    }

    public function addAppointment(Request $request)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'patients_info_id' => 'required|exists:patients_info,id',
            'bed_id'           => 'required|exists:beds,id',
            'nurse_id'         => 'nullable|exists:users,id',
            'appointment_date' => 'required',
            'appointment_time' => 'required|date_format:H:i',
            'notes'            => 'nullable|string|max:500',
        ]);

        try {
            $appointment = $this->adminService->addAppointment($validated);
            return response()->json([
                'success' => true,
                'message' => 'تم إضافة الموعد وإرسال إشعار للمريض.',
                'data'    => [
                    'id'               => $appointment->id,
                    'appointment_date' => \Carbon\Carbon::parse($appointment->appointment_date)->format('Y/m/d H:i'),
                    'state'            => $appointment->state,
                ]
            ], 201);
        } catch (Exception $e) {
            $code = $e->getCode() == 422 ? 422 : 500;
            return response()->json(['success' => false, 'message' => $e->getMessage()], $code);
        }
    }

    public function updateAppointment(Request $request, $appointmentId)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'bed_id'           => 'sometimes|required|exists:beds,id',
            'nurse_id'         => 'sometimes|nullable|exists:users,id',
            'appointment_date' => 'sometimes|required',
            'appointment_time' => 'sometimes|required|date_format:H:i',
            'state'            => 'sometimes|required|in:pending,active,completed,cancelled',
            'notes'            => 'nullable|string|max:500',
        ]);

        try {
            $this->adminService->updateAppointment($appointmentId, $validated);
            return response()->json([
                'success' => true,
                'message' => 'تم تعديل الموعد وإرسال إشعار للمريض.',
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() == 422 ? 422 : 500;
            return response()->json(['success' => false, 'message' => $e->getMessage()], $code);
        }
    }

    public function deleteAppointment(Request $request, $appointmentId)
    {
        $this->checkAdmin($request);
        $request->validate(['reason' => 'nullable|string|max:500']);
        $reason = $request->reason ?? 'لم يتم توضيح السبب.';
        
        $this->adminService->deleteAppointment($appointmentId, $reason);

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الموعد وإرسال إشعار للمريض.',
        ]);
    }

    public function getAllAppointments(Request $request)
    {
        $this->checkAdmin($request);
        $result = $this->adminService->getAllAppointments();

        return response()->json([
            'success'      => true,
            'data'         => $result['data'],
            'current_page' => $result['current_page'],
            'last_page'    => $result['last_page'],
            'total'        => $result['total'],
        ]);
    }
}
