<?php

declare(strict_types=1);

namespace App\Modules\Billing\Repositories;

use App\Modules\Billing\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findByUuid(string $uuid): ?Invoice;
    public function create(array $data): Invoice;
    public function update(string $uuid, array $data): bool;
    public function delete(string $uuid): bool;
    public function findForPatient(string $patientUuid, int $perPage = 15): LengthAwarePaginator;
}
