<?php

declare(strict_types=1);

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Actions\CreateInvoiceAction;
use App\Modules\Billing\Actions\RecordPaymentAction;
use App\Modules\Billing\Models\Invoice;
use App\Modules\Billing\Repositories\InvoiceRepositoryInterface;
use App\Modules\Billing\Requests\StoreInvoiceRequest;
use App\Modules\Billing\Requests\StorePaymentRequest;
use App\Modules\Billing\Requests\UpdateInvoiceRequest;
use App\Modules\Billing\Resources\InvoiceResource;
use App\Modules\Billing\Resources\PaymentResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected InvoiceRepositoryInterface $repository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

        return InvoiceResource::collection(
            $this->repository->getAll($request->all())
        );
    }

    public function store(StoreInvoiceRequest $request, CreateInvoiceAction $action)
    {
        $this->authorize('create', Invoice::class);

        $validated = $request->validated();
        $items = $validated['items'];
        unset($validated['items']);

        $invoice = $action->execute($validated, $items);

        return new InvoiceResource($invoice);
    }

    public function show(string $uuid)
    {
        $invoice = $this->repository->findByUuid($uuid);

        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        $this->authorize('view', $invoice);

        return new InvoiceResource($invoice);
    }

    public function update(UpdateInvoiceRequest $request, string $uuid)
    {
        $invoice = $this->repository->findByUuid($uuid);

        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        $this->authorize('update', $invoice);
        $this->repository->update($uuid, $request->validated());

        return new InvoiceResource($invoice->fresh());
    }

    public function destroy(string $uuid)
    {
        $invoice = $this->repository->findByUuid($uuid);

        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        $this->authorize('delete', $invoice);
        $this->repository->delete($uuid);

        return response()->json(['message' => 'Invoice deleted'], 200);
    }

    public function recordPayment(StorePaymentRequest $request, string $uuid, RecordPaymentAction $action)
    {
        $invoice = $this->repository->findByUuid($uuid);

        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        $this->authorize('update', $invoice);
        $payment = $action->execute($invoice, $request->validated());

        return new PaymentResource($payment);
    }

    public function byPatient(string $patientUuid)
    {
        $this->authorize('viewAny', Invoice::class);

        return InvoiceResource::collection(
            $this->repository->findForPatient($patientUuid)
        );
    }
}
