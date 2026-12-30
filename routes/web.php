<?php

declare(strict_types=1);

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AssetComponentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnvHealthAggregateController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\PrivateMediaController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SanitationUnitController;
use App\Http\Controllers\SlfDocumentController;
use App\Http\Controllers\StandardsConfigController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WaterUtilityController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

// Public Anonymous QR Reporting (Kepdirjen 13/2026 SafeIndeks)
Route::get('/lapor/{qrToken}', [PublicReportController::class, 'create'])->name('public.report.create');
Route::post('/lapor/{qrToken}', [PublicReportController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('public.report.store');
Route::get('/lapor-status', [PublicReportController::class, 'status'])->name('public.report.status');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated SIM-PESANTREN-RBM Application
Route::middleware('auth')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    // M1: Master Aset & Asrama
    Route::resource('buildings', BuildingController::class);
    Route::get('/buildings/{building}/qr-labels', [BuildingController::class, 'qrLabels'])->name('buildings.qr-labels');
    Route::post('/buildings/{building}/rooms', [RoomController::class, 'store'])->name('buildings.rooms.store');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
    Route::post('/buildings/{building}/sanitation-units', [SanitationUnitController::class, 'store'])->name('buildings.sanitation-units.store');
    Route::patch('/sanitation-units/{sanitationUnit}/condition', [SanitationUnitController::class, 'updateCondition'])->name('sanitation-units.update-condition');
    Route::delete('/sanitation-units/{sanitationUnit}', [SanitationUnitController::class, 'destroy'])->name('sanitation-units.destroy');
    Route::post('/buildings/{building}/assets', [AssetComponentController::class, 'store'])->name('buildings.assets.store');
    Route::delete('/assets/{assetComponent}', [AssetComponentController::class, 'destroy'])->name('assets.destroy');

    // M2: Konfigurasi Standar, User, Audit Log
    Route::get('/standards-config', [StandardsConfigController::class, 'index'])->name('standards.index');
    Route::post('/standards-config/switch', [StandardsConfigController::class, 'switchProfile'])->name('standards.switch');
    Route::put('/standards-config/{standardsConfig}', [StandardsConfigController::class, 'update'])->name('standards.update');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}', [UserController::class, 'updateRole'])->name('users.update-role');
    Route::get('/audit-logs', [ActivityLogController::class, 'index'])->name('audit-logs.index');

    // M3: Inspeksi Berkala & Temuan
    Route::resource('inspections', InspectionController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('/inspections/{inspection}/status', [InspectionController::class, 'updateStatus'])->name('inspections.update-status');
    Route::get('/inspections/{inspection}/pdf', [InspectionController::class, 'pdf'])->name('inspections.pdf');

    Route::resource('findings', FindingController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('/findings/{finding}/status', [FindingController::class, 'updateStatus'])->name('findings.update-status');
    Route::post('/findings/{finding}/create-work-order', [FindingController::class, 'createWorkOrder'])->name('findings.create-work-order');

    // M5: Work Order (CMMS)
    Route::resource('work-orders', WorkOrderController::class)->only(['index', 'store', 'show']);
    Route::post('/work-orders/{workOrder}/transition', [WorkOrderController::class, 'transition'])->name('work-orders.transition');

    // M6: Air Bersih & Kesling (UU PDP 27/2022)
    Route::get('/water-utilities', [WaterUtilityController::class, 'index'])->name('water.index');
    Route::post('/water-utilities', [WaterUtilityController::class, 'store'])->name('water.store');
    Route::get('/env-health', [EnvHealthAggregateController::class, 'index'])->name('env-health.index');
    Route::post('/env-health', [EnvHealthAggregateController::class, 'store'])->name('env-health.store');

    // M7: Kepatuhan SLF & Dokumen Privat
    Route::get('/slf-documents', [SlfDocumentController::class, 'index'])->name('slf.index');
    Route::post('/slf-documents', [SlfDocumentController::class, 'store'])->name('slf.store');
    Route::get('/slf-documents/{slfDocument}/download', [SlfDocumentController::class, 'download'])->name('slf.download');
    Route::post('/slf-documents/check-expiry', [SlfDocumentController::class, 'checkExpiry'])->name('slf.check-expiry');
    Route::delete('/slf-documents/{slfDocument}', [SlfDocumentController::class, 'destroy'])->name('slf.destroy');

    // M8: Triase Laporan QR & Ekspor PDF/Excel
    Route::get('/public-reports', [PublicReportController::class, 'index'])->name('public-reports.index');
    Route::post('/public-reports/{publicReport}/convert', [PublicReportController::class, 'convertToFinding'])->name('public-reports.convert');
    Route::post('/public-reports/{publicReport}/reject', [PublicReportController::class, 'reject'])->name('public-reports.reject');

    Route::get('/exports/compliance-pdf', [ExportController::class, 'compliancePdf'])->name('exports.compliance-pdf');
    Route::get('/exports/compliance-xlsx', [ExportController::class, 'complianceXlsx'])->name('exports.compliance-xlsx');

    // Private Media (signed/auth protected)
    Route::get('/private-media/{media}', [PrivateMediaController::class, 'show'])->name('private-media.show');
});
