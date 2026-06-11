<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RequestController;
use App\Http\Controllers\Admin\NurseController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ComunationController;
use App\Http\Controllers\Admin\SessionRecordController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\GlobalSearchController;

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login.view');
Route::post('login', [AuthController::class, 'login'])->name('login');


Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::middleware(['auth', 'admin'])->group(function () {
    
    // حفظ الـ FCM Token للويب
    Route::post('/save-fcm-token', [ProfileController::class, 'saveFCMToken'])->name('save.fcm.token');

    // الصفحة الرئيسية
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/search', [GlobalSearchController::class, 'index'])->name('global.search');
    // إدارة الطلبات
    Route::prefix('requests')->name('requests.')->group(function () {
        Route::get('', [RequestController::class, 'index'])->name('index');
        Route::get('/{id}', [RequestController::class, 'show'])->name('show');
        Route::post('/{id}/accept', [RequestController::class, 'accept'])->name('accept');
        Route::post('/{id}/reject', [RequestController::class, 'reject'])->name('reject');
        Route::delete('/{id}/reject', [RequestController::class, 'reject']);
    });

    //
    Route::get('nurses/export/pdf', [NurseController::class, 'exportPDF'])->name('nurses.pdf');
    Route::resource('nurses', NurseController::class);

    // إدارة المرضى
    Route::get('patients/export/pdf', [PatientController::class, 'generatePDF'])->name('patients.pdf');
    Route::resource('patients', PatientController::class);

    // إدارة الغرف
    Route::get('rooms/export/pdf', [RoomController::class, 'exportPDF'])->name('rooms.pdf');
    Route::resource('rooms', RoomController::class);

    Route::prefix('patient-records')->name('patient_records.')->group(function () {

        Route::get('/', [SessionRecordController::class, 'index'])->name('index');

        // مسار المستوى الثاني (الجلسة/الغرفة)
        Route::get('/session/{roomId}/{date}', [SessionRecordController::class, 'showSession'])->name('showSession');
        Route::get('/session/{roomId}/{date}/pdf', [SessionRecordController::class, 'exportSessionPdf'])->name('exportSessionPdf');

        // مسار المستوى الثالث (السجل الشامل للمريض)
        Route::get('/patient/{id}', [SessionRecordController::class, 'showPatient'])->name('showPatient');
        Route::get('/patient/{id}/pdf', [SessionRecordController::class, 'exportPatientPdf'])->name('exportPatientPdf');
    });

    // Route::get('/patient-records', [PatientRecordController::class, 'index'])->name('patient_records.index');
    // Route::get('/patient-records/{id}', [PatientRecordController::class, 'show'])->name('patient_records.show');
    // Route::get('/patient-records/{id}/pdf', [PatientRecordController::class, 'exportPdf'])->name('patient_records.pdf');
    // إدارة الاتصالات
    Route::resource('comunations', ComunationController::class);



    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::get('/edit_profile', [SettingController::class, 'edit_profile'])->name('edit_profile');
        Route::put('/update-profile', [SettingController::class, 'update'])->name('update_profile');
    });

    Route::prefix('settings/backups')->group(function () {

        Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/create', [BackupController::class, 'create'])->name('backups.create');
        Route::get('/backups/download/{file}', [BackupController::class, 'download'])->name('backups.download');
        Route::delete('/backups/delete/{file}', [BackupController::class, 'delete'])->name('backups.delete');
    });

    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index');
        Route::get('/create', [AppointmentController::class, 'create'])->name('create');
        Route::get('/export/pdf', [AppointmentController::class, 'exportPDF'])->name('pdf');
        Route::post('/store-group', [AppointmentController::class, 'storeGroup'])->name('storeGroup');
        Route::get('/rooms/{room}/show', [AppointmentController::class, 'showRoom'])->name('rooms.showRoom');
        Route::get('/rooms/{room}/pdf', [AppointmentController::class, 'exportRoomPDF'])->name('rooms.pdf');
        Route::get('/{appointment}/edit', [AppointmentController::class, 'edit'])->name('edit');
        Route::put('/{appointment}', [AppointmentController::class, 'update'])->name('update');
        Route::delete('/{appointment}', [AppointmentController::class, 'destroy'])->name('destroy');
    });
});
