<?php

declare(strict_types=1);

use App\Modules\Pharmacy\Controllers\DrugInteractionController;
use App\Modules\Pharmacy\Controllers\MedicationInventoryController;
use App\Modules\Pharmacy\Controllers\MedicationTransactionController;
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
    Route::get('medication-inventory/low-stock', [MedicationInventoryController::class, 'lowStock']);
    Route::get('medication-inventory/medication/{medicationUuid}', [MedicationInventoryController::class, 'byMedication']);
    Route::apiResource('medication-inventory', MedicationInventoryController::class);

    Route::apiResource('medication-transactions', MedicationTransactionController::class)
        ->only(['index', 'store', 'show']);

    Route::apiResource('drug-interactions', DrugInteractionController::class);
});
