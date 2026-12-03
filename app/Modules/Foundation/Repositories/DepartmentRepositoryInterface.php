<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Repositories;

use App\Modules\Foundation\Models\Department;
use Illuminate\Pagination\LengthAwarePaginator;

interface DepartmentRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findByUuid(string $uuid): ?Department;
    public function create(array $data): Department;
    public function update(string $uuid, array $data): bool;
    public function delete(string $uuid): bool;
}
