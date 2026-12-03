<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Models;

use App\Modules\Clinical\Models\Medication;
use App\Shared\Enums\DrugInteractionSeverity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrugInteraction extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'drug_interactions';

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'medication_uuid_1',
        'medication_uuid_2',
        'severity',
        'description',
        'clinical_management',
    ];

    protected $casts = [
        'severity' => DrugInteractionSeverity::class,
    ];

    public function medication1(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_uuid_1', 'uuid');
    }

    public function medication2(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_uuid_2', 'uuid');
    }
}
