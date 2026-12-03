<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Models\Invoice;
use App\Modules\Billing\Models\Payment;
use App\Shared\Enums\InvoiceStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordPaymentAction
{
    public function execute(Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {
            if ($invoice->status === InvoiceStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'invoice_uuid' => 'A cancelled invoice cannot receive payments.',
                ]);
            }

            $data['invoice_uuid'] = $invoice->uuid;
            $data['paid_at'] = $data['paid_at'] ?? now();

            $payment = Payment::create($data);

            $paidAmount = round((float) $invoice->paid_amount + (float) $data['amount'], 2);

            $status = match (true) {
                $paidAmount >= (float) $invoice->total_amount => InvoiceStatus::Paid,
                $paidAmount > 0 => InvoiceStatus::PartiallyPaid,
                default => $invoice->status,
            };

            $invoice->update([
                'paid_amount' => $paidAmount,
                'status' => $status->value,
            ]);

            return $payment;
        });
    }
}
