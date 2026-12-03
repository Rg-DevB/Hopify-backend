<?php

declare(strict_types=1);

namespace App\Modules\Billing\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InsuranceClaimResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'invoice_uuid' => $this->invoice_uuid,
            'insurance_company_uuid' => $this->insurance_company_uuid,
            'patient_insurance_uuid' => $this->patient_insurance_uuid,
            'claim_number' => $this->claim_number,
            'claimed_amount' => $this->claimed_amount,
            'approved_amount' => $this->approved_amount,
            'rejected_amount' => $this->rejected_amount,
            'status' => $this->status,
            'rejection_reason' => $this->rejection_reason,
            'submitted_at' => $this->submitted_at,
            'responded_at' => $this->responded_at,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
