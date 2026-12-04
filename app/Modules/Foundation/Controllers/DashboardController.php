<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Models\Invoice;
use App\Modules\Billing\Models\Payment;
use App\Modules\Clinical\Models\Consultation;
use App\Modules\Clinical\Models\ImagingOrder;
use App\Modules\Clinical\Models\LabOrder;
use App\Modules\Foundation\Models\AuditLog;
use App\Modules\Hospitalization\Models\Bed;
use App\Modules\Hospitalization\Models\Hospitalization;
use App\Modules\Hr\Models\Employee;
use App\Modules\Hr\Models\EmployeeShift;
use App\Modules\Hr\Models\LeaveRequest;
use App\Modules\Pharmacy\Models\MedicationInventory;
use App\Modules\Pharmacy\Models\MedicationTransaction;
use App\Modules\Scheduling\Models\Appointment;
use App\Shared\Enums\LabOrderStatus;
use Illuminate\Http\JsonResponse;

/**
 * Dashboard aggregates (see hopify-dashboard-spec.md in the
 * frontend repository). Every value is computed from the
 * current tenant database; nothing is mocked.
 */
class DashboardController extends Controller
{
    public function kpis(): JsonResponse
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $totalBeds = Bed::count();
        $occupiedBeds = Bed::where('status', 'occupied')->count();

        $appointmentsToday = Appointment::whereBetween('start_time', [$today, $tomorrow]);

