<?php

declare(strict_types=1);

namespace App\Modules\Hr\Repositories;

use App\Modules\Hr\Models\Employee;
use Illuminate\Pagination\LengthAwarePaginator;

interface EmployeeRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findByUuid(string $uuid): ?Employee;
    public function create(array $data): Employee;
    public function update(string $uuid, array $data): bool;
    public function delete(string $uuid): bool;
    public function findByDepartment(string $departmentUuid, int $perPage = 15): LengthAwarePaginator;
    public function findDoctors(int $perPage = 15): LengthAwarePaginator;
}
