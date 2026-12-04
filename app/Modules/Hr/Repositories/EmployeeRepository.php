<?php

declare(strict_types=1);

namespace App\Modules\Hr\Repositories;

use App\Modules\Hr\Models\Employee;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Employee::query()
            ->with('department')
            ->when(isset($filters['search']), fn ($q) => $q->where(function ($query) use ($filters) {
                $query->where('fname', 'like', "%{$filters['search']}%")
                    ->orWhere('lname', 'like', "%{$filters['search']}%")
                    ->orWhere('employee_number', 'like', "%{$filters['search']}%");
            }))
            ->when(isset($filters['role_type']), fn ($q) => $q->where('role_type', $filters['role_type']))
            ->when(isset($filters['department_uuid']), fn ($q) => $q->forDepartment($filters['department_uuid']))
            ->when(isset($filters['is_active']), fn ($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('lname')
            ->paginate($perPage);
    }

    public function findByUuid(string $uuid): ?Employee
    {
        return Employee::with(['department', 'user'])->find($uuid);
    }

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function update(string $uuid, array $data): bool
    {
        $employee = Employee::find($uuid);

        return $employee ? $employee->update($data) : false;
    }

    public function delete(string $uuid): bool
    {
        $employee = Employee::find($uuid);

        return $employee ? $employee->delete() : false;
    }

    public function findByDepartment(string $departmentUuid, int $perPage = 15): LengthAwarePaginator
    {
        return Employee::query()
            ->with('department')
            ->forDepartment($departmentUuid)
            ->orderBy('lname')
            ->paginate($perPage);
    }

    public function findDoctors(int $perPage = 15): LengthAwarePaginator
    {
        return Employee::query()
            ->with('department')
            ->doctors()
            ->active()
            ->orderBy('lname')
            ->paginate($perPage);
    }
}
