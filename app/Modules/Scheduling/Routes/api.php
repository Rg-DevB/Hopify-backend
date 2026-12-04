<?php

declare(strict_types=1);

use App\Modules\Scheduling\Controllers\AppointmentController;
use App\Modules\Scheduling\Controllers\DoctorScheduleController;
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
    Route::get('appointments', [AppointmentController::class, 'index']);
    Route::post('appointments', [AppointmentController::class, 'store']);
    Route::get('appointments/doctor/{doctorUuid}', [AppointmentController::class, 'byDoctor']);
    Route::get('appointments/patient/{patientUuid}', [AppointmentController::class, 'byPatient']);
    Route::get('appointments/{uuid}', [AppointmentController::class, 'show']);
    Route::put('appointments/{uuid}', [AppointmentController::class, 'update']);
    Route::patch('appointments/{uuid}/status', [AppointmentController::class, 'updateStatus']);
    Route::match(['post', 'patch'], 'appointments/{uuid}/cancel', [AppointmentController::class, 'cancel']);
    Route::post('appointments/{uuid}/confirm', [AppointmentController::class, 'confirm']);
    Route::post('appointments/{uuid}/complete', [AppointmentController::class, 'complete']);

    Route::get('doctor-schedules/doctor/{doctorUuid}', [DoctorScheduleController::class, 'byDoctor']);
    Route::apiResource('doctor-schedules', DoctorScheduleController::class);
});
