<?php

declare(strict_types=1);

use App\Modules\Foundation\Controllers\AuditLogController;
use App\Modules\Foundation\Controllers\AuthController;
use App\Modules\Foundation\Controllers\DashboardController;
use App\Modules\Foundation\Controllers\DepartmentController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

// Clinic registration happens on the central domain: no tenant
// exists yet, so no tenancy middleware here.
Route::middleware(['api'])->prefix('api/v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
});

// Login happens on the tenant domain (users live in the tenant
// database), but without authentication.
Route::middleware([
    'api',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->prefix('api/v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware([
    'api',
    // Tenancy must be initialized before Sanctum: personal
    // access tokens live in the tenant database.
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    'auth:sanctum',
])->prefix('api/v1')->group(function () {
    Route::apiResource('departments', DepartmentController::class);
    Route::get('audit-logs', [AuditLogController::class, 'index']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);

    Route::prefix('dashboard')->group(function () {
        Route::get('kpis', [DashboardController::class, 'kpis']);
        Route::get('beds', [DashboardController::class, 'beds']);
        Route::get('appointments/today', [DashboardController::class, 'appointmentsToday']);
        Route::get('alerts', [DashboardController::class, 'alerts']);
        Route::get('clinical', [DashboardController::class, 'clinical']);
        Route::get('pharmacy', [DashboardController::class, 'pharmacy']);
        Route::get('finance', [DashboardController::class, 'finance']);
        Route::get('hr', [DashboardController::class, 'hr']);
        Route::get('charts', [DashboardController::class, 'charts']);
        Route::get('feed', [DashboardController::class, 'feed']);
    });
});
