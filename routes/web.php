<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyAttachmentController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('properties', PropertyController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('tenants', TenantController::class);
    Route::get('tenants/{tenant}/report', [TenantController::class, 'showReport'])->name('tenants.report');
    Route::get('tenants/{tenant}/download-report', [TenantController::class, 'downloadReport'])->name('tenants.download-report');
    Route::post('tenants/{tenant}/pay-due', [TenantController::class, 'payDue'])->name('tenants.pay-due');

    Route::get('bills/generate', [BillController::class, 'showGenerate'])->name('bills.generate');
    Route::post('bills/generate', [BillController::class, 'generate'])->name('bills.store_generate');
    Route::get('bills', [BillController::class, 'index'])->name('bills.index');
    Route::post('bills/{bill}/pay', [BillController::class, 'updatePayment'])->name('bills.pay');

    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('attachments', PropertyAttachmentController::class)->only(['index', 'store', 'destroy']);
});
