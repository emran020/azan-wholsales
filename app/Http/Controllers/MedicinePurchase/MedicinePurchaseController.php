<?php

namespace App\Http\Controllers\MedicinePurchase;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicinePurchase\SaveMedicinePurchaseDraftRequest;
use App\Http\Requests\MedicinePurchase\StoreMedicinePurchaseRequest;
use App\Repositories\Contracts\MedicinePurchaseRepositoryInterface;
use App\Services\MedicinePurchase\MedicinePurchaseDraftService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MedicinePurchaseController extends Controller
{
    public function __construct(
        private MedicinePurchaseRepositoryInterface $repository,
        private MedicinePurchaseDraftService $draft,
    ) {
        $this->middleware('permission:medicine-purchase-list', ['only' => ['index', 'show', 'pdf', 'printChallan']]);
        $this->middleware('permission:medicine-purchase-create', ['only' => ['create', 'store', 'edit', 'update', 'searchMedicines', 'saveDraft', 'clearDraft']]);
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['keyword', 'supplier_id', 'warehouse_id', 'payment_status', 'start_date', 'end_date']);
        $perPage = in_array((int) $request->query('per_page'), [10, 20, 50, 100], true) ? (int) $request->query('per_page') : 20;

        return view('admin.pages.purchases.medicine.index', $this->repository->formOptions() + [
            'purchases' => $this->repository->paginate($filters, $perPage),
            'summary' => $this->repository->summary($filters),
            'filters' => $filters,
            'perPage' => $perPage,
        ]);
    }

    public function show(int $purchase): View
    {
        return view('admin.pages.purchases.medicine.show', [
            'purchase' => $this->repository->findWithDetails($purchase),
        ]);
    }

    public function pdf(int $purchase): Response
    {
        $purchase = $this->repository->findWithDetails($purchase);

        return Pdf::loadView('admin.pages.purchases.medicine.pdf', [
            'purchase' => $purchase,
            'isPrint' => false,
        ])
            ->setPaper('a4')
            // Dompdf defaults to the screen media type, which would apply the on-screen
            // page-preview padding inside the PDF and clip the right edge of the challan.
            ->setOption('defaultMediaType', 'print')
            // Embeds only the glyphs used; the full DejaVu fonts make a one-page challan ~900 KB.
            ->setOption('isFontSubsettingEnabled', true)
            // Inline so the browser opens it in the new tab; its viewer still offers download.
            ->stream("Purchase-Challan-{$purchase->invoice_no}.pdf");
    }

    /**
     * The same challan design as the PDF, rendered for the browser's print dialog.
     */
    public function printChallan(int $purchase): View
    {
        return view('admin.pages.purchases.medicine.pdf', [
            'purchase' => $this->repository->findWithDetails($purchase),
            'isPrint' => true,
        ]);
    }

    public function create(Request $request): View
    {
        $draft = $this->draft->get();

        // After a failed submit the posted rows win over the autosaved draft.
        $header = array_merge($draft['header'], $request->old() ? $request->old() : []);
        $items = $request->old('items', $draft['items']);
        $warehouseId = (int) ($header['warehouse_id'] ?? 2);

        $medicines = $this->repository->medicinesByIds(
            array_column($items, 'product_id'),
            $warehouseId
        );

        // Rows whose product is no longer a medicine are dropped rather than rendered blank.
        $rows = array_values(array_filter(
            array_map(fn ($item) => isset($medicines[$item['product_id'] ?? 0])
                ? ['input' => $item, 'medicine' => $medicines[$item['product_id']]]
                : null, $items)
        ));

        return view('admin.pages.purchases.medicine.create', $this->repository->formOptions() + [
            'biller' => Auth::user(),
            'header' => $header,
            'rows' => $rows,
            'draftSavedAt' => $request->old() ? null : $draft['saved_at'],
        ]);
    }

    public function store(StoreMedicinePurchaseRequest $request): RedirectResponse
    {
        $purchase = $this->repository->store($request->validated(), Auth::id());
        $this->draft->clear();

        return redirect()
            ->route('admin.medicine-purchase.show', $purchase->id)
            ->with('success', "Medicine purchase {$purchase->invoice_no} created successfully!");
    }

    public function edit(int $purchase): View
    {
        $purchase = $this->repository->findWithDetails($purchase);

        $header = [
            'purchase_date' => $purchase->purchase_date
                ? Carbon::parse($purchase->purchase_date)->format('Y-m-d')
                : null,
            'reference_no' => $purchase->reference_no,
            'warehouse_id' => $purchase->warehouse_id,
            'supplier_id' => $purchase->supplier_id,
            'status' => (string) $purchase->status,
            'paid' => $purchase->paid,
            'due_date' => $purchase->due_date
                ? Carbon::parse($purchase->due_date)->format('Y-m-d')
                : null,
            'payment_gateway' => $purchase->payment_gateway,
            'transaction_id' => $purchase->transaction_id,
            'payment_term' => $purchase->payment_term,
            'note' => html_to_plain_text($purchase->note),
            'mpo_discount_type' => $purchase->mpo_discount_type ?: 'percent',
            'mpo_discount_value' => $purchase->mpo_discount_value,
        ];

        $items = $purchase->purchase_items->map(fn ($item) => [
            'product_id' => $item->product_id,
            'batch_no' => $item->batch_no,
            'exp_date' => $item->expire_date
                ? Carbon::parse($item->expire_date)->format('Y-m-d')
                : null,
            // purchase_items.quantity stores paid + free units; the form edits them separately.
            'quantity' => max(0, (int) $item->quantity - (int) $item->free_qty),
            'free_qty' => (int) $item->free_qty,
            'tp' => $item->tp,
            'r_discount' => $item->r_discount,
            'f_discount_percent' => $item->f_discount_percent,
            'vat_percent' => $item->vat_percent,
            'vat_on_free' => (bool) $item->vat_on_free,
        ])->values()->all();

        $medicines = $this->repository->medicinesByIds(
            array_column($items, 'product_id'),
            (int) $purchase->warehouse_id
        );

        // Rows whose product no longer exists as a medicine are dropped rather than rendered blank.
        $rows = array_values(array_filter(
            array_map(fn ($item) => isset($medicines[$item['product_id'] ?? 0])
                ? ['input' => $item, 'medicine' => $medicines[$item['product_id']]]
                : null, $items)
        ));

        return view('admin.pages.purchases.medicine.create', $this->repository->formOptions() + [
            'purchase' => $purchase,
            'biller' => Auth::user(),
            'header' => $header,
            'rows' => $rows,
            'draftSavedAt' => null,
        ]);
    }

    public function update(StoreMedicinePurchaseRequest $request, int $purchase): RedirectResponse
    {
        $purchase = $this->repository->findWithDetails($purchase);
        $this->repository->update($purchase, $request->validated(), Auth::id());

        return redirect()
            ->route('admin.medicine-purchase.show', $purchase->id)
            ->with('success', "Medicine purchase {$purchase->invoice_no} updated successfully!");
    }

    public function searchMedicines(Request $request): JsonResponse
    {
        return response()->json(
            $this->repository->searchMedicines(
                (string) $request->query('term', ''),
                $request->integer('warehouse_id') ?: null
            )
        );
    }

    public function saveDraft(SaveMedicinePurchaseDraftRequest $request): JsonResponse
    {
        $savedAt = $this->draft->save($request->input('header', []), $request->input('items', []));

        return response()->json(['saved_at' => $savedAt]);
    }

    public function clearDraft(): RedirectResponse
    {
        $this->draft->clear();

        return redirect()
            ->route('admin.medicine-purchase.create')
            ->with('info', 'Medicine purchase form has been reset.');
    }
}
