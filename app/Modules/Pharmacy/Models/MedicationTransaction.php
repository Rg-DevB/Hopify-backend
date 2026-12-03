<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Models;

use App\Modules\Clinical\Models\Medication;
use App\Modules\Foundation\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationTransaction extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'medication_transactions';

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'medication_uuid',
        'type',
        'quantity',
        'unit_cost',
        'reference_type',
        'reference_uuid',
        'batch_number',
        'notes',
        'created_by_uuid',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
    ];

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_uuid', 'uuid');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_uuid', 'uuid');
    }
}
