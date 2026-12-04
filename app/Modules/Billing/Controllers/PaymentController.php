<?php

declare(strict_types=1);

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Models\Payment;
use App\Modules\Billing\Resources\PaymentResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Payment::class);

        return PaymentResource::collection(
            Payment::query()
                ->when($request->query('invoice_uuid'), fn ($q) => $q->where('invoice_uuid', $request->query('invoice_uuid')))
                ->orderByDesc('paid_at')
                ->paginate(15)
        );
    }

    public function show(string $uuid)
    {
        $payment = Payment::find($uuid);

        if (! $payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $this->authorize('view', $payment);

        return new PaymentResource($payment);
    }

    public function byInvoice(string $invoiceUuid)
    {
        $this->authorize('viewAny', Payment::class);

        return PaymentResource::collection(
            Payment::query()
                ->where('invoice_uuid', $invoiceUuid)
                ->orderByDesc('paid_at')
                ->paginate(15)
        );
    }
}
