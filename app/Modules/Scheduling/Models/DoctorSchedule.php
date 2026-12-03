<?php

namespace App\Modules\Scheduling\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Hr\Models\Employee;
use Carbon\Carbon;

class DoctorSchedule extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'doctor_uuid',
        'day_of_week',
        'start_time',
        'end_time',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function doctor()
    {
        // doctor_uuid references employees.uuid (see scheduling
        // module migration): doctors are Employees, not Users.
        return $this->belongsTo(Employee::class, 'doctor_uuid', 'uuid');
    }

    public function durationMinutes(): ?int
    {
        if (! $this->start_time || ! $this->end_time) {
            return null;
        }

        return (int) Carbon::parse($this->start_time)
            ->diffInMinutes(Carbon::parse($this->end_time));
    }

    public function scopeByDoctor($query, string $doctorUuid)
    {
        return $query->where('doctor_uuid', $doctorUuid);
    }

    public function scopeByDay($query, int $dayOfWeek)
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
