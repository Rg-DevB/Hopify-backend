<?php

namespace App\Modules\Scheduling\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Hr\Models\Employee;
use App\Modules\Patient\Models\Patient;

class Appointment extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'patient_uuid',
        'doctor_uuid',
        'start_time',
        'end_time',
        'status',
        'type',
        'reason',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'metadata' => 'json',
    ];

    // Mirror the database default so a freshly created model
    // already carries its status without a refresh.
    protected $attributes = [
        'status' => 'pending',
    ];

    // --- Relations ---

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_uuid', 'uuid');
    }

    public function doctor()
    {
        // doctor_uuid references employees.uuid (see scheduling
        // module migration): doctors are Employees, not Users.
        return $this->belongsTo(Employee::class, 'doctor_uuid', 'uuid');
    }

    // --- Scopes ---

    public function scopeForDoctor($query, string $doctorUuid)
    {
        return $query->where('doctor_uuid', $doctorUuid);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