        return response()->json(['data' => [
            'hospitalized_patients' => Hospitalization::where('status', 'active')->count(),
            'admissions_today' => Hospitalization::whereBetween('admitted_at', [$today, $tomorrow])->count(),
            'discharges_today' => Hospitalization::whereBetween('discharged_at', [$today, $tomorrow])->count(),
            'bed_occupancy_rate' => $totalBeds > 0 ? round($occupiedBeds / $totalBeds * 100, 1) : 0,
            'appointments_today' => [
                'total' => (clone $appointmentsToday)->count(),
                'confirmed' => (clone $appointmentsToday)->where('status', 'confirmed')->count(),
                'pending' => (clone $appointmentsToday)->where('status', 'pending')->count(),
                'cancelled' => (clone $appointmentsToday)->where('status', 'cancelled')->count(),
            ],
            'consultations_today' => Consultation::whereBetween('consultation_date', [$today, $tomorrow])->count(),
            'lab_pending' => LabOrder::whereIn('status', [LabOrderStatus::Pending, LabOrderStatus::InProgress])->count(),
            'revenue_today' => (float) Payment::whereBetween('paid_at', [$today, $tomorrow])->sum('amount'),
            'staff_on_shift_today' => EmployeeShift::whereDate('date', $today)->count(),
        ]]);
    }

    public function beds(): JsonResponse
    {
        $total = Bed::count();
        $byStatus = Bed::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $available = Bed::with('room')
            ->where('status', 'available')
            ->limit(50)
            ->get()
            ->map(fn (Bed $bed) => [
                'uuid' => $bed->uuid,
                'name' => $bed->name,
                'type' => $bed->type,
                'room' => $bed->room?->name,
                'available_since' => $bed->status_changed_at?->toIso8601String(),
            ]);

        $allBeds = Bed::with('room.department')->limit(500)->get();

        $byDepartment = $allBeds
            ->groupBy(fn (Bed $bed) => $bed->room?->department?->name ?? 'Unassigned')
            ->map(fn ($beds, string $name) => [
                'name' => $name,
                'capacity' => $beds->count(),
                'occupied' => $beds->where('status', 'occupied')->count(),
            ])
            ->values();

        $bedList = $allBeds->map(fn (Bed $bed) => [
            'uuid' => $bed->uuid,
            'name' => $bed->name,
            'status' => $bed->status,
            'room' => $bed->room?->name,
            'department' => $bed->room?->department?->name ?? 'Unassigned',
        ]);

        return response()->json(['data' => [
            'total' => $total,
            'by_status' => $byStatus,
            'occupancy_rate' => $total > 0 ? round(($byStatus['occupied'] ?? 0) / $total * 100, 1) : 0,
            'available' => $available,
            'by_department' => $byDepartment,
            'beds' => $bedList,
        ]]);
    }

    public function appointmentsToday(): JsonResponse
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereBetween('start_time', [$today, $tomorrow])
            ->orderBy('start_time')
            ->get()
            ->map(fn (Appointment $a) => [
                'uuid' => $a->uuid,
                'start_time' => $a->start_time?->toIso8601String(),
                'end_time' => $a->end_time?->toIso8601String(),
                'status' => $a->status,
                'type' => $a->type,
                'patient' => $a->patient ? [
                    'uuid' => $a->patient->uuid,
                    'name' => trim($a->patient->fname . ' ' . $a->patient->lname),
                    'mrn' => $a->patient->mrn,
                ] : null,
                'doctor' => $a->doctor ? [
                    'uuid' => $a->doctor->uuid,
                    'name' => trim($a->doctor->fname . ' ' . $a->doctor->lname),
                ] : null,
            ]);

        return response()->json(['data' => [
            'appointments' => $appointments,
            'by_status' => Appointment::whereBetween('start_time', [$today, $tomorrow])
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]]);
    }

    public function alerts(): JsonResponse
    {
        $alerts = [];

        $totalBeds = Bed::count();
        $occupied = Bed::where('status', 'occupied')->count();
        $rate = $totalBeds > 0 ? $occupied / $totalBeds * 100 : 0;
        if ($rate >= 90) {
            $alerts[] = ['level' => 'critical', 'type' => 'bed_capacity', 'message' => "Bed occupancy at {$rate}% - critical capacity."];
        } elseif ($rate >= 80) {
            $alerts[] = ['level' => 'warning', 'type' => 'bed_capacity', 'message' => "Bed occupancy at {$rate}%."];
        }

        $lowStock = MedicationInventory::whereColumn('quantity', '<=', 'reorder_level')->count();
        if ($lowStock > 0) {
            $alerts[] = ['level' => 'warning', 'type' => 'low_stock', 'message' => "{$lowStock} medication(s) at or below reorder level."];
        }

        $expiring = MedicationInventory::whereBetween('expires_at', [now(), now()->addDays(30)])->count();
        if ($expiring > 0) {
            $alerts[] = ['level' => 'warning', 'type' => 'expiring_stock', 'message' => "{$expiring} medication batch(es) expire within 30 days."];
        }

        $statPending = LabOrder::where('status', LabOrderStatus::Pending)
            ->where('created_at', '<', now()->subHours(2))
            ->count();
        if ($statPending > 0) {
            $alerts[] = ['level' => 'critical', 'type' => 'lab_pending', 'message' => "{$statPending} lab order(s) pending for over 2 hours."];
        }

        $overdue = Invoice::whereIn('status', ['issued', 'partially_paid'])
            ->where('due_date', '<', now())
            ->count();
        if ($overdue > 0) {
            $alerts[] = ['level' => 'warning', 'type' => 'overdue_invoices', 'message' => "{$overdue} invoice(s) overdue."];
        }

        return response()->json(['data' => $alerts]);
    }

    public function clinical(): JsonResponse
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        return response()->json(['data' => [
            'consultations_today' => Consultation::whereBetween('consultation_date', [$today, $tomorrow])->count(),
            'consultations_finalized_today' => Consultation::whereBetween('finalized_at', [$today, $tomorrow])->count(),
            'lab_orders_by_status' => LabOrder::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'imaging_pending' => ImagingOrder::whereIn('status', ['pending', 'in_progress'])->count(),
        ]]);
    }

    public function pharmacy(): JsonResponse
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        return response()->json(['data' => [
            'low_stock' => MedicationInventory::with('medication')
                ->whereColumn('quantity', '<=', 'reorder_level')
                ->limit(20)
                ->get()
                ->map(fn (MedicationInventory $i) => [
                    'uuid' => $i->uuid,
                    'medication' => $i->medication?->name,
                    'quantity' => (float) $i->quantity,
                    'reorder_level' => (float) $i->reorder_level,
                ]),
            'expiring_within_30_days' => MedicationInventory::whereBetween('expires_at', [now(), now()->addDays(30)])->count(),
            'inventory_value' => (float) MedicationInventory::selectRaw('sum(quantity * unit_cost) as total')->value('total'),
            'transactions_today' => MedicationTransaction::whereBetween('created_at', [$today, $tomorrow])->count(),
        ]]);
    }

    public function finance(): JsonResponse
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $outstanding = Invoice::whereIn('status', ['issued', 'partially_paid'])
            ->selectRaw('sum(total_amount - paid_amount) as total')
            ->value('total');

        return response()->json(['data' => [
            'revenue_today' => (float) Payment::whereBetween('paid_at', [$today, $tomorrow])->sum('amount'),
            'revenue_this_month' => (float) Payment::whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount'),
            'outstanding_amount' => (float) $outstanding,
            'invoices_by_status' => Invoice::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]]);
    }

    public function hr(): JsonResponse
    {
        return response()->json(['data' => [
            'employees_by_role' => Employee::where('is_active', true)
                ->selectRaw('role_type, count(*) as total')
                ->groupBy('role_type')
                ->pluck('total', 'role_type'),
            'on_shift_today' => EmployeeShift::whereDate('date', now())->count(),
            'pending_leave_requests' => LeaveRequest::where('status', 'pending')->count(),
        ]]);
    }

    public function charts(): JsonResponse
    {
        $days = collect(range(6, 0))->map(fn (int $i) => now()->subDays($i)->startOfDay());

        $series = fn ($query, string $column) => $days->map(fn ($day) => [
            'date' => $day->toDateString(),
            'total' => (clone $query)->whereBetween($column, [$day, $day->copy()->addDay()])->count(),
        ]);

        return response()->json(['data' => [
            'admissions_last_7_days' => $series(Hospitalization::query(), 'admitted_at'),
            'appointments_last_7_days' => $series(Appointment::query(), 'start_time'),
            'revenue_last_7_days' => $days->map(fn ($day) => [
                'date' => $day->toDateString(),
                'total' => (float) Payment::whereBetween('paid_at', [$day, $day->copy()->addDay()])->sum('amount'),
            ]),
        ]]);
    }

    public function feed(): JsonResponse
    {
        $entries = AuditLog::latest()->limit(20)->get()->map(fn (AuditLog $log) => [
            'uuid' => $log->uuid,
            'action' => $log->action,
            'model_type' => $log->model_type,
            'model_uuid' => $log->model_uuid,
            'created_at' => $log->created_at?->toIso8601String(),
        ]);

        return response()->json(['data' => $entries]);
    }
}
