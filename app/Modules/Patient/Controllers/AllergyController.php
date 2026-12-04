<?php

declare(strict_types=1);

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Patient\Models\Allergy;
use App\Modules\Patient\Models\Patient;
use App\Modules\Patient\Requests\StoreAllergyRequest;
use App\Modules\Patient\Resources\AllergyResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AllergyController extends Controller
{
    use AuthorizesRequests;

    public function index(string $patientUuid)
    {
        $this->authorize('viewAny', Allergy::class);

        $patient = Patient::find($patientUuid);

        if (! $patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        return AllergyResource::collection(
            $patient->allergies()->orderByDesc('created_at')->paginate(15)
        );
    }

    public function store(StoreAllergyRequest $request, string $patientUuid)
    {
        $this->authorize('create', Allergy::class);

        $patient = Patient::find($patientUuid);

        if (! $patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $allergy = $patient->allergies()->create($request->validated());

        return new AllergyResource($allergy);
    }

    public function show(string $uuid)
    {
        $allergy = Allergy::find($uuid);

        if (! $allergy) {
            return response()->json(['message' => 'Allergy not found'], 404);
        }

        $this->authorize('view', $allergy);

        return new AllergyResource($allergy);
    }

    public function update(StoreAllergyRequest $request, string $uuid)
    {
        $allergy = Allergy::find($uuid);

        if (! $allergy) {
            return response()->json(['message' => 'Allergy not found'], 404);
        }

        $this->authorize('update', $allergy);
        $allergy->update($request->validated());

        return new AllergyResource($allergy->fresh());
    }

    public function destroy(string $uuid)
    {
        $allergy = Allergy::find($uuid);

        if (! $allergy) {
            return response()->json(['message' => 'Allergy not found'], 404);
        }

        $this->authorize('delete', $allergy);
        $allergy->delete();

        return response()->json(['message' => 'Allergy deleted'], 200);
    }
}
