<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// الاستدعاءات
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComunationController;
use App\Http\Controllers\Api\NurseController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\AdminController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ------------------------------------------
// مسارات محمية (تتطلب توكن Sanctum صالح)
// ------------------------------------------
Route::middleware('auth:sanctum')->group(function () {


    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });

    Route::post('/logout', [AuthController::class, 'logout']);


    Route::prefix('nurse')->group(function () {
        Route::get('/profile', [NurseController::class, 'getProfile']);
        Route::put('/profile', [NurseController::class, 'updateProfile']);
        Route::post('/profile/avatar', [NurseController::class, 'uploadAvatar']);
        Route::delete('/profile/avatar', [NurseController::class, 'deleteAvatar']);
        Route::get('/sessions', [NurseController::class, 'getTodaySessions']);
        Route::get('/sessions/filter', [NurseController::class, 'getSessionsByDate']);
        Route::post('/preparations', [NurseController::class, 'storePreparation']);
        Route::get('/upcoming', [NurseController::class, 'getUpcomingShift']);
        Route::get('/history', [NurseController::class, 'getRecentPatients']);
    });


    Route::prefix('patient')->group(function () {
        Route::get('/profile', [PatientController::class, 'getProfile']);
        Route::put('/profile', [PatientController::class, 'updateProfile']);
        Route::post('/profile/avatar', [PatientController::class, 'uploadAvatar']);
        Route::delete('/profile/avatar', [PatientController::class, 'deleteAvatar']);
        Route::get('/upcoming', [PatientController::class, 'getUpcomingAppointment']);
        Route::get('/history', [PatientController::class, 'getMedicalHistory']);
        Route::get('/appointments', [PatientController::class, 'getAppointments']);
        Route::get('/communications', [ComunationController::class, 'index']);
    });


    Route::prefix('admin')->group(function () {

        // إدارة الحسابات
        Route::get('/pending-accounts', [AdminController::class, 'getPendingAccounts']);     // جلب الطلبات المعلقة
        Route::post('/accounts/{userId}/approve', [AdminController::class, 'approveAccount']); // قبول حساب
        Route::delete('/accounts/{userId}/reject', [AdminController::class, 'rejectAccount']); // رفض وحذف حساب

        // إدارة المواعيد
        Route::get('/appointments', [AdminController::class, 'getAllAppointments']);            // عرض الكل
        Route::post('/appointments', [AdminController::class, 'addAppointment']);              // إضافة موعد
        Route::put('/appointments/{appointmentId}', [AdminController::class, 'updateAppointment']); // تعديل موعد
        Route::delete('/appointments/{appointmentId}', [AdminController::class, 'deleteAppointment']); // حذف موعد
    });

    
});

Route::post('/forgot-password/send-otp', [PasswordResetController::class, 'sendOtp']);
Route::post('/forgot-password/verify-otp', [PasswordResetController::class, 'verifyOtp']);
Route::post('/forgot-password/reset', [PasswordResetController::class, 'resetPassword']);
