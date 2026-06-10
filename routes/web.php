<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MedicalTeamController;
use App\Http\Controllers\Public\DocumentationController;
use App\Http\Controllers\Public\FeedbackController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Public\EMSRegistrationController;
use App\Http\Controllers\Management\EMSRegistrationManagementController;

/*
|--------------------------------------------------------------------------
| EMS SUNSHYNE Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/tenaga-medis', [MedicalTeamController::class, 'index']);

Route::get('/dokumentasi', [DocumentationController::class, 'index']);

Route::get('/kesan-pesan', [FeedbackController::class, 'index']);


/*
|--------------------------------------------------------------------------
| PUBLIC FORM SUBMIT
|--------------------------------------------------------------------------
*/

Route::post('/janji-dokter', [PublicController::class, 'storeAppointment'])
    ->name('doctor.appointment');

Route::post('/farmasi/order', [PublicController::class, 'storeMedicineOrder'])
    ->name('medicine.order');

Route::post('/kesan-pesan', [PublicController::class, 'storeFeedback'])
    ->name('feedback.store');

Route::post('/pendaftaran-ems', [EMSRegistrationController::class, 'store'])
    ->name('ems.register');

Route::get('/management/ems-registrations', [EMSRegistrationManagementController::class, 'index'])
    ->name('management.ems-registrations.index');
Route::post('/management/ems-registrations/batches', [EMSRegistrationManagementController::class, 'storeBatch'])
    ->name('management.ems-registrations.batches.store');
Route::post('/management/ems-registrations/batches/{batch}/toggle', [EMSRegistrationManagementController::class, 'toggleBatch'])
    ->name('management.ems-registrations.batches.toggle');
Route::delete('/management/ems-registrations/batches/{batch}', [EMSRegistrationManagementController::class, 'destroyBatch'])
    ->name('management.ems-registrations.batches.destroy');

Route::get('/management/ems-registrations/batch/{batch}', [EMSRegistrationManagementController::class, 'showBatch'])
    ->name('management.ems-registrations.batch.show');

Route::get('/management/ems-registrations/batch/{batch}/export/excel', [EMSRegistrationManagementController::class, 'exportExcel'])
    ->name('management.ems-registrations.export.excel');
Route::get('/management/ems-registrations/batch/{batch}/export/xlsx', [EMSRegistrationManagementController::class, 'exportXlsx'])
    ->name('management.ems-registrations.export.xlsx');
Route::get('/management/ems-registrations/batch/{batch}/export/pdf', [EMSRegistrationManagementController::class, 'exportPdf'])
    ->name('management.ems-registrations.export.pdf');
Route::get('/management/ems-registrations/batch/{batch}/export/word', [EMSRegistrationManagementController::class, 'exportWord'])
    ->name('management.ems-registrations.export.word');
Route::post('/management/ems-registrations/{registration}/status', [EMSRegistrationManagementController::class, 'updateStatus'])
    ->name('management.ems-registrations.status');

Route::delete('/management/ems-registrations/{registration}', [EMSRegistrationManagementController::class, 'destroy'])
    ->name('management.ems-registrations.destroy');

use App\Http\Controllers\Management\DashboardController;

Route::get('/management/dashboard', [DashboardController::class, 'index'])->name('management.dashboard');
