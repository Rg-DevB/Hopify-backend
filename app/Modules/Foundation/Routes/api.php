<?php

declare(strict_types=1);

use App\Modules\Foundation\Controllers\AuthController;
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
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
});
