<?php

namespace App\Modules\Scheduling\Repositories;

use App\Modules\Scheduling\Models\Appointment;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AppointmentRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findByUuid(string $uuid): ?Appointment;
    public function getDoctorAppointments(string $doctorUuid, string $date): Collection;
    public function findByDoctor(string $doctorUuid, ?string $date = null): Collection;
    public function findByPatient(string $patientUuid): Collection;
    public function getOverlapping(string $doctorUuid, string $startTime, string $endTime, ?string $exceptUuid = null): bool;
    public function create(array $data): Appointment;
    public function update(string $uuid, array $data): bool;
    public function updateStatus(string $uuid, string $status): bool;
    public function delete(string $uuid): bool;
}
