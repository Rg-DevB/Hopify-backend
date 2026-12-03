<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Foundation\Models\Department;
use App\Modules\Foundation\Repositories\DepartmentRepositoryInterface;
use App\Modules\Foundation\Requests\StoreDepartmentRequest;
use App\Modules\Foundation\Resources\DepartmentResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected DepartmentRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Department::class);

        return DepartmentResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreDepartmentRequest $request)
    {
        $this->authorize('create', Department::class);
        $department = $this->repository->create($request->validated());

        return new DepartmentResource($department);
    }

    public function show(string $uuid)
    {
        $department = $this->repository->findByUuid($uuid);

        if (! $department) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        $this->authorize('view', $department);

        return new DepartmentResource($department);
    }

    public function update(StoreDepartmentRequest $request, string $uuid)
    {
        $department = $this->repository->findByUuid($uuid);

        if (! $department) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        $this->authorize('update', $department);
        $this->repository->update($uuid, $request->validated());

        return new DepartmentResource($department->fresh());
    }

    public function destroy(string $uuid)
    {
        $department = $this->repository->findByUuid($uuid);

        if (! $department) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        $this->authorize('delete', $department);
        $this->repository->delete($uuid);

        return response()->json(['message' => 'Department deleted'], 200);
    }
}
