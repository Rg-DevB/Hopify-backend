<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Models\Invoice;
use App\Modules\Billing\Repositories\InvoiceRepositoryInterface;
use App\Shared\Enums\InvoiceStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateInvoiceAction
{
    public function __construct(
        protected InvoiceRepositoryInterface $repository
    ) {}

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function execute(array $data, array $items): Invoice
    {
        return DB::transaction(function () use ($data, $items) {
            $subtotal = 0.0;
            $taxAmount = 0.0;

            foreach ($items as $item) {
                $amount = round(
                    (float) ($item['quantity'] ?? 1) * (float) ($item['unit_price'] ?? 0)
                    * (1 - (float) ($item['discount_percent'] ?? 0) / 100),
                    2
                );
                $item['amount'] = $amount;
                $subtotal += $amount;
                $taxAmount += round($amount * (float) ($item['tax_rate'] ?? 0) / 100, 2);
            }

            $discountAmount = (float) ($data['discount_amount'] ?? 0);

            $data['invoice_number'] = $data['invoice_number']
                ?? 'INV-' . date('Ym') . '-' . strtoupper(Str::random(4));
            $data['status'] = $data['status'] ?? InvoiceStatus::Draft->value;
            $data['subtotal'] = round($subtotal, 2);
            $data['tax_amount'] = round($taxAmount, 2);
            $data['discount_amount'] = $discountAmount;
            $data['total_amount'] = round($subtotal + $taxAmount - $discountAmount, 2);

            $invoice = $this->repository->create($data);
            $invoice->items()->createMany($items);

            return $invoice->fresh(['patient', 'items.tariff', 'payments']);
        });
    }
}
