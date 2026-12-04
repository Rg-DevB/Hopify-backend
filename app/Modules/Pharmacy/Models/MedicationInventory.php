<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Models;

use App\Modules\Clinical\Models\Medication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationInventory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'medication_inventory';

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'medication_uuid',
        'batch_number',
        'quantity',
        'unit_cost',
        'reorder_level',
        'expires_at',
        'received_at',
        'supplier',
        'storage_location',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'expires_at' => 'date',
        'received_at' => 'date',
    ];

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_uuid', 'uuid');
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('quantity', '<=', 'reorder_level');
    }

    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        return $query->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays($days)->toDateString());
    }

    public function isLowStock(): bool
    {
        return (float) $this->quantity <= (float) $this->reorder_level;
    }
}
