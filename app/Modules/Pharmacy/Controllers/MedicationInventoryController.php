<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Pharmacy\Models\MedicationInventory;
use App\Modules\Pharmacy\Repositories\MedicationInventoryRepositoryInterface;
use App\Modules\Pharmacy\Requests\StoreMedicationInventoryRequest;
use App\Modules\Pharmacy\Resources\MedicationInventoryResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class MedicationInventoryController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected MedicationInventoryRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', MedicationInventory::class);

        return MedicationInventoryResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreMedicationInventoryRequest $request)
    {
        $this->authorize('create', MedicationInventory::class);
        $inventory = $this->repository->create($request->validated());

        return new MedicationInventoryResource($inventory);
    }

    public function show(string $uuid)
    {
        $inventory = $this->repository->findByUuid($uuid);

        if (! $inventory) {
            return response()->json(['message' => 'Inventory entry not found'], 404);
        }

        $this->authorize('view', $inventory);

        return new MedicationInventoryResource($inventory);
    }

    public function update(StoreMedicationInventoryRequest $request, string $uuid)
    {
        $inventory = $this->repository->findByUuid($uuid);

        if (! $inventory) {
            return response()->json(['message' => 'Inventory entry not found'], 404);
        }

        $this->authorize('update', $inventory);
        $this->repository->update($uuid, $request->validated());

        return new MedicationInventoryResource($inventory->fresh());
    }

    public function destroy(string $uuid)
    {
        $inventory = $this->repository->findByUuid($uuid);

        if (! $inventory) {
            return response()->json(['message' => 'Inventory entry not found'], 404);
        }

        $this->authorize('delete', $inventory);
        $this->repository->delete($uuid);

        return response()->json(['message' => 'Inventory entry deleted'], 200);
    }

    public function byMedication(string $medicationUuid)
    {
        $this->authorize('viewAny', MedicationInventory::class);

        return MedicationInventoryResource::collection(
            $this->repository->findForMedication($medicationUuid)
        );
    }

    public function lowStock()
    {
        $this->authorize('viewAny', MedicationInventory::class);

        return MedicationInventoryResource::collection(
            $this->repository->lowStock()
        );
    }
}
