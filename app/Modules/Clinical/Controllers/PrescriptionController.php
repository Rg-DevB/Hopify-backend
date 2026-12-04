<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Clinical\Actions\CancelPrescriptionAction;
use App\Modules\Clinical\Actions\CreatePrescriptionAction;
use App\Modules\Clinical\Actions\DispensePrescriptionAction;
use App\Modules\Clinical\DTOs\CreatePrescriptionDTO;
use App\Modules\Clinical\Models\Prescription;
use App\Modules\Clinical\Repositories\PrescriptionRepositoryInterface;
use App\Modules\Clinical\Requests\DispensePrescriptionRequest;
use App\Modules\Clinical\Requests\StorePrescriptionRequest;
use App\Modules\Clinical\Resources\PrescriptionResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected PrescriptionRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Prescription::class);

        return PrescriptionResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StorePrescriptionRequest $request, CreatePrescriptionAction $action)
    {
        $this->authorize('create', Prescription::class);
        $dto = CreatePrescriptionDTO::fromRequest($request);
        $prescription = $action->execute($dto);

        return new PrescriptionResource($prescription);
    }

    public function show(string $uuid)
    {
        $prescription = $this->repository->findByUuid($uuid);

        if (! $prescription) {
            return response()->json(['message' => 'Prescription not found'], 404);
        }

        $this->authorize('view', $prescription);

        return new PrescriptionResource($prescription);
    }

    public function cancel(string $uuid, CancelPrescriptionAction $action)
    {
        $prescription = $this->repository->findByUuid($uuid, false);

        if (! $prescription) {
            return response()->json(['message' => 'Prescription not found'], 404);
        }

        $this->authorize('cancel', $prescription);
        $prescription = $action->execute($uuid);

        return new PrescriptionResource($prescription);
    }

    public function dispense(DispensePrescriptionRequest $request, string $uuid, DispensePrescriptionAction $action)
    {
        $prescription = $this->repository->findByUuid($uuid, false);

        if (! $prescription) {
            return response()->json(['message' => 'Prescription not found'], 404);
        }

        $this->authorize('dispense', $prescription);
        $prescription = $action->execute($uuid, $request->validated('employee_uuid'));

        return new PrescriptionResource($prescription);
    }

    public function byPatient(string $patientUuid)
    {
        $this->authorize('viewAny', Prescription::class);

        return PrescriptionResource::collection(
            $this->repository->findForPatient($patientUuid)
        );
    }

    public function byDoctor(string $doctorUuid)
    {
        $this->authorize('viewAny', Prescription::class);

        return PrescriptionResource::collection(
            $this->repository->findForDoctor($doctorUuid)
        );
    }

    public function activeForPatient(string $patientUuid)
    {
        $this->authorize('viewAny', Prescription::class);

        return PrescriptionResource::collection(
            $this->repository->getActiveForPatient($patientUuid)
        );
    }
}
