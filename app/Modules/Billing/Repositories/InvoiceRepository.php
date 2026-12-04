<?php

declare(strict_types=1);

namespace App\Modules\Billing\Repositories;

use App\Modules\Billing\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Invoice::query()
            ->with(['patient', 'items'])
            ->when(isset($filters['patient_uuid']), fn ($q) => $q->where('patient_uuid', $filters['patient_uuid']))
            ->when(isset($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(isset($filters['type']), fn ($q) => $q->where('type', $filters['type']))
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findByUuid(string $uuid): ?Invoice
    {
        return Invoice::with(['patient', 'createdBy', 'items.tariff', 'payments', 'insuranceClaims'])->find($uuid);
    }

    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }

    public function update(string $uuid, array $data): bool
    {
        $invoice = Invoice::find($uuid);

        return $invoice ? $invoice->update($data) : false;
    }

    public function delete(string $uuid): bool
    {
        $invoice = Invoice::find($uuid);

        return $invoice ? $invoice->delete() : false;
    }

    public function findForPatient(string $patientUuid, int $perPage = 15): LengthAwarePaginator
    {
        return Invoice::query()
            ->with(['items'])
            ->where('patient_uuid', $patientUuid)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
}
