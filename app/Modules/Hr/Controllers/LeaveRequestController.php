<?php

declare(strict_types=1);

namespace App\Modules\Hr\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Hr\Models\LeaveRequest;
use App\Modules\Hr\Requests\StoreLeaveRequestRequest;
use App\Modules\Hr\Resources\LeaveRequestResource;
use App\Shared\Enums\LeaveStatus;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LeaveRequestController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        return LeaveRequestResource::collection(
            LeaveRequest::query()
                ->with('employee')
                ->when($request->query('employee_uuid'), fn ($q) => $q->where('employee_uuid', $request->query('employee_uuid')))
                ->when($request->query('status'), fn ($q) => $q->where('status', $request->query('status')))
                ->orderByDesc('start_date')
                ->paginate(15)
        );
    }

    public function store(StoreLeaveRequestRequest $request)
    {
        $this->authorize('create', LeaveRequest::class);

        $data = $request->validated();
        $data['status'] = LeaveStatus::Pending->value;
        $data['days_count'] = $data['days_count']
            ?? (int) (new \DateTime($data['start_date']))->diff(new \DateTime($data['end_date']))->days + 1;

        $leaveRequest = LeaveRequest::create($data);

        return new LeaveRequestResource($leaveRequest);
    }

    public function show(string $uuid)
    {
        $leaveRequest = LeaveRequest::with('employee')->find($uuid);

        if (! $leaveRequest) {
            return response()->json(['message' => 'Leave request not found'], 404);
        }

        $this->authorize('view', $leaveRequest);

        return new LeaveRequestResource($leaveRequest);
    }

    public function update(StoreLeaveRequestRequest $request, string $uuid)
    {
        $leaveRequest = LeaveRequest::find($uuid);

        if (! $leaveRequest) {
            return response()->json(['message' => 'Leave request not found'], 404);
        }

        $this->authorize('update', $leaveRequest);
        $leaveRequest->update($request->validated());

        return new LeaveRequestResource($leaveRequest->fresh());
    }

    public function destroy(string $uuid)
    {
        $leaveRequest = LeaveRequest::find($uuid);

        if (! $leaveRequest) {
            return response()->json(['message' => 'Leave request not found'], 404);
        }

        $this->authorize('delete', $leaveRequest);
        $leaveRequest->delete();

        return response()->json(['message' => 'Leave request deleted'], 200);
    }

    public function approve(Request $request, string $uuid)
    {
        $leaveRequest = LeaveRequest::find($uuid);

        if (! $leaveRequest) {
            return response()->json(['message' => 'Leave request not found'], 404);
        }

        $this->authorize('approve', $leaveRequest);

        if (! $leaveRequest->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Only a pending leave request can be approved.',
            ]);
        }

        $leaveRequest->update([
            'status' => LeaveStatus::Approved->value,
            'approved_by_uuid' => $request->user()?->employee_uuid,
            'approved_at' => now(),
        ]);

        return new LeaveRequestResource($leaveRequest->fresh());
    }

    public function reject(Request $request, string $uuid)
    {
        $request->validate(['rejection_reason' => 'required|string|max:1000']);

        $leaveRequest = LeaveRequest::find($uuid);

        if (! $leaveRequest) {
            return response()->json(['message' => 'Leave request not found'], 404);
        }

        $this->authorize('approve', $leaveRequest);

        if (! $leaveRequest->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Only a pending leave request can be rejected.',
            ]);
        }

        $leaveRequest->update([
            'status' => LeaveStatus::Rejected->value,
            'rejection_reason' => $request->validated('rejection_reason'),
            'approved_by_uuid' => $request->user()?->employee_uuid,
        ]);

        return new LeaveRequestResource($leaveRequest->fresh());
    }
}
