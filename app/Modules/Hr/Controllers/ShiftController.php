<?php

declare(strict_types=1);

namespace App\Modules\Hr\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Hr\Models\Shift;
use App\Modules\Hr\Requests\StoreShiftRequest;
use App\Modules\Hr\Resources\ShiftResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Shift::class);

        return ShiftResource::collection(
            Shift::query()->orderBy('start_time')->paginate(15)
        );
    }

    public function store(StoreShiftRequest $request)
    {
        $this->authorize('create', Shift::class);
        $shift = Shift::create($request->validated());

        return new ShiftResource($shift);
    }

    public function show(string $uuid)
    {
        $shift = Shift::find($uuid);

        if (! $shift) {
            return response()->json(['message' => 'Shift not found'], 404);
        }

        $this->authorize('view', $shift);

        return new ShiftResource($shift);
    }

    public function update(StoreShiftRequest $request, string $uuid)
    {
        $shift = Shift::find($uuid);

        if (! $shift) {
            return response()->json(['message' => 'Shift not found'], 404);
        }

        $this->authorize('update', $shift);
        $shift->update($request->validated());

        return new ShiftResource($shift->fresh());
    }

    public function destroy(string $uuid)
    {
        $shift = Shift::find($uuid);

        if (! $shift) {
            return response()->json(['message' => 'Shift not found'], 404);
        }

        $this->authorize('delete', $shift);
        $shift->delete();

        return response()->json(['message' => 'Shift deleted'], 200);
    }
}
