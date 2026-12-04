<?php

declare(strict_types=1);

use App\Modules\Billing\Controllers\InsuranceClaimController;
use App\Modules\Billing\Controllers\InvoiceController;
use App\Modules\Billing\Controllers\PaymentController;
use App\Modules\Billing\Controllers\TariffController;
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
    Route::get('invoices/patient/{patientUuid}', [InvoiceController::class, 'byPatient']);
    Route::post('invoices/{uuid}/payments', [InvoiceController::class, 'recordPayment']);
    Route::apiResource('invoices', InvoiceController::class);

    Route::apiResource('tariffs', TariffController::class);

    Route::get('payments/invoice/{invoiceUuid}', [PaymentController::class, 'byInvoice']);
    Route::apiResource('payments', PaymentController::class)->only(['index', 'show']);

    Route::apiResource('insurance-claims', InsuranceClaimController::class);
});
