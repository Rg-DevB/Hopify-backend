<?php

declare(strict_types=1);

namespace App\Modules\Scheduling\Actions;

use App\Modules\Scheduling\DTOs\CreateAppointmentDTO;
use App\Modules\Scheduling\Models\Appointment;
use App\Modules\Scheduling\Repositories\AppointmentRepositoryInterface;
use App\Modules\Scheduling\Repositories\DoctorScheduleRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class UpdateAppointmentAction
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected DoctorScheduleRepositoryInterface $scheduleRepository,
    ) {}

    public function execute(string $uuid, CreateAppointmentDTO $dto): Appointment
    {
        $appointment = $this->appointmentRepository->findByUuid($uuid);
        if (! $appointment) {
            throw ValidationException::withMessages([
                'appointment' => ['Rendez-vous introuvable.'],
            ]);
        }

        if ($appointment->isCancelled()) {
            throw ValidationException::withMessages([
                'appointment' => ['Impossible de modifier un rendez-vous annulé.'],
            ]);
        }

        $startTime = Carbon::parse($dto->start_time);
        $endTime = Carbon::parse($dto->end_time);

        if ($endTime->lessThanOrEqualTo($startTime)) {
            throw ValidationException::withMessages([
                'end_time' => ["L'heure de fin doit être après l'heure de début."],
            ]);
        }

        $overlapping = $this->appointmentRepository->getOverlapping(
            $dto->doctor_uuid,
            $startTime->toDateTimeString(),
            $endTime->toDateTimeString(),
            $uuid
        );

        if ($overlapping) {
            throw ValidationException::withMessages([
                'start_time' => ['Ce créneau chevauche un rendez-vous existant.'],
            ]);
        }

        $dayOfWeek = (int) $startTime->format('w');
        $schedules = $this->scheduleRepository->getByDoctorAndDay($dto->doctor_uuid, $dayOfWeek);

        if ($schedules->isEmpty()) {
            throw ValidationException::withMessages([
                'start_time' => ["Le médecin n'est pas disponible ce jour-là."],
            ]);
        }

        $startTime = Carbon::createFromFormat('H:i:s', $startTime->format('H:i:s'));
        $endTime = Carbon::createFromFormat('H:i:s', $endTime->format('H:i:s'));

        $isWithinSchedule = $schedules->some(function ($schedule) use ($startTime, $endTime) {
            $scheduleStart = Carbon::createFromFormat('H:i:s', $schedule->start_time->format('H:i:s'));
            $scheduleEnd = Carbon::createFromFormat('H:i:s', $schedule->end_time->format('H:i:s'));
            return $startTime->greaterThanOrEqualTo($scheduleStart)
                && $endTime->lessThanOrEqualTo($scheduleEnd);
        });

        if (! $isWithinSchedule) {
            throw ValidationException::withMessages([
                'start_time' => ["Le rendez-vous n'est pas dans les horaires du médecin."],
            ]);
        }

        $this->appointmentRepository->update($uuid, $dto->toArray());
        return $appointment->fresh();
    }
}
