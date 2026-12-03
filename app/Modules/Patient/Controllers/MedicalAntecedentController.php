<?php

declare(strict_types=1);

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Patient\Models\MedicalAntecedent;
use App\Modules\Patient\Models\Patient;
use App\Modules\Patient\Requests\StoreMedicalAntecedentRequest;
use App\Modules\Patient\Resources\MedicalAntecedentResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MedicalAntecedentController extends Controller
{
    use AuthorizesRequests;

    public function index(string $patientUuid)
    {
        $this->authorize('viewAny', MedicalAntecedent::class);

        $patient = Patient::find($patientUuid);

        if (! $patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        return MedicalAntecedentResource::collection(
            $patient->antecedents()->orderByDesc('created_at')->paginate(15)
        );
    }

    public function store(StoreMedicalAntecedentRequest $request, string $patientUuid)
    {
        $this->authorize('create', MedicalAntecedent::class);

        $patient = Patient::find($patientUuid);

        if (! $patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $antecedent = $patient->antecedents()->create($request->validated());

        return new MedicalAntecedentResource($antecedent);
    }

    public function show(string $uuid)
    {
        $antecedent = MedicalAntecedent::find($uuid);

        if (! $antecedent) {
            return response()->json(['message' => 'Medical antecedent not found'], 404);
        }

        $this->authorize('view', $antecedent);

        return new MedicalAntecedentResource($antecedent);
    }

    public function update(StoreMedicalAntecedentRequest $request, string $uuid)
    {
        $antecedent = MedicalAntecedent::find($uuid);

        if (! $antecedent) {
            return response()->json(['message' => 'Medical antecedent not found'], 404);
        }

        $this->authorize('update', $antecedent);
        $antecedent->update($request->validated());

        return new MedicalAntecedentResource($antecedent->fresh());
    }

    public function destroy(string $uuid)
    {
        $antecedent = MedicalAntecedent::find($uuid);

        if (! $antecedent) {
            return response()->json(['message' => 'Medical antecedent not found'], 404);
        }

        $this->authorize('delete', $antecedent);
        $antecedent->delete();

        return response()->json(['message' => 'Medical antecedent deleted'], 200);
    }
}
