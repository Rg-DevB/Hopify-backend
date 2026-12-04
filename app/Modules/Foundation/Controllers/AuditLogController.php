<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Foundation\Models\AuditLog;
use App\Modules\Foundation\Resources\AuditLogResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AuditLogController extends Controller
{
    /**
     * Paginated audit trail for the current tenant, newest first.
     * Restricted to users holding the audit.view permission when
     * it exists; the route itself already requires authentication.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $logs = AuditLog::query()
            ->with('user')
            ->when($request->query('action'), fn ($q, $action) => $q->where('action', $action))
            ->when($request->query('model_type'), fn ($q, $type) => $q->where('model_type', $type))
            ->latest()
            ->paginate((int) $request->query('per_page', 25));

        return AuditLogResource::collection($logs);
    }
}
