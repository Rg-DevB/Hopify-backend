<?php

declare(strict_types=1);

use App\Modules\Patient\Controllers\AllergyController;
use App\Modules\Patient\Controllers\MedicalAntecedentController;
use App\Modules\Patient\Controllers\PatientController;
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
    Route::apiResource('patients', PatientController::class);

    Route::get('patients/{patientUuid}/allergies', [AllergyController::class, 'index']);
    Route::post('patients/{patientUuid}/allergies', [AllergyController::class, 'store']);
    Route::get('allergies/{uuid}', [AllergyController::class, 'show']);
    Route::put('allergies/{uuid}', [AllergyController::class, 'update']);
    Route::delete('allergies/{uuid}', [AllergyController::class, 'destroy']);

    Route::get('patients/{patientUuid}/medical-antecedents', [MedicalAntecedentController::class, 'index']);
    Route::post('patients/{patientUuid}/medical-antecedents', [MedicalAntecedentController::class, 'store']);
    Route::get('medical-antecedents/{uuid}', [MedicalAntecedentController::class, 'show']);
    Route::put('medical-antecedents/{uuid}', [MedicalAntecedentController::class, 'update']);
    Route::delete('medical-antecedents/{uuid}', [MedicalAntecedentController::class, 'destroy']);
});
