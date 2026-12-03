<?php

declare(strict_types=1);

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Models\Tariff;
use App\Modules\Billing\Requests\StoreTariffRequest;
use App\Modules\Billing\Resources\TariffResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TariffController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Tariff::class);

        return TariffResource::collection(
            Tariff::query()
                ->when($request->query('type'), fn ($q) => $q->where('type', $request->query('type')))
                ->when($request->has('is_active'), fn ($q) => $q->where('is_active', $request->boolean('is_active')))
                ->orderBy('name')
                ->paginate(15)
        );
    }

    public function store(StoreTariffRequest $request)
    {
        $this->authorize('create', Tariff::class);
        $tariff = Tariff::create($request->validated());

        return new TariffResource($tariff);
    }

    public function show(string $uuid)
    {
        $tariff = Tariff::find($uuid);

        if (! $tariff) {
            return response()->json(['message' => 'Tariff not found'], 404);
        }

        $this->authorize('view', $tariff);

        return new TariffResource($tariff);
    }

    public function update(StoreTariffRequest $request, string $uuid)
    {
        $tariff = Tariff::find($uuid);

        if (! $tariff) {
            return response()->json(['message' => 'Tariff not found'], 404);
        }

        $this->authorize('update', $tariff);
        $tariff->update($request->validated());

        return new TariffResource($tariff->fresh());
    }

    public function destroy(string $uuid)
    {
        $tariff = Tariff::find($uuid);

        if (! $tariff) {
            return response()->json(['message' => 'Tariff not found'], 404);
        }

        $this->authorize('delete', $tariff);
        $tariff->delete();

        return response()->json(['message' => 'Tariff deleted'], 200);
    }
}
