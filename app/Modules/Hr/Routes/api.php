<?php

declare(strict_types=1);

use App\Modules\Hr\Controllers\EmployeeController;
use App\Modules\Hr\Controllers\LeaveRequestController;
use App\Modules\Hr\Controllers\ShiftController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::middleware([
    'api',
    // Tenancy must be initialized before Sanctum: personal
    // access tokens live in the tenant database.
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    'auth:sanctum',
])->prefix('api/v1')->group(function () {
    Route::get('employees/doctors', [EmployeeController::class, 'doctors']);
    Route::get('employees/department/{departmentUuid}', [EmployeeController::class, 'byDepartment']);
    Route::apiResource('employees', EmployeeController::class);

    Route::apiResource('shifts', ShiftController::class);

    Route::post('leave-requests/{uuid}/approve', [LeaveRequestController::class, 'approve']);
    Route::post('leave-requests/{uuid}/reject', [LeaveRequestController::class, 'reject']);
    Route::apiResource('leave-requests', LeaveRequestController::class);
});
