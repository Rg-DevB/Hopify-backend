<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Pharmacy\Actions\RecordMedicationTransactionAction;
use App\Modules\Pharmacy\Models\MedicationTransaction;
use App\Modules\Pharmacy\Requests\StoreMedicationTransactionRequest;
use App\Modules\Pharmacy\Resources\MedicationTransactionResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class MedicationTransactionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', MedicationTransaction::class);

        return MedicationTransactionResource::collection(
            MedicationTransaction::query()
                ->with('medication')
                ->when($request->query('medication_uuid'), fn ($q) => $q->where('medication_uuid', $request->query('medication_uuid')))
                ->when($request->query('type'), fn ($q) => $q->where('type', $request->query('type')))
                ->orderByDesc('created_at')
                ->paginate(15)
        );
    }

    public function store(StoreMedicationTransactionRequest $request, RecordMedicationTransactionAction $action)
    {
        $this->authorize('create', MedicationTransaction::class);
        $transaction = $action->execute($request->validated());

        return new MedicationTransactionResource($transaction);
    }

    public function show(string $uuid)
    {
        $transaction = MedicationTransaction::with('medication')->find($uuid);

        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $this->authorize('view', $transaction);

        return new MedicationTransactionResource($transaction);
    }
}
