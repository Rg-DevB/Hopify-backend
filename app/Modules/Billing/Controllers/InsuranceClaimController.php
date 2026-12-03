<?php

declare(strict_types=1);

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Models\InsuranceClaim;
use App\Modules\Billing\Requests\StoreInsuranceClaimRequest;
use App\Modules\Billing\Resources\InsuranceClaimResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class InsuranceClaimController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', InsuranceClaim::class);

        return InsuranceClaimResource::collection(
            InsuranceClaim::query()
                ->when($request->query('invoice_uuid'), fn ($q) => $q->where('invoice_uuid', $request->query('invoice_uuid')))
                ->when($request->query('status'), fn ($q) => $q->where('status', $request->query('status')))
                ->orderByDesc('created_at')
                ->paginate(15)
        );
    }

    public function store(StoreInsuranceClaimRequest $request)
    {
        $this->authorize('create', InsuranceClaim::class);
        $claim = InsuranceClaim::create($request->validated());

        return new InsuranceClaimResource($claim);
    }

    public function show(string $uuid)
    {
        $claim = InsuranceClaim::find($uuid);

        if (! $claim) {
            return response()->json(['message' => 'Insurance claim not found'], 404);
        }

        $this->authorize('view', $claim);

        return new InsuranceClaimResource($claim);
    }

    public function update(StoreInsuranceClaimRequest $request, string $uuid)
    {
        $claim = InsuranceClaim::find($uuid);

        if (! $claim) {
            return response()->json(['message' => 'Insurance claim not found'], 404);
        }

        $this->authorize('update', $claim);
        $claim->update($request->validated());

        return new InsuranceClaimResource($claim->fresh());
    }

    public function destroy(string $uuid)
    {
        $claim = InsuranceClaim::find($uuid);

        if (! $claim) {
            return response()->json(['message' => 'Insurance claim not found'], 404);
        }

        $this->authorize('delete', $claim);
        $claim->delete();

        return response()->json(['message' => 'Insurance claim deleted'], 200);
    }
}
