<?php

declare(strict_types=1);

namespace App\Modules\Scheduling\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Scheduling\Actions\CancelAppointmentAction;
use App\Modules\Scheduling\Actions\CreateAppointmentAction;
use App\Modules\Scheduling\Actions\UpdateAppointmentAction;
use App\Modules\Scheduling\DTOs\CreateAppointmentDTO;
use App\Modules\Scheduling\Models\Appointment;
use App\Modules\Scheduling\Repositories\AppointmentRepositoryInterface;
use App\Modules\Scheduling\Requests\StoreAppointmentRequest;
use App\Modules\Scheduling\Requests\UpdateAppointmentStatusRequest;
use App\Modules\Scheduling\Resources\AppointmentResource;
use App\Shared\Enums\AppointmentStatus;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected AppointmentRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Appointment::class);

        $doctorUuid = $request->query('doctor_uuid');

        if ($doctorUuid) {
            $appointments = $this->repository->getDoctorAppointments(
                $doctorUuid,
                $request->query('date', date('Y-m-d'))
            );

            return AppointmentResource::collection($appointments);
        }

        return AppointmentResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreAppointmentRequest $request, CreateAppointmentAction $action)
    {
        $this->authorize('create', Appointment::class);
        $dto = CreateAppointmentDTO::fromRequest($request);
        $appointment = $action->execute($dto);

        return new AppointmentResource($appointment);
    }

    public function show(string $uuid)
    {
        $appointment = $this->repository->findByUuid($uuid);

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        $this->authorize('view', $appointment);

        return new AppointmentResource($appointment);
    }

    public function update(StoreAppointmentRequest $request, string $uuid, UpdateAppointmentAction $action)
    {
        $appointment = $this->repository->findByUuid($uuid);

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        $this->authorize('update', $appointment);
        $dto = CreateAppointmentDTO::fromRequest($request);
        $appointment = $action->execute($uuid, $dto);

        return new AppointmentResource($appointment);
    }

    public function cancel(Request $request, string $uuid, CancelAppointmentAction $action)
    {
        $request->validate([
            'reason' => 'sometimes|nullable|string',
            'cancellation_notes' => 'sometimes|nullable|string',
        ]);

        $appointment = $this->repository->findByUuid($uuid);

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        $this->authorize('cancel', $appointment);

        $reason = $request->input('reason') ?? $request->input('cancellation_notes') ?? '';
        $appointment = $action->execute($uuid, $reason);

        return new AppointmentResource($appointment);
    }

    public function confirm(string $uuid)
    {
        return $this->changeStatus($uuid, AppointmentStatus::Confirmed, 'confirm');
    }

    public function complete(string $uuid)
    {
        return $this->changeStatus($uuid, AppointmentStatus::Completed, 'complete');
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, string $uuid)
    {
        $appointment = $this->repository->findByUuid($uuid);

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        $this->authorize('update', $appointment);
        $this->repository->updateStatus($uuid, $request->validated('status'));

        return new AppointmentResource($appointment->fresh());
    }

    public function byDoctor(Request $request, string $doctorUuid)
    {
        $this->authorize('viewAny', Appointment::class);

        return AppointmentResource::collection(
            $this->repository->findByDoctor($doctorUuid, $request->query('date'))
        );
    }

    public function byPatient(string $patientUuid)
    {
        $this->authorize('viewAny', Appointment::class);

        return AppointmentResource::collection(
            $this->repository->findByPatient($patientUuid)
        );
    }

    private function changeStatus(string $uuid, AppointmentStatus $status, string $ability)
    {
        $appointment = $this->repository->findByUuid($uuid);

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        $this->authorize($ability, $appointment);
        $this->repository->updateStatus($uuid, $status->value);

        return new AppointmentResource($appointment->fresh());
    }
}
