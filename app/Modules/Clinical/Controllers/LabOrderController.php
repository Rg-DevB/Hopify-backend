<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Clinical\Actions\CreateLabOrderAction;
use App\Modules\Clinical\Actions\RecordLabResultAction;
use App\Modules\Clinical\Actions\ValidateLabResultAction;
use App\Modules\Clinical\DTOs\CreateLabOrderDTO;
use App\Modules\Clinical\DTOs\RecordLabResultDTO;
use App\Modules\Clinical\Models\LabOrder;
use App\Modules\Clinical\Models\LabResult;
use App\Modules\Clinical\Repositories\LabOrderRepositoryInterface;
use App\Modules\Clinical\Requests\StoreLabOrderRequest;
use App\Modules\Clinical\Requests\StoreLabResultRequest;
use App\Modules\Clinical\Requests\ValidateLabResultRequest;
use App\Modules\Clinical\Resources\LabOrderResource;
use App\Modules\Clinical\Resources\LabResultResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LabOrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected LabOrderRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', LabOrder::class);

        return LabOrderResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreLabOrderRequest $request, CreateLabOrderAction $action)
    {
        $this->authorize('create', LabOrder::class);
        $dto = CreateLabOrderDTO::fromRequest($request);
        $order = $action->execute($dto);

        return new LabOrderResource($order);
    }

    public function show(string $uuid)
    {
        $order = $this->repository->findByUuid($uuid);

        if (! $order) {
            return response()->json(['message' => 'Lab order not found'], 404);
        }

        $this->authorize('view', $order);

        return new LabOrderResource($order);
    }

    public function recordResult(StoreLabResultRequest $request, string $uuid, RecordLabResultAction $action)
    {
        $order = $this->repository->findByUuid($uuid, false);

        if (! $order) {
            return response()->json(['message' => 'Lab order not found'], 404);
        }

        $this->authorize('recordResult', $order);

        $employeeUuid = $request->input('employee_uuid')
            ?? $request->user()?->employee_uuid;

        if (! $employeeUuid) {
            throw ValidationException::withMessages([
                'employee_uuid' => 'The employee recording the result is required.',
            ]);
        }

        $dto = RecordLabResultDTO::fromRequest($request);
        $result = $action->execute($dto, $employeeUuid);

        return new LabResultResource($result);
    }

    public function validateResult(ValidateLabResultRequest $request, string $resultUuid, ValidateLabResultAction $action)
    {
        $result = LabResult::find($resultUuid);

        if (! $result) {
            return response()->json(['message' => 'Lab result not found'], 404);
        }

        $this->authorize('validateResult', $result);
        $result = $action->execute($resultUuid, $request->validated('employee_uuid'));

        return new LabResultResource($result);
    }

    public function byPatient(string $patientUuid)
    {
        $this->authorize('viewAny', LabOrder::class);

        return LabOrderResource::collection(
            $this->repository->findForPatient($patientUuid)
        );
    }
}
