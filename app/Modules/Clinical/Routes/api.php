<?php

declare(strict_types=1);

use App\Modules\Clinical\Controllers\ConsultationController;
use App\Modules\Clinical\Controllers\ImagingOrderController;
use App\Modules\Clinical\Controllers\LabOrderController;
use App\Modules\Clinical\Controllers\PrescriptionController;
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
    Route::get('consultations', [ConsultationController::class, 'index']);
    Route::post('consultations', [ConsultationController::class, 'store']);
    Route::get('consultations/patient/{patientUuid}', [ConsultationController::class, 'byPatient']);
    Route::get('consultations/doctor/{doctorUuid}', [ConsultationController::class, 'byDoctor']);
    Route::get('consultations/{uuid}', [ConsultationController::class, 'show']);
    Route::put('consultations/{uuid}', [ConsultationController::class, 'update']);
    Route::post('consultations/{uuid}/finalize', [ConsultationController::class, 'finalize']);

    Route::get('prescriptions', [PrescriptionController::class, 'index']);
    Route::post('prescriptions', [PrescriptionController::class, 'store']);
    Route::get('prescriptions/patient/{patientUuid}', [PrescriptionController::class, 'byPatient']);
    Route::get('prescriptions/patient/{patientUuid}/active', [PrescriptionController::class, 'activeForPatient']);
    Route::get('prescriptions/doctor/{doctorUuid}', [PrescriptionController::class, 'byDoctor']);
    Route::get('prescriptions/{uuid}', [PrescriptionController::class, 'show']);
    Route::post('prescriptions/{uuid}/cancel', [PrescriptionController::class, 'cancel']);
    Route::post('prescriptions/{uuid}/dispense', [PrescriptionController::class, 'dispense']);

    Route::get('lab-orders', [LabOrderController::class, 'index']);
    Route::post('lab-orders', [LabOrderController::class, 'store']);
    Route::get('lab-orders/patient/{patientUuid}', [LabOrderController::class, 'byPatient']);
    Route::get('lab-orders/{uuid}', [LabOrderController::class, 'show']);
    Route::post('lab-orders/{uuid}/results', [LabOrderController::class, 'recordResult']);
    Route::post('lab-results/{resultUuid}/validate', [LabOrderController::class, 'validateResult']);

    Route::get('imaging-orders', [ImagingOrderController::class, 'index']);
    Route::post('imaging-orders', [ImagingOrderController::class, 'store']);
    Route::get('imaging-orders/patient/{patientUuid}', [ImagingOrderController::class, 'byPatient']);
    Route::get('imaging-orders/{uuid}', [ImagingOrderController::class, 'show']);
    Route::post('imaging-orders/{uuid}/results', [ImagingOrderController::class, 'recordResult']);
    Route::post('imaging-results/{resultUuid}/report', [ImagingOrderController::class, 'reportResult']);
});
