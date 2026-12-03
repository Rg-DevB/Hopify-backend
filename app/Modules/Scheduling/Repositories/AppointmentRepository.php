<?php

namespace App\Modules\Scheduling\Repositories;

use App\Modules\Scheduling\Models\Appointment;
use App\Shared\Enums\AppointmentStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Appointment::query()
            ->with(['patient', 'doctor'])
            ->when(isset($filters['doctor_uuid']), fn ($q) => $q->where('doctor_uuid', $filters['doctor_uuid']))
            ->when(isset($filters['patient_uuid']), fn ($q) => $q->where('patient_uuid', $filters['patient_uuid']))
            ->when(isset($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(isset($filters['date']), fn ($q) => $q->whereDate('start_time', $filters['date']))
            ->orderBy('start_time')
            ->paginate($perPage);
    }

    public function findByUuid(string $uuid): ?Appointment
    {
        return Appointment::with(['patient', 'doctor'])->find($uuid);
    }

    public function getDoctorAppointments(string $doctorUuid, string $date): Collection
    {
        return Appointment::where('doctor_uuid', $doctorUuid)
            ->whereDate('start_time', $date)
            ->orderBy('start_time')
            ->get();
    }

    public function findByDoctor(string $doctorUuid, ?string $date = null): Collection
    {
        return Appointment::query()
            ->with(['patient', 'doctor'])
            ->where('doctor_uuid', $doctorUuid)
            ->when($date, fn ($q) => $q->whereDate('start_time', $date))
            ->orderBy('start_time')
            ->get();
    }

    public function findByPatient(string $patientUuid): Collection
    {
        return Appointment::query()
            ->with(['patient', 'doctor'])
            ->where('patient_uuid', $patientUuid)
            ->orderByDesc('start_time')
            ->get();
    }

    public function getOverlapping(string $doctorUuid, string $startTime, string $endTime, ?string $exceptUuid = null): bool
    {
        return Appointment::query()
            ->where('doctor_uuid', $doctorUuid)
            ->where('status', '!=', AppointmentStatus::Cancelled->value)
            ->when($exceptUuid, fn ($q) => $q->where('uuid', '!=', $exceptUuid))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    public function create(array $data): Appointment
    {
        return Appointment::create($data);
    }

    public function update(string $uuid, array $data): bool
    {
        $appointment = Appointment::find($uuid);

        return $appointment ? $appointment->update($data) : false;
    }

    public function updateStatus(string $uuid, string $status): bool
    {
        return Appointment::where('uuid', $uuid)->update(['status' => $status]);
    }

    public function delete(string $uuid): bool
    {
        $appointment = Appointment::find($uuid);

        return $appointment ? $appointment->delete() : false;
    }
}
