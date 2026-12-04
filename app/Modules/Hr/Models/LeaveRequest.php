<?php

declare(strict_types=1);

namespace App\Modules\Hr\Models;

use App\Shared\Enums\LeaveStatus;
use App\Shared\Enums\LeaveType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'employee_uuid',
        'approved_by_uuid',
        'type',
        'start_date',
        'end_date',
        'days_count',
        'reason',
        'status',
        'rejection_reason',
        'approved_at',
    ];

    protected $casts = [
        'type' => LeaveType::class,
        'status' => LeaveStatus::class,
        'start_date' => 'date',
        'end_date' => 'date',
        'days_count' => 'integer',
        'approved_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_uuid', 'uuid');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'approved_by_uuid', 'uuid');
    }

    public function isPending(): bool
    {
        return $this->status === LeaveStatus::Pending;
    }
}
