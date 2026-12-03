<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Clinical\Actions\CreateConsultationAction;
use App\Modules\Clinical\Actions\FinalizeConsultationAction;
use App\Modules\Clinical\DTOs\CreateConsultationDTO;
use App\Modules\Clinical\DTOs\FinalizeConsultationDTO;
use App\Modules\Clinical\Models\Consultation;
use App\Modules\Clinical\Repositories\ConsultationRepositoryInterface;
use App\Modules\Clinical\Requests\FinalizeConsultationRequest;
use App\Modules\Clinical\Requests\StoreConsultationRequest;
use App\Modules\Clinical\Requests\UpdateConsultationRequest;
use App\Modules\Clinical\Resources\ConsultationResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ConsultationRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Consultation::class);

        return ConsultationResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreConsultationRequest $request, CreateConsultationAction $action)
    {
        $this->authorize('create', Consultation::class);
        $dto = CreateConsultationDTO::fromRequest($request);
        $consultation = $action->execute($dto);

        return new ConsultationResource($consultation);
    }

    public function show(string $uuid)
    {
        $consultation = $this->repository->findByUuid($uuid);

        if (! $consultation) {
            return response()->json(['message' => 'Consultation not found'], 404);
        }

        $this->authorize('view', $consultation);

        return new ConsultationResource($consultation);
    }

    public function update(UpdateConsultationRequest $request, string $uuid)
    {
        $consultation = $this->repository->findByUuid($uuid, false);

        if (! $consultation) {
            return response()->json(['message' => 'Consultation not found'], 404);
        }

        $this->authorize('update', $consultation);

        $consultation = $this->repository->update($consultation, $request->validated());

        return new ConsultationResource($consultation);
    }

    public function finalize(FinalizeConsultationRequest $request, string $uuid, FinalizeConsultationAction $action)
    {
        $consultation = $this->repository->findByUuid($uuid, false);

        if (! $consultation) {
            return response()->json(['message' => 'Consultation not found'], 404);
        }

        $this->authorize('finalize', $consultation);

        $dto = new FinalizeConsultationDTO(
            consultationUuid: $uuid,
            finalizedByUuid: $request->validated('finalized_by_uuid'),
        );

        $consultation = $action->execute($dto);

        return new ConsultationResource($consultation);
    }

    public function byPatient(string $patientUuid)
    {
        $this->authorize('viewAny', Consultation::class);

        return ConsultationResource::collection(
            $this->repository->findForPatient($patientUuid)
        );
    }

    public function byDoctor(string $doctorUuid)
    {
        $this->authorize('viewAny', Consultation::class);

        return ConsultationResource::collection(
            $this->repository->findForDoctor($doctorUuid)
        );
    }
}
