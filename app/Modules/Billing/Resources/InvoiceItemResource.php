<?php

declare(strict_types=1);

namespace App\Modules\Billing\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->uuid,
            'invoice_uuid' => $this->invoice_uuid,
            'tariff_uuid' => $this->tariff_uuid,
            'description' => $this->description,
            'reference_type' => $this->reference_type,
            'reference_uuid' => $this->reference_uuid,
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,
            'discount_percent' => $this->discount_percent,
            'tax_rate' => $this->tax_rate,
            'amount' => $this->amount,
            'tariff' => $this->whenLoaded('tariff'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
