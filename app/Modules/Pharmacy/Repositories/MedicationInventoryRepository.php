<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Repositories;

use App\Modules\Pharmacy\Models\MedicationInventory;
use Illuminate\Pagination\LengthAwarePaginator;

class MedicationInventoryRepository implements MedicationInventoryRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return MedicationInventory::query()
            ->with('medication')
            ->when(isset($filters['medication_uuid']), fn ($q) => $q->where('medication_uuid', $filters['medication_uuid']))
            ->when(isset($filters['batch_number']), fn ($q) => $q->where('batch_number', $filters['batch_number']))
            ->when(! empty($filters['low_stock']), fn ($q) => $q->lowStock())
            ->orderBy('expires_at')
            ->paginate($perPage);
    }

    public function findByUuid(string $uuid): ?MedicationInventory
    {
        return MedicationInventory::with('medication')->find($uuid);
    }

    public function create(array $data): MedicationInventory
    {
        return MedicationInventory::create($data);
    }

    public function update(string $uuid, array $data): bool
    {
        $inventory = MedicationInventory::find($uuid);

        return $inventory ? $inventory->update($data) : false;
    }

    public function delete(string $uuid): bool
    {
        $inventory = MedicationInventory::find($uuid);

        return $inventory ? $inventory->delete() : false;
    }

    public function findForMedication(string $medicationUuid, int $perPage = 15): LengthAwarePaginator
    {
        return MedicationInventory::query()
            ->with('medication')
            ->where('medication_uuid', $medicationUuid)
            ->orderBy('expires_at')
            ->paginate($perPage);
    }

    public function lowStock(int $perPage = 15): LengthAwarePaginator
    {
        return MedicationInventory::query()
            ->with('medication')
            ->lowStock()
            ->orderBy('quantity')
            ->paginate($perPage);
    }
}
