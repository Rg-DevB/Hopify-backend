<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Actions;

use App\Modules\Pharmacy\Models\MedicationInventory;
use App\Modules\Pharmacy\Models\MedicationTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordMedicationTransactionAction
{
    public function execute(array $data): MedicationTransaction
    {
        return DB::transaction(function () use ($data) {
            $transaction = MedicationTransaction::create($data);

            $inventory = MedicationInventory::query()
                ->where('medication_uuid', $data['medication_uuid'])
                ->when(
                    ! empty($data['batch_number']),
                    fn ($q) => $q->where('batch_number', $data['batch_number'])
                )
                ->orderBy('expires_at')
                ->first();

            $quantity = (float) $data['quantity'];

            if (! $inventory) {
                if (in_array($data['type'], ['in', 'return'], true)) {
                    MedicationInventory::create([
                        'medication_uuid' => $data['medication_uuid'],
                        'batch_number' => $data['batch_number'] ?? null,
                        'quantity' => $quantity,
                        'unit_cost' => $data['unit_cost'] ?? null,
                        'received_at' => now()->toDateString(),
                    ]);
                }

                return $transaction;
            }

            $newQuantity = match ($data['type']) {
                'in', 'return' => (float) $inventory->quantity + $quantity,
                'out', 'expired' => (float) $inventory->quantity - $quantity,
                'adjustment' => $quantity,
                default => (float) $inventory->quantity,
            };

            if ($newQuantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock for this medication.',
                ]);
            }

            $inventory->update(['quantity' => $newQuantity]);

            return $transaction;
        });
    }
}
