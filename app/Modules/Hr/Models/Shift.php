<?php

declare(strict_types=1);

namespace App\Modules\Hr\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'duration_hours',
        'is_night_shift',
    ];

    protected $casts = [
        'is_night_shift' => 'boolean',
        'duration_hours' => 'integer',
    ];

    public function employeeShifts(): HasMany
    {
        return $this->hasMany(EmployeeShift::class, 'shift_uuid', 'uuid');
    }
}
