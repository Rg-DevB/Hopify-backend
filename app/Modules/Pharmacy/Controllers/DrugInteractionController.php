<?php

declare(strict_types=1);

namespace App\Modules\Pharmacy\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Pharmacy\Models\DrugInteraction;
use App\Modules\Pharmacy\Requests\StoreDrugInteractionRequest;
use App\Modules\Pharmacy\Resources\DrugInteractionResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DrugInteractionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', DrugInteraction::class);

        return DrugInteractionResource::collection(
            DrugInteraction::query()
                ->with(['medication1', 'medication2'])
                ->when($request->query('medication_uuid'), fn ($q) => $q->where('medication_uuid_1', $request->query('medication_uuid'))
                    ->orWhere('medication_uuid_2', $request->query('medication_uuid')))
                ->when($request->query('severity'), fn ($q) => $q->where('severity', $request->query('severity')))
                ->paginate(15)
        );
    }

    public function store(StoreDrugInteractionRequest $request)
    {
        $this->authorize('create', DrugInteraction::class);
        $interaction = DrugInteraction::create($request->validated());

        return new DrugInteractionResource($interaction);
    }

    public function show(string $uuid)
    {
        $interaction = DrugInteraction::with(['medication1', 'medication2'])->find($uuid);

        if (! $interaction) {
            return response()->json(['message' => 'Drug interaction not found'], 404);
        }

        $this->authorize('view', $interaction);

        return new DrugInteractionResource($interaction);
    }

    public function update(StoreDrugInteractionRequest $request, string $uuid)
    {
        $interaction = DrugInteraction::find($uuid);

        if (! $interaction) {
            return response()->json(['message' => 'Drug interaction not found'], 404);
        }

        $this->authorize('update', $interaction);
        $interaction->update($request->validated());

        return new DrugInteractionResource($interaction->fresh());
    }

    public function destroy(string $uuid)
    {
        $interaction = DrugInteraction::find($uuid);

        if (! $interaction) {
            return response()->json(['message' => 'Drug interaction not found'], 404);
        }

        $this->authorize('delete', $interaction);
        $interaction->delete();

        return response()->json(['message' => 'Drug interaction deleted'], 200);
    }
}
