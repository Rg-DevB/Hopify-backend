<?php

declare(strict_types=1);

namespace App\Modules\Hr\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Hr\Models\Employee;
use App\Modules\Hr\Repositories\EmployeeRepositoryInterface;
use App\Modules\Hr\Requests\StoreEmployeeRequest;
use App\Modules\Hr\Resources\EmployeeResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected EmployeeRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        return EmployeeResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreEmployeeRequest $request)
    {
        $this->authorize('create', Employee::class);
        $employee = $this->repository->create($request->validated());

        return new EmployeeResource($employee);
    }

    public function show(string $uuid)
    {
        $employee = $this->repository->findByUuid($uuid);

        if (! $employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        $this->authorize('view', $employee);

        return new EmployeeResource($employee);
    }

    public function update(StoreEmployeeRequest $request, string $uuid)
    {
        $employee = $this->repository->findByUuid($uuid);

        if (! $employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        $this->authorize('update', $employee);
        $this->repository->update($uuid, $request->validated());

        return new EmployeeResource($employee->fresh());
    }

    public function destroy(string $uuid)
    {
        $employee = $this->repository->findByUuid($uuid);

        if (! $employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        $this->authorize('delete', $employee);
        $this->repository->delete($uuid);

        return response()->json(['message' => 'Employee deleted'], 200);
    }

    public function byDepartment(string $departmentUuid)
    {
        $this->authorize('viewAny', Employee::class);

        return EmployeeResource::collection(
            $this->repository->findByDepartment($departmentUuid)
        );
    }

    public function doctors()
    {
        $this->authorize('viewAny', Employee::class);

        return EmployeeResource::collection(
            $this->repository->findDoctors()
        );
    }
}
