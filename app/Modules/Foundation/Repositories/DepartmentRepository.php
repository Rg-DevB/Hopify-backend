<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Repositories;

use App\Modules\Foundation\Models\Department;
use Illuminate\Pagination\LengthAwarePaginator;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Department::query()
            ->when(isset($filters['search']), fn ($q) => $q->where('name', 'like', "%{$filters['search']}%"))
            ->when(isset($filters['is_active']), fn ($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function findByUuid(string $uuid): ?Department
    {
        return Department::with('employees')->find($uuid);
    }

    public function create(array $data): Department
    {
        return Department::create($data);
    }

    public function update(string $uuid, array $data): bool
    {
        $department = Department::find($uuid);

        return $department ? $department->update($data) : false;
    }

    public function delete(string $uuid): bool
    {
        $department = Department::find($uuid);

        return $department ? $department->delete() : false;
    }
}
