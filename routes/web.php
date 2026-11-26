<?php

use App\Http\Controllers\Admin\AdminDamageController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDeviceCatalogController;
use App\Http\Controllers\Admin\AdminDiagnosisController;
use App\Http\Controllers\Admin\AdminRepairCostController;
use App\Http\Controllers\Admin\AdminRepairDecisionController;
use App\Http\Controllers\Admin\AdminRepairGuideController;
use App\Http\Controllers\Admin\AdminSdgsImpactController;
use App\Http\Controllers\Admin\AdminSparePartController;
use App\Http\Controllers\Admin\AdminSystemController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NearbyServiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SdgsImpactController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. Public Routes
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guides/{slug}', [GuideController::class, 'show'])->name('guides.show');
Route::get('/impact', [SdgsImpactController::class, 'index'])->name('impact.index');

// =========================================================================
// 2. User Authenticated Routes
// =========================================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Diagnosis Routes
    Route::get('/diagnosis', [DiagnosisController::class, 'create'])->name('diagnosis.create');
    Route::post('/diagnosis', [DiagnosisController::class, 'store'])
        ->middleware('throttle:diagnosis-submission')
        ->name('diagnosis.store');
    Route::get('/diagnosis/history', [DiagnosisController::class, 'history'])->name('diagnosis.history');
    Route::get('/diagnosis/{id}', [DiagnosisController::class, 'show'])->name('diagnosis.show')->whereNumber('id');
    Route::get('/diagnosis/{id}/pdf', [DiagnosisController::class, 'exportPdf'])->name('diagnosis.pdf')->whereNumber('id');
    Route::get('/diagnosis/images/{image}', [DiagnosisController::class, 'serveImage'])->name('diagnosis.image')->whereNumber('image');
    Route::post('/diagnosis/{diagnosis}/confirm-repair', [SdgsImpactController::class, 'storeConfirmation'])->name('diagnosis.confirm-repair')->whereNumber('diagnosis');

    // Nearby Repair Services (Google Places API Proxy)
    Route::get('/api/nearby-services', [NearbyServiceController::class, 'index'])->name('api.nearby-services');

    // User Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// 3. Admin Protected Workspace Routes
// =========================================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Overview
    Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Master Data: Device Catalog
    Route::get('/devices', [AdminDeviceCatalogController::class, 'index'])->name('devices.index');
    Route::post('/devices', [AdminDeviceCatalogController::class, 'store'])->name('devices.store');
    Route::put('/devices/{device}', [AdminDeviceCatalogController::class, 'update'])->name('devices.update')->whereNumber('device');
    Route::delete('/devices/{device}', [AdminDeviceCatalogController::class, 'destroy'])->name('devices.destroy')->whereNumber('device');
    Route::post('/devices/import', [AdminDeviceCatalogController::class, 'import'])->name('devices.import');
    Route::post('/devices/sources', [AdminDeviceCatalogController::class, 'storeSource'])->name('devices.sources.store');
    Route::post('/devices/sources/{source}/sync', [AdminDeviceCatalogController::class, 'syncSource'])->name('devices.sources.sync')->whereNumber('source');

    // Master Data: Damage Categories & Symptoms
    Route::get('/damages', [AdminDamageController::class, 'index'])->name('damages.index');
    Route::post('/damages/categories', [AdminDamageController::class, 'storeCategory'])->name('damages.categories.store');
    Route::put('/damages/categories/{category}', [AdminDamageController::class, 'updateCategory'])->name('damages.categories.update')->whereNumber('category');
    Route::delete('/damages/categories/{category}', [AdminDamageController::class, 'destroyCategory'])->name('damages.categories.destroy')->whereNumber('category');
    Route::post('/damages/symptoms', [AdminDamageController::class, 'storeSymptom'])->name('damages.symptoms.store');
    Route::put('/damages/symptoms/{symptom}', [AdminDamageController::class, 'updateSymptom'])->name('damages.symptoms.update')->whereNumber('symptom');
    Route::delete('/damages/symptoms/{symptom}', [AdminDamageController::class, 'destroySymptom'])->name('damages.symptoms.destroy')->whereNumber('symptom');

    // Master Data: Spare Parts Management
    Route::get('/spare-parts', [AdminSparePartController::class, 'index'])->name('spare-parts.index');
    Route::post('/spare-parts', [AdminSparePartController::class, 'store'])->name('spare-parts.store');
    Route::put('/spare-parts/{price}', [AdminSparePartController::class, 'update'])->name('spare-parts.update')->whereNumber('price');
    Route::delete('/spare-parts/{price}', [AdminSparePartController::class, 'destroy'])->name('spare-parts.destroy')->whereNumber('price');
    Route::post('/spare-parts/import', [AdminSparePartController::class, 'import'])->name('spare-parts.import');
    Route::post('/spare-parts/price-sources', [AdminSparePartController::class, 'storePriceSource'])->name('spare-parts.price-sources.store');

    // Master Data: Repair Guides
    Route::get('/guides', [AdminRepairGuideController::class, 'index'])->name('guides.index');
    Route::post('/guides', [AdminRepairGuideController::class, 'store'])->name('guides.store');
    Route::put('/guides/{guide}', [AdminRepairGuideController::class, 'update'])->name('guides.update')->whereNumber('guide');
    Route::delete('/guides/{guide}', [AdminRepairGuideController::class, 'destroy'])->name('guides.destroy')->whereNumber('guide');

    // Operations: Diagnosis Monitoring
    Route::get('/diagnoses', [AdminDiagnosisController::class, 'index'])->name('diagnoses.index');
    Route::get('/diagnoses/{diagnosis}', [AdminDiagnosisController::class, 'show'])->name('diagnoses.show')->whereNumber('diagnosis');

    // Operations: Repair Cost Management
    Route::get('/repair-costs', [AdminRepairCostController::class, 'index'])->name('repair-costs.index');
    Route::post('/repair-costs/service-fees', [AdminRepairCostController::class, 'storeFee'])->name('repair-costs.service-fees.store');
    Route::put('/repair-costs/service-fees/{fee}', [AdminRepairCostController::class, 'updateFee'])->name('repair-costs.service-fees.update')->whereNumber('fee');
    Route::delete('/repair-costs/service-fees/{fee}', [AdminRepairCostController::class, 'destroyFee'])->name('repair-costs.service-fees.destroy')->whereNumber('fee');

    // Operations: Repair Decision Settings (Repair vs Replace)
    Route::get('/repair-decisions', [AdminRepairDecisionController::class, 'index'])->name('repair-decisions.index');
    Route::post('/repair-decisions', [AdminRepairDecisionController::class, 'update'])->name('repair-decisions.update');

    // Sustainability: SDGs Impact Monitoring
    Route::get('/impact', [AdminSdgsImpactController::class, 'index'])->name('impact.index');
    Route::get('/impact/export', [AdminSdgsImpactController::class, 'export'])->name('impact.export');

    // System: User Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role')->whereNumber('user');
    Route::put('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status')->whereNumber('user');

    // System: Settings & Activity Logs
    Route::get('/settings', [AdminSystemController::class, 'settings'])->name('settings.index');
    Route::get('/activity-logs', [AdminSystemController::class, 'activityLogs'])->name('activity-logs.index');
});

require __DIR__.'/auth.php';
