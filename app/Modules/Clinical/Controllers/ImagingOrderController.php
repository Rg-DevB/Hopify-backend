<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Clinical\Actions\CreateImagingOrderAction;
use App\Modules\Clinical\Actions\RecordImagingResultAction;
use App\Modules\Clinical\Actions\ReportImagingResultAction;
use App\Modules\Clinical\DTOs\CreateImagingOrderDTO;
use App\Modules\Clinical\Models\ImagingOrder;
use App\Modules\Clinical\Models\ImagingResult;
use App\Modules\Clinical\Repositories\ImagingOrderRepositoryInterface;
use App\Modules\Clinical\Requests\ReportImagingResultRequest;
use App\Modules\Clinical\Requests\StoreImagingOrderRequest;
use App\Modules\Clinical\Requests\StoreImagingResultRequest;
use App\Modules\Clinical\Resources\ImagingOrderResource;
use App\Modules\Clinical\Resources\ImagingResultResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ImagingOrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ImagingOrderRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', ImagingOrder::class);

        return ImagingOrderResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreImagingOrderRequest $request, CreateImagingOrderAction $action)
    {
        $this->authorize('create', ImagingOrder::class);
        $dto = CreateImagingOrderDTO::fromRequest($request);
        $order = $action->execute($dto);

        return new ImagingOrderResource($order);
    }

    public function show(string $uuid)
    {
        $order = $this->repository->findByUuid($uuid);

        if (! $order) {
            return response()->json(['message' => 'Imaging order not found'], 404);
        }

        $this->authorize('view', $order);

        return new ImagingOrderResource($order);
    }

    public function recordResult(StoreImagingResultRequest $request, string $uuid, RecordImagingResultAction $action)
    {
        $order = $this->repository->findByUuid($uuid, false);

        if (! $order) {
            return response()->json(['message' => 'Imaging order not found'], 404);
        }

        $this->authorize('recordResult', $order);

        $result = $action->execute(
            $uuid,
            $request->validated('employee_uuid'),
            $request->validated('file_path'),
            $request->validated('thumbnail_path'),
        );

        return new ImagingResultResource($result);
    }

    public function reportResult(ReportImagingResultRequest $request, string $resultUuid, ReportImagingResultAction $action)
    {
        $result = ImagingResult::find($resultUuid);

        if (! $result) {
            return response()->json(['message' => 'Imaging result not found'], 404);
        }

        $this->authorize('reportResult', $result);

        $result = $action->execute(
            $resultUuid,
            $request->validated('radiologist_uuid'),
            $request->validated('report'),
            $request->validated('impression'),
            (bool) $request->validated('is_critical', false),
        );

        return new ImagingResultResource($result);
    }

    public function byPatient(string $patientUuid)
    {
        $this->authorize('viewAny', ImagingOrder::class);

        return ImagingOrderResource::collection(
            $this->repository->findForPatient($patientUuid)
        );
    }
}
