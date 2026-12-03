<?php

declare(strict_types=1);

namespace App\Modules\Billing\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'patient_uuid' => $this->patient_uuid,
            'invoice_number' => $this->invoice_number,
            'type' => $this->type,
            'status' => $this->status,
            'currency' => $this->currency,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'insurance_amount' => $this->insurance_amount,
            'balance_due' => $this->balanceDue(),
            'due_date' => $this->due_date?->format('Y-m-d'),
            'notes' => $this->notes,
            'created_by_uuid' => $this->created_by_uuid,
            'issued_at' => $this->issued_at,
            'patient' => $this->whenLoaded('patient'),
            'items' => InvoiceItemResource::collection($this->whenLoaded('items')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
