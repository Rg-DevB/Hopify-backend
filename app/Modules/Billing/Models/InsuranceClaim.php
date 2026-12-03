<?php

declare(strict_types=1);

namespace App\Modules\Billing\Models;

use App\Modules\Patient\Models\InsuranceCompany;
use App\Modules\Patient\Models\PatientInsurance;
use App\Shared\Enums\ClaimStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceClaim extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'invoice_uuid',
        'insurance_company_uuid',
        'patient_insurance_uuid',
        'claim_number',
        'claimed_amount',
        'approved_amount',
        'rejected_amount',
        'status',
        'rejection_reason',
        'submitted_at',
        'responded_at',
        'notes',
    ];

    protected $casts = [
        'status' => ClaimStatus::class,
        'claimed_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'rejected_amount' => 'decimal:2',
        'submitted_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_uuid', 'uuid');
    }

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class, 'insurance_company_uuid', 'uuid');
    }

    public function patientInsurance(): BelongsTo
    {
        return $this->belongsTo(PatientInsurance::class, 'patient_insurance_uuid', 'uuid');
    }
}
