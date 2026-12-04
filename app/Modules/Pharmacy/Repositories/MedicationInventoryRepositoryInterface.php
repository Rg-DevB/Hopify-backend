<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Repositories;

use App\Modules\Pharmacy\Models\MedicationInventory;
use Illuminate\Pagination\LengthAwarePaginator;

interface MedicationInventoryRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findByUuid(string $uuid): ?MedicationInventory;
    public function create(array $data): MedicationInventory;
    public function update(string $uuid, array $data): bool;
    public function delete(string $uuid): bool;
    public function findForMedication(string $medicationUuid, int $perPage = 15): LengthAwarePaginator;
    public function lowStock(int $perPage = 15): LengthAwarePaginator;
}
