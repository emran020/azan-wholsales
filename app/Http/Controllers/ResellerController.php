<?php

namespace App\Http\Controllers;

use App\Exports\ResellerBalanceReportExport;
use App\Exports\ResellerInvoiceExport;
use App\Exports\ResellerpaymentOutListReportExport;
use App\Exports\ResellerReturnReportExport;
use App\Exports\ResellerSalesReportExport;
use App\Exports\ResellerStatementReportExport;
use App\Models\Area;
use App\Models\CustomerPayment;
use App\Models\Reseller;
use App\Models\ResellerStoreAddress;
use App\Models\ResellerPayment;
use App\Models\ResellerPaymentHistory;
use App\Models\ResellerInvoice;
use App\Models\ResellerPaymentout;
use App\Models\ResellerPaymentReceive;
use App\Models\ResellerStore;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\CustomerPoint;
use App\Models\District;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\PaymentInfo;
use App\Models\PacketSize;
use App\Services\Reseller\ResellerInactivityService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class ResellerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:resellers-list|resellers-create|resellers-edit|resellers-delete', ['only' => ['index', 'show', 'noticeTracking']]);
        $this->middleware('permission:resellers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:resellers-edit', ['only' => ['edit', 'update', 'activeInactive', 'changeStoreStatus', 'bulkReactivate', 'runAutoDeactivateNow', 'updateNoticeTemplates']]);
        $this->middleware('permission:resellers-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request, ResellerInactivityService $inactivityService)
    {
        $per_page = (int) ($request->get('per_page') ?: 100);
        $activeTab = (string) $request->get('tab', 'all');
        if (! in_array($activeTab, ['all', 'active', 'inactive_30d', 'deactivated', 'deactivated_stores', 'pending'], true)) {
            $activeTab = 'all';
        }

        $cutoff30d = Carbon::today()->subDays(ResellerInactivityService::DEFAULT_INACTIVITY_DAYS)->toDateString();
        $cutoff60d = Carbon::today()->subDays(60)->toDateString();
        $graceCutoff = Carbon::now()->subDays(ResellerInactivityService::DEFAULT_GRACE_DAYS);

        $orderSummarySub = $inactivityService->resellerOrderSummarySubquery();
        $storeOrderSummarySub = $inactivityService->storeOrderSummarySubquery();

        // Tab badge counts (single aggregated pass on resellers + stores)
        $resellerStats = DB::table('resellers as r')
            ->leftJoinSub($orderSummarySub, 'ord', 'ord.reseller_id', '=', 'r.id')
            ->whereNull('r.deleted_at')
            ->selectRaw('
                COUNT(*) AS total_count,
                SUM(CASE WHEN r.status = 1 THEN 1 ELSE 0 END) AS active_count,
                SUM(CASE WHEN r.status = 1
                    AND (r.created_at IS NULL OR r.created_at < ?)
                    AND (r.reactivated_at IS NULL OR r.reactivated_at < ?)
                    AND (ord.last_order_date IS NULL OR ord.last_order_date < ?)
                THEN 1 ELSE 0 END) AS inactive_30d_count,
                SUM(CASE WHEN r.status = 0 AND (r.deactivation_type IS NOT NULL OR COALESCE(ord.valid_orders_count, 0) > 0) THEN 1 ELSE 0 END) AS deactivated_count,
                SUM(CASE WHEN r.status = 0 AND r.deactivation_type = ? THEN 1 ELSE 0 END) AS auto_deactivated_count,
                SUM(CASE WHEN r.status = 0 AND r.deactivation_type IS NULL AND COALESCE(ord.valid_orders_count, 0) = 0 THEN 1 ELSE 0 END) AS pending_count
            ', [$graceCutoff, $graceCutoff, $cutoff30d, ResellerInactivityService::TYPE_AUTO])
            ->first();

        $deactivatedStoresCount = (int) DB::table('reseller_stores as rs')
            ->leftJoin('resellers as r', 'r.id', '=', 'rs.reseller_id')
            ->leftJoinSub($storeOrderSummarySub, 'sord', 'sord.reseller_store_id', '=', 'rs.id')
            ->leftJoinSub($orderSummarySub, 'rord', 'rord.reseller_id', '=', 'rs.reseller_id')
            ->whereNull('rs.deleted_at')
            ->whereNull('r.deleted_at')
            ->where('rs.status', 0)
            ->where(function ($q) {
                $q->whereNotNull('rs.deactivation_type')
                    ->orWhereNotNull('r.deactivation_type')
                    ->orWhereRaw('COALESCE(sord.valid_orders_count, 0) > 0')
                    ->orWhereRaw('COALESCE(rord.valid_orders_count, 0) > 0');
            })
            ->count();

        $tabCounts = [
            'all' => (int) ($resellerStats->total_count ?? 0),
            'active' => (int) ($resellerStats->active_count ?? 0),
            'inactive_30d' => (int) ($resellerStats->inactive_30d_count ?? 0),
            'deactivated' => (int) ($resellerStats->deactivated_count ?? 0),
            'auto_deactivated' => (int) ($resellerStats->auto_deactivated_count ?? 0),
            'deactivated_stores' => $deactivatedStoresCount,
            'pending' => (int) ($resellerStats->pending_count ?? 0),
        ];

        $deactivatedStores = null;
        $resellers = null;

        if ($activeTab === 'deactivated_stores') {
            $storesQuery = ResellerStore::query()
                ->select([
                    'reseller_stores.*',
                    DB::raw('COALESCE(sord.last_order_date, rord.last_order_date) AS last_order_date'),
                    DB::raw('COALESCE(sord.valid_orders_count, 0) AS store_orders_count'),
                    DB::raw('COALESCE(rord.valid_orders_count, 0) AS reseller_orders_count'),
                ])
                ->join('resellers as r', function ($join) {
                    $join->on('r.id', '=', 'reseller_stores.reseller_id')->whereNull('r.deleted_at');
                })
                ->leftJoinSub($storeOrderSummarySub, 'sord', 'sord.reseller_store_id', '=', 'reseller_stores.id')
                ->leftJoinSub($orderSummarySub, 'rord', 'rord.reseller_id', '=', 'reseller_stores.reseller_id')
                ->with('reseller')
                ->where('reseller_stores.status', 0);

            $this->applyDeactivatedStoresTabFilters($storesQuery, $request);

            if ($request->reseller_store_id) {
                $storesQuery->where('reseller_stores.id', $request->reseller_store_id);
            } elseif ($request->store_name) {
                $storesQuery->where('reseller_stores.store_name', 'like', '%' . $request->store_name . '%');
            }
            if ($request->reseller_id) {
                $storesQuery->where('reseller_stores.reseller_id', $request->reseller_id);
            } elseif ($request->name) {
                $storesQuery->where('r.name', 'like', '%' . $request->name . '%');
            }
            if ($request->email) {
                $storesQuery->where('r.email', $request->email);
            }
            if ($request->phone) {
                $storesQuery->where(function ($q) use ($request) {
                    $q->where('reseller_stores.store_phone', $request->phone)
                        ->orWhere('r.phone', $request->phone);
                });
            }

            $deactivatedStores = $storesQuery
                ->orderByDesc('reseller_stores.deactivated_at')
                ->orderByDesc('reseller_stores.id')
                ->paginate($per_page)
                ->withQueryString();
        } else {
            $resellers_query = Reseller::query()
                ->select([
                    'resellers.*',
                    'ord.last_order_date',
                    DB::raw('COALESCE(ord.valid_orders_count, 0) AS valid_orders_count'),
                ])
                ->leftJoinSub($orderSummarySub, 'ord', 'ord.reseller_id', '=', 'resellers.id')
                ->with(['resellerStores', 'stores']);

            $this->applyResellerTabFilters($resellers_query, $activeTab, $request, $cutoff30d, $cutoff60d, $graceCutoff);

            if ($request->store_name) {
                $resellers_query->whereHas('stores', function ($q) use ($request) {
                    $q->where('store_name', 'like', '%' . $request->store_name . '%');
                });
            }

            if ($request->reseller_id) {
                $resellers_query->where('resellers.id', $request->reseller_id);
            }
            if ($request->name && $request->reseller_id == null) {
                $resellers_query->where('resellers.name', 'LIKE', '%' . $request->name . '%');
            }
            if ($request->email) {
                $resellers_query->where('resellers.email', $request->email);
            }
            if ($request->phone) {
                $resellers_query->where('resellers.phone', $request->phone);
            }

            if ($activeTab === 'deactivated') {
                $resellers_query->orderByDesc('resellers.deactivated_at')->orderByDesc('resellers.id');
            } elseif ($activeTab === 'inactive_30d') {
                $resellers_query->orderByRaw('CASE WHEN ord.last_order_date IS NULL THEN 0 ELSE 1 END ASC')
                    ->orderBy('ord.last_order_date', 'ASC')
                    ->orderBy('resellers.created_at', 'ASC')
                    ->orderBy('resellers.id', 'ASC');
            } else {
                $resellers_query->orderBy('resellers.status', 'desc')->orderBy('resellers.id', 'DESC');
            }

            $resellers = $resellers_query->paginate($per_page)->withQueryString();
        }

        $districts = District::orderBy('district_name', 'ASC')->get();
        $packetSizes = PacketSize::orderBy('id', 'ASC')->get();
        $noticeTemplates = $inactivityService->getNoticeTemplates();

        return view('admin.pages.people.reseller.index', compact(
            'resellers',
            'deactivatedStores',
            'activeTab',
            'tabCounts',
            'districts',
            'packetSizes',
            'noticeTemplates'
        ));
    }

    public function create()
    {
       return "testing reseller for pipeline";
    }


    public function store(Request $request)
    {

        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:resellers',
            'nid_no' => 'required',
            'store_name' => 'required',
            'store_phone' => 'required',
            'store_type' => 'required',
            'store_url' => 'required',
        ]);

        $reseller_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'nid' => $request->nid_no,
            'reseller_percentage' => $request->reseller_percentage,
            'packet_size_id' => $request->packet_size_id ?: null,
            'password' => bcrypt($request->password),
			'status' => 0

        ];

		$created_reseller = Reseller::create($reseller_details);
		$reseller_id=$created_reseller->id;

		$reseller_store_details =[
			'store_name' => $request->store_name,
			'store_phone' => $request->store_phone,
			'store_type' => $request->store_type,
			'store_url' => $request->store_url,
            'reseller_id' => $reseller_id,
            'dhaka_inside' => $request->dhaka_inside,
            'dhaka_outside' => $request->dhaka_outside,
            'shipping_charge_disable' => $request->has('shipping_charge_disable'),
		];
		$created_reseller = ResellerStore::create($reseller_store_details);

        $message = 'Reseller Added Successfully';
        if ($request->ajax()) {
            $request->session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }
        return redirect()->route('admin.resellers.index')->with('success', $message);
    }

    public function storeStore(Request $request)
    {
        $this->validate($request, [
            'reseller_id' => 'required|exists:resellers,id',
            'store_name' => 'required',
            'store_phone' => 'required',
            'store_type' => 'required',
            'store_url' => 'required',
        ]);

        $existingStore = ResellerStore::where('reseller_id', $request->reseller_id)->first();
        if ($existingStore) {
            $message = 'This reseller already has a store.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return redirect()->route('admin.resellers.index')->with('error', $message);
        }

        ResellerStore::create([
            'reseller_id' => $request->reseller_id,
            'store_name' => $request->store_name,
            'store_phone' => $request->store_phone,
            'store_type' => $request->store_type,
            'store_url' => $request->store_url,
        ]);

        $message = 'Store Created Successfully';
        if ($request->ajax()) {
            $request->session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }
        return redirect()->route('admin.resellers.index')->with('success', $message);
    }

    public function storeAddress(Request $request)
    {
        $this->validate($request, [
            'reseller_store_id' => 'required|exists:reseller_stores,id',
            'addresses' => 'required|array|min:1',
            'addresses.*.address' => 'required',
            'addresses.*.district_id' => 'required',
            'addresses.*.area_id' => 'required',
        ]);

        $resellerStore = ResellerStore::findOrFail($request->reseller_store_id);
        $resellerStoreId = $resellerStore->id;

        ResellerStoreAddress::where('reseller_store_id', $resellerStoreId)
            ->where('type', 'primary')
            ->update(['type' => 'secondary']);

        $hasPrimary = collect($request->addresses)->contains('is_primary', '1');

        foreach ($request->addresses as $index => $addr) {
            $isPrimary = (!$hasPrimary && $index === 0) || (isset($addr['is_primary']) && $addr['is_primary'] == '1');
            ResellerStoreAddress::create([
                'reseller_store_id' => $resellerStoreId,
                'type' => $isPrimary ? 'primary' : 'secondary',
                'address' => $addr['address'] ?? null,
                'district_id' => $addr['district_id'] ?? null,
                'area_id' => $addr['area_id'] ?? null,
                'zip_code' => $addr['zip'] ?? null,
            ]);
        }

        $message = 'Address Added Successfully';
        if ($request->ajax()) {
            $request->session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }
        return redirect()->route('admin.resellers.index')->with('success', $message);
    }

    public function showAddresses($id)
    {
        $resellerStore = ResellerStore::find($id);
        if (!$resellerStore) {
            return response()->json(['error' => 'Reseller Store not found!'], 404);
        }
        $addresses = ResellerStoreAddress::with('district', 'area')
            ->where('reseller_store_id', $id)
            ->orderByRaw("FIELD(type, 'primary', 'secondary')")
            ->get();
        return response()->json(['addresses' => $addresses, 'reseller_store_id' => $resellerStore->id]);
    }

    public function getAddress($id)
    {
        $address = ResellerStoreAddress::find($id);
        if (!$address) {
            return response()->json(['error' => 'Address not found!'], 404);
        }
        return response()->json(['address' => $address]);
    }

    public function updateAddress(Request $request)
    {
        $this->validate($request, [
            'address_id' => 'required|exists:reseller_store_addresses,id',
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'required',
            'type' => 'required|in:primary,secondary',
        ]);

        $address = ResellerStoreAddress::findOrFail($request->address_id);

        if ($request->type == 'primary') {
            ResellerStoreAddress::where('reseller_store_id', $address->reseller_store_id)
                ->where('type', 'primary')
                ->where('id', '!=', $address->id)
                ->update(['type' => 'secondary']);
        }

        $address->update([
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip_code' => $request->zip_code,
            'type' => $request->type,
        ]);

        $message = 'Address Updated Successfully';
        if ($request->ajax()) {
            $request->session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }
        return redirect()->route('admin.resellers.index')->with('success', $message);
    }

    public function deleteAddress(Request $request)
    {
        $this->validate($request, [
            'address_id' => 'required|exists:reseller_store_addresses,id',
        ]);

        $address = ResellerStoreAddress::findOrFail($request->address_id);

        if ($address->type === 'primary') {
            $message = 'Primary address cannot be deleted.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return redirect()->back()->with('error', $message);
        }

        $address->delete();

        $message = 'Address Deleted Successfully';
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        return redirect()->route('admin.resellers.index')->with('success', $message);
    }

    public function show($id)
    {
        $reseller = Reseller::with('resellerStores', 'resellerStores.area', 'resellerStores.district', 'resellerStoreAddresses.district', 'resellerStoreAddresses.area')
            ->find($id);

        if (!$reseller) {
            return response()->json(['error' => 'Reseller not found!'], 404);
        }

        $view = view('admin.pages.people.reseller.show', compact('reseller'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $reseller = Reseller::with('resellerStores', 'resellerStores.area', 'resellerStores.district', 'resellerStoreAddresses.district', 'resellerStoreAddresses.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();
            $primaryAddress = $reseller->resellerStoreAddresses->where('type', 'primary')->first();
            $areas = [];
            if ($primaryAddress && $primaryAddress->district_id) {
                $areas = Area::where('district_id', $primaryAddress->district_id)->get();
            }
            $secondaryAreas = [];
            $secondaryAddress = $reseller->resellerStoreAddresses->where('type', 'secondary')->first();
            if ($secondaryAddress && $secondaryAddress->district_id) {
                $secondaryAreas = Area::where('district_id', $secondaryAddress->district_id)->get();
            }
            $packetSizes = PacketSize::orderBy('id', 'ASC')->get();
            $view = view('admin.pages.people.reseller.updateform', compact('reseller', 'districts', 'areas', 'secondaryAreas', 'packetSizes'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:resellers,phone,' . $id,
            'nid_no' => 'required',
            'store_name' => 'required_with:store_phone|nullable',
            'store_phone' => 'required_with:store_name|nullable',
            'store_type' => 'nullable',
            'store_url' => 'nullable',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->password != '') {
            $password = bcrypt($request->password);
            $reseller_details = [
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'nid' => $request->nid_no,
                'reseller_percentage' => $request->reseller_percentage,
                'packet_size_id' => $request->packet_size_id ?: null,
                'password' => $password,
                'status' => $request->status,
            ];
        } else {
            $reseller_details = [
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'nid' => $request->nid_no,
                'reseller_percentage' => $request->reseller_percentage,
                'packet_size_id' => $request->packet_size_id ?: null,
                'status' => $request->status,
            ];
        }

        $reseller = Reseller::find($id);
        $reseller->update($reseller_details);

        if ($request->filled('store_name')) {
            $resellerStore = ResellerStore::where('reseller_id', $id)->first();
            $reseller_store_details = [
                'store_name' => $request->store_name,
                'store_phone' => $request->store_phone,
                'store_type' => $request->store_type,
                'store_url' => $request->store_url,
                'dhaka_inside' => $request->dhaka_inside,
                'dhaka_outside' => $request->dhaka_outside,
                'shipping_charge_disable' => $request->has('shipping_charge_disable'),
            ];

            if ($resellerStore) {
                $resellerStore->update($reseller_store_details);
            } else {
                $reseller_store_details['reseller_id'] = $id;
                ResellerStore::create($reseller_store_details);
            }
        }

        $message = 'Reseller and store info Updated Successfully!';
        if ($request->ajax()) {
            $request->session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.resellers.index')->with('success', $message);
    }

    public function destroy($id)
    {
        $sale = ProductOrder::where('reseller_id', $id)->first();
        if ($sale ) {
            return redirect()->back()->with('error', 'Action failed! Reseller has sales!');
        } else {
            Reseller::destroy($id);
            return redirect()->back()->with('success', 'Reseller Deleted successfully!');
        }
    }
    public function activeInactive(Request $request, ResellerInactivityService $inactivityService)
    {
        $this->validate($request, [
            'reseller_id' => 'required|integer|exists:resellers,id',
            'status' => 'required|in:0,1',
            'reason' => 'nullable|string|max:255',
        ]);

        $affectStores = $request->has('affect_stores')
            ? filter_var($request->input('affect_stores'), FILTER_VALIDATE_BOOLEAN)
            : true;

        $inactivityService->changeResellerStatus(
            (int) $request->reseller_id,
            (int) $request->status,
            $request->input('reason'),
            $affectStores,
            Auth::id()
        );

        return redirect()->back()
            ->with('success', 'Reseller status updated successfully.');
    }

    public function changeStoreStatus(Request $request, ResellerInactivityService $inactivityService)
    {
        $this->validate($request, [
            'store_id' => 'required|integer|exists:reseller_stores,id',
            'status' => 'required|in:0,1',
            'reason' => 'nullable|string|max:255',
        ]);

        $inactivityService->changeStoreStatus(
            (int) $request->store_id,
            (int) $request->status,
            $request->input('reason'),
            Auth::id()
        );

        return redirect()->back()
            ->with('success', 'Reseller store status updated successfully.');
    }

    public function bulkReactivate(Request $request, ResellerInactivityService $inactivityService)
    {
        $this->validate($request, [
            'target_type' => 'required|in:resellers,stores',
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer',
        ]);

        if ($request->input('target_type') === 'stores') {
            $count = $inactivityService->bulkReactivateStores($request->input('ids', []), Auth::id());

            return redirect()->back()
                ->with('success', "{$count} reseller store(s) reactivated successfully (30-day grace period applied).");
        }

        $reactivateStores = $request->has('reactivate_stores')
            ? filter_var($request->input('reactivate_stores'), FILTER_VALIDATE_BOOLEAN)
            : true;

        $count = $inactivityService->bulkReactivateResellers(
            $request->input('ids', []),
            $reactivateStores,
            Auth::id()
        );

        return redirect()->back()
            ->with('success', "{$count} reseller(s) reactivated successfully (30-day grace period applied).");
    }

    public function runAutoDeactivateNow(Request $request, ResellerInactivityService $inactivityService)
    {
        $days = max(1, (int) ($request->input('days') ?: ResellerInactivityService::DEFAULT_INACTIVITY_DAYS));
        $grace = max(0, (int) ($request->input('grace') ?: ResellerInactivityService::DEFAULT_GRACE_DAYS));

        $result = $inactivityService->deactivateInactive($days, $grace, false, Auth::id());

        return redirect()->route('admin.resellers.index', ['tab' => 'deactivated', 'deactivation_filter' => ResellerInactivityService::TYPE_AUTO])
            ->with(
                'success',
                "Auto-deactivated {$result['resellers_count']} inactive reseller(s) and {$result['stores_count']} store(s) with no valid order in the last {$days} days."
            );
    }

    public function updateNoticeTemplates(Request $request, ResellerInactivityService $inactivityService)
    {
        $this->validate($request, [
            'templates' => 'required|array',
            'templates.*.notice_title' => 'required|string|max:255',
            'templates.*.notice_details' => 'required|string',
        ]);

        $inactivityService->saveNoticeTemplates($request->input('templates', []));

        return redirect()->back()->with('success', 'Dynamic notice templates updated successfully.');
    }

    public function noticeTracking(Request $request)
    {
        $statusFilter = in_array($request->query('status'), ['all', 'read', 'unread'], true)
            ? $request->query('status')
            : 'all';
        $search = trim((string) $request->query('search', ''));
        $noticeId = (int) $request->query('notice_id', 0);

        $noticeOptions = DB::table('notices as n')
            ->leftJoin('resellers as r', 'r.id', '=', 'n.reseller_id')
            ->whereNull('n.notice_type')
            ->orderByDesc('n.id')
            ->limit(300)
            ->get([
                'n.id',
                'n.notice_title',
                'n.reseller_status',
                'n.reseller_id',
                'n.created_at',
                'r.name as reseller_name',
            ]);

        $storeSubquery = DB::table('reseller_stores')
            ->selectRaw('reseller_id, MIN(store_name) as store_name, MIN(created_at) as first_store_created_at')
            ->whereNull('deleted_at')
            ->groupBy('reseller_id');

        $selectedNotice = $noticeId > 0
            ? DB::table('notices as n')
                ->leftJoin('resellers as r', 'r.id', '=', 'n.reseller_id')
                ->whereNull('n.notice_type')
                ->where('n.id', $noticeId)
                ->select(['n.*', 'r.name as target_reseller_name'])
                ->first()
            : null;

        $totalResellersCount = (int) DB::table('resellers')->whereNull('deleted_at')->count();
        $broadcastNotices = collect();

        if ($selectedNotice) {
            $legacyRead = ($selectedNotice->reseller_status !== 'all_reseller' && (int) $selectedNotice->notice_status === 1) ? 1 : 0;

            $baseQuery = DB::table('resellers as r')
                ->leftJoinSub($storeSubquery, 'rs', function ($join) {
                    $join->on('rs.reseller_id', '=', 'r.id');
                })
                ->leftJoin('notice_reads as nr', function ($join) use ($selectedNotice) {
                    $join->on('nr.reseller_id', '=', 'r.id')
                        ->where('nr.notice_id', '=', $selectedNotice->id);
                })
                ->whereNull('r.deleted_at');

            if ($selectedNotice->reseller_status !== 'all_reseller') {
                $baseQuery->where('r.id', (int) $selectedNotice->reseller_id);
            } elseif (! empty($selectedNotice->created_at)) {
                $baseQuery->where(function ($q) use ($selectedNotice) {
                    $q->whereRaw('COALESCE(rs.first_store_created_at, r.created_at) <= ?', [$selectedNotice->created_at])
                        ->orWhereNotNull('nr.id');
                });
            }

            if ($search !== '') {
                $like = '%' . $search . '%';
                $baseQuery->where(function ($q) use ($like) {
                    $q->where('r.name', 'like', $like)
                        ->orWhere('r.phone', 'like', $like)
                        ->orWhere('rs.store_name', 'like', $like);
                });
            }

            $totalCount = (clone $baseQuery)->count();
            $readCount = $legacyRead === 1
                ? $totalCount
                : (clone $baseQuery)->whereNotNull('nr.id')->count();
            $unreadCount = max(0, $totalCount - $readCount);

            $counts = [
                'all' => $totalCount,
                'read' => $readCount,
                'unread' => $unreadCount,
            ];

            $listQuery = clone $baseQuery;
            if ($statusFilter === 'read') {
                if ($legacyRead === 0) {
                    $listQuery->whereNotNull('nr.id');
                }
            } elseif ($statusFilter === 'unread') {
                if ($legacyRead === 1) {
                    $listQuery->whereRaw('1 = 0');
                } else {
                    $listQuery->whereNull('nr.id');
                }
            }

            $records = $listQuery
                ->select([
                    'r.id as reseller_id',
                    'r.name as reseller_name',
                    'r.phone as reseller_phone',
                    'rs.store_name',
                    'nr.read_at',
                    DB::raw($legacyRead === 1 ? '1 as is_read' : 'CASE WHEN nr.id IS NOT NULL THEN 1 ELSE 0 END as is_read'),
                ])
                ->orderByRaw('CASE WHEN nr.read_at IS NOT NULL THEN 0 ELSE 1 END ASC')
                ->orderByDesc('nr.read_at')
                ->orderByDesc('r.id')
                ->paginate(50)
                ->withQueryString();
        } else {
            $broadcastNotices = DB::table('notices as n')
                ->leftJoin('notice_reads as nr', 'nr.notice_id', '=', 'n.id')
                ->leftJoin('resellers as r', function ($join) {
                    $join->on('r.id', '=', 'nr.reseller_id')->whereNull('r.deleted_at');
                })
                ->whereNull('n.notice_type')
                ->where('n.reseller_status', 'all_reseller')
                ->groupBy('n.id', 'n.notice_title', 'n.notice_details', 'n.created_at')
                ->orderByDesc('n.id')
                ->get([
                    'n.id',
                    'n.notice_title',
                    'n.notice_details',
                    'n.created_at',
                    DB::raw('COUNT(DISTINCT r.id) as read_count'),
                ]);

            if ($broadcastNotices->isNotEmpty()) {
                $eligibleTimestamps = DB::table('resellers as r')
                    ->leftJoinSub($storeSubquery, 'rs', function ($join) {
                        $join->on('rs.reseller_id', '=', 'r.id');
                    })
                    ->whereNull('r.deleted_at')
                    ->pluck(DB::raw('COALESCE(rs.first_store_created_at, r.created_at) as eligible_at'), 'r.id')
                    ->all();

                $readsByNotice = DB::table('notice_reads as nr')
                    ->join('resellers as r', function ($join) {
                        $join->on('r.id', '=', 'nr.reseller_id')->whereNull('r.deleted_at');
                    })
                    ->whereIn('nr.notice_id', $broadcastNotices->pluck('id')->all())
                    ->get(['nr.notice_id', 'nr.reseller_id'])
                    ->groupBy('notice_id');

                foreach ($broadcastNotices as $bNotice) {
                    if (empty($bNotice->created_at)) {
                        $bNotice->eligible_count = count($eligibleTimestamps);
                        continue;
                    }
                    $readIds = [];
                    foreach (($readsByNotice->get($bNotice->id) ?? []) as $readRow) {
                        $readIds[(int) $readRow->reseller_id] = true;
                    }
                    $cnt = 0;
                    foreach ($eligibleTimestamps as $rId => $ts) {
                        if ($ts === null || $ts <= $bNotice->created_at || isset($readIds[(int) $rId])) {
                            $cnt++;
                        }
                    }
                    $bNotice->eligible_count = $cnt;
                }
            }

            $baseQuery = DB::table('notices as n')
                ->leftJoin('resellers as r', 'r.id', '=', 'n.reseller_id')
                ->leftJoinSub($storeSubquery, 'rs', function ($join) {
                    $join->on('rs.reseller_id', '=', 'n.reseller_id');
                })
                ->leftJoin('notice_reads as nr', function ($join) {
                    $join->on('nr.notice_id', '=', 'n.id')
                        ->on('nr.reseller_id', '=', 'n.reseller_id');
                })
                ->whereNull('n.notice_type')
                ->where('n.reseller_status', '!=', 'all_reseller');

            if ($search !== '') {
                $like = '%' . $search . '%';
                $baseQuery->where(function ($q) use ($like) {
                    $q->where('n.notice_title', 'like', $like)
                        ->orWhere('r.name', 'like', $like)
                        ->orWhere('r.phone', 'like', $like)
                        ->orWhere('rs.store_name', 'like', $like);
                });
            }

            $totalCount = (clone $baseQuery)->count();
            $readCount = (clone $baseQuery)
                ->where(function ($q) {
                    $q->whereNotNull('nr.id')->orWhere('n.notice_status', 1);
                })
                ->count();
            $unreadCount = max(0, $totalCount - $readCount);

            $counts = [
                'all' => $totalCount,
                'read' => $readCount,
                'unread' => $unreadCount,
            ];

            $listQuery = clone $baseQuery;
            if ($statusFilter === 'read') {
                $listQuery->where(function ($q) {
                    $q->whereNotNull('nr.id')->orWhere('n.notice_status', 1);
                });
            } elseif ($statusFilter === 'unread') {
                $listQuery->whereNull('nr.id')->where('n.notice_status', 0);
            }

            $records = $listQuery
                ->select([
                    'n.id as notice_id',
                    'n.notice_title',
                    'n.notice_details',
                    'n.reseller_status',
                    'n.notice_status',
                    'n.created_at as notice_created_at',
                    'n.updated_at as notice_updated_at',
                    'r.id as reseller_id',
                    'r.name as reseller_name',
                    'r.phone as reseller_phone',
                    'rs.store_name',
                    'nr.read_at',
                    DB::raw('CASE WHEN nr.id IS NOT NULL OR n.notice_status = 1 THEN 1 ELSE 0 END as is_read'),
                ])
                ->orderByDesc('n.id')
                ->paginate(50)
                ->withQueryString();
        }

        return view('admin.pages.people.reseller.notices', compact(
            'statusFilter',
            'search',
            'noticeId',
            'noticeOptions',
            'selectedNotice',
            'broadcastNotices',
            'totalResellersCount',
            'counts',
            'records'
        ));
    }

	public function getAllDetails(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$summary = $this->buildSummary($id);

		$active_tab = $request->get('active_tab', 'balance');

		$tabData = match ($active_tab) {
			'sales'    => $this->prepareSalesData($request, $id),
			'return'   => $this->prepareReturnData($request, $id),
			'payments' => $this->preparePaymentsData($request, $id),
			'report'   => $this->prepareReportData($request, $id),
			default    => $this->prepareBalanceData($request, $id),
		};

		return view('admin.pages.people.reseller.all-details', array_merge(
			compact('reseller', 'summary', 'active_tab'),
			$tabData
		));
	}

	public function salesReport(Request $request)
	{
		$id = $request->reseller_id ?? $request->customer_id;
		$request->merge(['active_tab' => 'sales']);

		return $this->getAllDetails($request, $id);
	}

	public function returnReport(Request $request)
	{
		$id = $request->reseller_id ?? $request->customer_id;
		$request->merge(['active_tab' => 'return']);

		return $this->getAllDetails($request, $id);
	}

	public function getBalanceTab(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$balanceData = $this->prepareBalanceData($request, $id);

		$html = view('admin.pages.people.reseller.partials._balance_tab', array_merge(
			compact('reseller'),
			$balanceData
		))->render();

		return response()->json(['html' => $html]);
	}

	public function getSalesTab(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$salesData = $this->prepareSalesData($request, $id);

		$html = view('admin.pages.people.reseller.partials._sales_tab', array_merge(
			compact('reseller'),
			$salesData
		))->render();

		return response()->json(['html' => $html]);
	}

	public function getReturnTab(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$returnData = $this->prepareReturnData($request, $id);

		$html = view('admin.pages.people.reseller.partials._return_tab', array_merge(
			compact('reseller'),
			$returnData
		))->render();

		return response()->json(['html' => $html]);
	}

	public function getPaymentsTab(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$paymentsData = $this->preparePaymentsData($request, $id);

		$html = view('admin.pages.people.reseller.partials._payments_tab', array_merge(
			compact('reseller'),
			$paymentsData
		))->render();

		return response()->json(['html' => $html]);
	}

	public function getReportTab(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$reportData = $this->prepareReportData($request, $id);

		$html = view('admin.pages.people.reseller.partials._report_tab', array_merge(
			compact('reseller'),
			$reportData
		))->render();

		return response()->json(['html' => $html]);
	}

	private function parseReportDates(Request $request): array
	{
		return [
			's_warehouse_id'    => $request->s_warehouse_id ?? $request->warehouse_id,
			's_start_date'      => $request->s_start_date ?? $request->start_date,
			's_end_date'        => $request->s_end_date ?? $request->end_date,
			'r_warehouse_id'    => $request->r_warehouse_id ?? $request->warehouse,
			'r_start_date'      => $request->r_start_date ?? $request->start_date,
			'r_end_date'        => $request->r_end_date ?? $request->end_date,
			'b_start_date'      => $request->b_start_date ?? $request->pay_start_date ?? $request->start_date,
			'b_end_date'        => $request->b_end_date ?? $request->pay_end_date ?? $request->end_date,
			'p_start_date'      => $request->p_start_date ?? $request->start_date,
			'p_end_date'        => $request->p_end_date ?? $request->end_date,
			'stmt_warehouse_id' => $request->stmt_warehouse_id,
			'stmt_start_date'   => $request->stmt_start_date ?? $request->start_date,
			'stmt_end_date'     => $request->stmt_end_date ?? $request->end_date,
            'sales_per_page'    => $request->sales_per_page ?? 100,
            'sales_search'      => $request->sales_search,


		];
	}

	private function buildSummary(int $id): array
	{
		$orderStats = ProductOrder::where('reseller_id', $id)
			->where('order_status', '!=', 0)
			->selectRaw('COUNT(*) as total_order, SUM(total_amount) as total_sub_amount, SUM(grand_total) as total_amount, SUM(paid) as total_paid_amount, SUM(due) as total_due_amount')
			->first();

		$returnStats = ProductReturn::where('reseller_id', $id)
			->selectRaw('SUM(total_amount) as total_return_amount, COUNT(*) as total_return')
			->first();

		$totalPaymentAmount = ResellerPayment::where('reseller_id', $id)->sum('amount');

		$totalCost = ProductOrderItem::whereIn(
			'product_order_id',
			ProductOrder::where('reseller_id', $id)->where('order_status', '!=', 0)->select('id')
		)->selectRaw('COALESCE(SUM(cost_price * quantity), 0) as total_cost')->value('total_cost') ?? 0;

		$azanProfit = round(($orderStats->total_sub_amount ?? 0) - $totalCost, 2);

		$profitOrders = ProductOrder::where('reseller_id', $id)
			->where('order_status', '!=', 0)
			->where('delivary_method', 1)
			->whereNull('adjusted_at')
			->where(function ($q) {
				$q->where('order_date', '>=', '2026-08-12')
				  ->orWhere(function ($q2) {
					  $q2->whereNull('order_date')
					     ->where('created_at', '>=', '2026-08-12');
				  });
			})
			->with(['resellerPaymentReceives'])
			->get();

		$resellerProfit = 0;
		foreach ($profitOrders as $pOrder) {
			$resellerProfit += $this->computeOrderProfit($pOrder);
		}
		$resellerProfit = round($resellerProfit, 2);

		$summary = [
			'total_order'          => $orderStats->total_order          ?? 0,
			'total_amount'         => $orderStats->total_amount         ?? 0,
			'total_paid_amount'    => $orderStats->total_paid_amount    ?? 0,
			'total_due_amount'     => $orderStats->total_due_amount     ?? 0,
			'total_return_amount'  => $returnStats->total_return_amount ?? 0,
			'total_return'         => $returnStats->total_return        ?? 0,
			'total_payment_amount' => $totalPaymentAmount,
			'total_profit'         => $resellerProfit,
			'reseller_profit'      => $resellerProfit,
			'azan_profit'          => $azanProfit,
		];

		return $summary;
	}

	private function prepareBalanceData(Request $request, int $id): array
	{
		$dates = $this->parseReportDates($request);
		$report_type = $request->get('report_type', 'all');
		$showing_type = $request->get('showing_type', 'page_wise');

		$per_page = (int) $request->get('per_page', 20);
		$per_page = in_array($per_page, [10, 20, 50, 100], true) ? $per_page : 20;
		if ($showing_type == 'all_order') {
			$per_page = 1000000;
		}

		$return_without_order_id = ProductReturn::with('product_return_item')
			->where('reseller_id', $id)
			->whereNull('order_id')
			->when($dates['b_start_date'], fn ($q) => $q->where('return_date', '>=', $dates['b_start_date']))
			->when($dates['b_end_date'], fn ($q) => $q->where('return_date', '<=', $dates['b_end_date']))
			->get();

		$payment_without_order_id = ResellerPayment::where('reseller_id', $id)
			->whereNull('sales_id')
			->when($dates['b_start_date'], fn ($q) => $q->where('date', '>=', $dates['b_start_date']))
			->when($dates['b_end_date'], fn ($q) => $q->where('date', '<=', $dates['b_end_date']))
			->get();

		$opening_balance = 0;
		if ($dates['b_start_date']) {
			$previous_orders = ProductOrder::where('reseller_id', $id)
				->with(['product_returns', 'reseller_payments'])
				->where('order_date', '<', $dates['b_start_date'])
				->where('order_status', '!=', 0)
				->get();

			$previous_orders->each(function ($item) {
				if ($item->product_returns->isNotEmpty()) {
					$firstReturn = $item->product_returns->first();
					$firstReturn->order_return_amount = $item->product_returns->sum('total_amount');
					$item->setRelation('product_return', $firstReturn);
				} else {
					$item->setRelation('product_return', null);
				}
			});

			foreach ($previous_orders as $item) {
				$order_return_amount = 0;
				if ($item->product_return) {
					$order_return_amount = $item->product_return->order_return_amount;
				}
				$item_order_amount = $item->grand_total + $order_return_amount;
				$net_order_cost = intval($item_order_amount - $order_return_amount);
				$orderDate = $item->order_date ? date('Y-m-d', strtotime($item->order_date)) : ($item->created_at ? $item->created_at->format('Y-m-d') : null);
				$profit = ($orderDate && $orderDate >= '2026-08-12')
					? ((($item->customer_sub_total + $item->customer_shipping_charge) - ($item->total_amount + $item->shipping_charge)) - $item->reseller_package_price)
					: 0;
				$reseller_paid_amount = $item->reseller_payments->sum('amount');
				$opening_balance += ($profit - $reseller_paid_amount);
			}

			$opening_balance += ProductReturn::where('reseller_id', $id)
				->whereNull('order_id')
				->where('return_date', '<', $dates['b_start_date'])
				->sum('total_amount');

			$opening_balance -= ResellerPayment::where('reseller_id', $id)
				->whereNull('sales_id')
				->where('date', '<', $dates['b_start_date'])
				->sum('amount');
		}

		$balanceBaseQuery = ProductOrder::where('reseller_id', $id)
			->withFilters($dates['b_start_date'], $dates['b_end_date'], null, null, null, null, null)
			->where('order_status', '!=', 0)
			->when($report_type !== '' && $report_type !== 'all', fn ($q) => $q->where('payment_status', $report_type));

		$allBalanceTotalsRow = (clone $balanceBaseQuery)->selectRaw('
			COUNT(*) as total_count,
			COALESCE(SUM(total_qty), 0) as total_qty,
			COALESCE(SUM(total_amount), 0) as reseller_sub_total,
			COALESCE(SUM(shipping_charge), 0) as reseller_shipping_charge,
			COALESCE(SUM(order_discount), 0) as reseller_order_discount,
			COALESCE(SUM(total_amount + shipping_charge), 0) as reseller_grand_total,
			COALESCE(SUM(reseller_package_price), 0) as reseller_packet_price,
			COALESCE(SUM(paid), 0) as reseller_paid,
			COALESCE(SUM(due), 0) as reseller_due,
			COALESCE(SUM(customer_sub_total), 0) as customer_sub_total,
			COALESCE(SUM(customer_shipping_charge), 0) as customer_shipping_charge,
			COALESCE(SUM(reseller_discount), 0) as customer_order_discount,
			COALESCE(SUM(customer_total_price), 0) as customer_total,
			COALESCE(SUM(customer_paid), 0) as customer_paid,
			COALESCE(SUM(customer_due), 0) as customer_due
		')->first();

		$profitOrders = (clone $balanceBaseQuery)
			->where('delivary_method', 1)
			->whereNull('adjusted_at')
			->with(['resellerPaymentReceives'])
			->get();

		$totalProfit = 0;
		foreach ($profitOrders as $pOrder) {
			$totalProfit += $this->computeOrderProfit($pOrder);
		}

		$totalCost = ProductOrderItem::whereIn(
			'product_order_id',
			(clone $balanceBaseQuery)->select('id')
		)->selectRaw('COALESCE(SUM(cost_price * quantity), 0) as total_cost')->value('total_cost') ?? 0;
		$allBalanceAzanProfit = round(($allBalanceTotalsRow->reseller_sub_total ?? 0) - $totalCost, 2);

		$orderIdsSubQuery = (clone $balanceBaseQuery)->select('id');
		$totalResellerPayout = ResellerPayment::whereIn('sales_id', $orderIdsSubQuery)->sum('amount');
		$totalBalance = ($opening_balance ?? 0) + $totalProfit - $totalResellerPayout;

		$all_balance_totals = [
			'total_count'              => $allBalanceTotalsRow->total_count ?? 0,
			'total_qty'                => $allBalanceTotalsRow->total_qty ?? 0,
			'reseller_sub_total'       => $allBalanceTotalsRow->reseller_sub_total ?? 0,
			'reseller_shipping_charge' => $allBalanceTotalsRow->reseller_shipping_charge ?? 0,
			'reseller_order_discount'  => $allBalanceTotalsRow->reseller_order_discount ?? 0,
			'reseller_grand_total'     => $allBalanceTotalsRow->reseller_grand_total ?? 0,
			'reseller_packet_price'    => $allBalanceTotalsRow->reseller_packet_price ?? 0,
			'reseller_paid'            => $allBalanceTotalsRow->reseller_paid ?? 0,
			'reseller_due'             => $allBalanceTotalsRow->reseller_due ?? 0,
			'customer_sub_total'       => $allBalanceTotalsRow->customer_sub_total ?? 0,
			'customer_shipping_charge' => $allBalanceTotalsRow->customer_shipping_charge ?? 0,
			'customer_order_discount'  => $allBalanceTotalsRow->customer_order_discount ?? 0,
			'customer_total'           => $allBalanceTotalsRow->customer_total ?? 0,
			'customer_paid'            => $allBalanceTotalsRow->customer_paid ?? 0,
			'customer_due'             => $allBalanceTotalsRow->customer_due ?? 0,
			'profit'                   => $totalProfit,
			'azan_profit'              => $allBalanceAzanProfit,
			'reseller_payout'          => $totalResellerPayout,
			'balance'                  => $totalBalance,
			'opening_balance'          => $opening_balance,
		];

		$sales_all = (clone $balanceBaseQuery)
			->with(['warehouse', 'user', 'customer', 'product_returns', 'customer_payments', 'reseller_payments', 'resellerPaymentReceives', 'order_items'])
			->orderByDesc('id')
			->paginate($per_page)
			->appends($request->query());

		$this->mapSalesAllRelations($sales_all->getCollection());
		$sales_all->getCollection()->each(function ($item) {
			$item->computed_profit = $this->computeOrderProfit($item);
			$item->computed_azan_profit = $this->computeOrderAzanProfit($item);
		});

		return [
			'sales_all'                    => $sales_all,
			'return_without_order_id'      => $return_without_order_id,
			'payment_without_order_id'     => $payment_without_order_id,
			'opening_balance'              => $opening_balance,
			'total_return_without_order_id' => $return_without_order_id->sum('total_amount'),
			'total_payment_without_order_id' => $payment_without_order_id->sum('amount'),
			'all_balance_totals'           => $all_balance_totals,
		];
	}

	private function prepareSalesData(Request $request, int $id): array
	{
		$dates = $this->parseReportDates($request);
		$per_page = (int) $request->get('sales_per_page', 20);
		$per_page = in_array($per_page, [10, 20, 50, 100], true) ? $per_page : 20;

		$warehouse = Warehouse::where('status', 1)->orderByDesc('id')->get();

		$salesBaseQuery = ProductOrder::where('reseller_id', $id)
			->withFilters($dates['s_start_date'], $dates['s_end_date'], $dates['s_warehouse_id'], null, null, null, null)
			->when($request->sales_search, function ($query, $search) {
				$search = trim($search);
				$orderId = null;
				if (preg_match('/^ORD-.*-(\d+)$/i', $search, $matches)) {
					$orderId = (int) ltrim($matches[1], '0');
				}
				$statusMap = [
					'due' => 0,
					'paid' => 1,
					'partial' => 2,
				];

				$query->where(function ($query) use ($search, $orderId, $statusMap) {
					$query->where('id', 'like', "%{$search}%")
						->orWhere('order_date', 'like', "%{$search}%")
						->orWhereHas('warehouse', fn ($warehouse) =>
							$warehouse->where('name', 'like', "%{$search}%")
						);

					if ($orderId) {
						$query->orWhere('id', $orderId);
					}

					$normalizedStatus = strtolower($search);
					if (array_key_exists($normalizedStatus, $statusMap)) {
						$query->orWhere('payment_status', $statusMap[$normalizedStatus]);
					}
				});
			})
			->where('order_status', '!=', 0);

		$allSalesTotalsRow = (clone $salesBaseQuery)->selectRaw('
			COUNT(*) as total_count,
			COALESCE(SUM(total_qty), 0) as total_qty,
			COALESCE(SUM(total_amount), 0) as reseller_sub_total,
			COALESCE(SUM(shipping_charge), 0) as reseller_shipping_charge,
			COALESCE(SUM(order_discount), 0) as reseller_order_discount,
			COALESCE(SUM(total_amount + shipping_charge), 0) as reseller_grand_total,
			COALESCE(SUM(reseller_package_price), 0) as reseller_packet_price,
			COALESCE(SUM(paid), 0) as reseller_paid,
			COALESCE(SUM(due), 0) as reseller_due,
			COALESCE(SUM(customer_sub_total), 0) as customer_sub_total,
			COALESCE(SUM(customer_shipping_charge), 0) as customer_shipping_charge,
			COALESCE(SUM(reseller_discount), 0) as customer_order_discount,
			COALESCE(SUM(customer_total_price), 0) as customer_total,
			COALESCE(SUM(customer_paid), 0) as customer_paid,
			COALESCE(SUM(customer_due), 0) as customer_due
		')->first();

		$profitOrders = (clone $salesBaseQuery)
			->where('delivary_method', 1)
			->whereNull('adjusted_at')
			->with(['resellerPaymentReceives'])
			->get();

		$totalProfit = 0;
		foreach ($profitOrders as $pOrder) {
			$totalProfit += $this->computeOrderProfit($pOrder);
		}

		$totalCost = ProductOrderItem::whereIn(
			'product_order_id',
			(clone $salesBaseQuery)->select('id')
		)->selectRaw('COALESCE(SUM(cost_price * quantity), 0) as total_cost')->value('total_cost') ?? 0;
		$allSalesAzanProfit = round(($allSalesTotalsRow->reseller_sub_total ?? 0) - $totalCost, 2);

		$all_sales_totals = [
			'total_count'              => $allSalesTotalsRow->total_count ?? 0,
			'total_qty'                => $allSalesTotalsRow->total_qty ?? 0,
			'reseller_sub_total'       => $allSalesTotalsRow->reseller_sub_total ?? 0,
			'reseller_shipping_charge' => $allSalesTotalsRow->reseller_shipping_charge ?? 0,
			'reseller_order_discount'  => $allSalesTotalsRow->reseller_order_discount ?? 0,
			'reseller_grand_total'     => $allSalesTotalsRow->reseller_grand_total ?? 0,
			'reseller_packet_price'    => $allSalesTotalsRow->reseller_packet_price ?? 0,
			'reseller_paid'            => $allSalesTotalsRow->reseller_paid ?? 0,
			'reseller_due'             => $allSalesTotalsRow->reseller_due ?? 0,
			'customer_sub_total'       => $allSalesTotalsRow->customer_sub_total ?? 0,
			'customer_shipping_charge' => $allSalesTotalsRow->customer_shipping_charge ?? 0,
			'customer_order_discount'  => $allSalesTotalsRow->customer_order_discount ?? 0,
			'customer_total'           => $allSalesTotalsRow->customer_total ?? 0,
			'customer_paid'            => $allSalesTotalsRow->customer_paid ?? 0,
			'customer_due'             => $allSalesTotalsRow->customer_due ?? 0,
			'profit'                   => $totalProfit,
			'azan_profit'              => $allSalesAzanProfit,
		];

		$sales = (clone $salesBaseQuery)
			->with(['warehouse', 'user', 'customer', 'resellerPaymentReceives', 'order_items'])
			->orderByDesc('id')
			->paginate($per_page, ['*'], 'sales_page')
			->appends($request->query());

		$sales->getCollection()->each(function ($item) {
			$item->computed_profit = $this->computeOrderProfit($item);
			$item->computed_azan_profit = $this->computeOrderAzanProfit($item);
		});

		return [
			'warehouse'        => $warehouse,
			'sales'            => $sales,
			'all_sales_totals' => $all_sales_totals,
		];
	}

	private function prepareReturnData(Request $request, int $id): array
	{
		$dates = $this->parseReportDates($request);
		$per_page = $request->get('per_page') ?? 100;

		$warehouse = Warehouse::where('status', 1)->orderByDesc('id')->get();

		$returns = ProductReturn::where('reseller_id', $id)
			->with(['order', 'warehouse'])
			->when($dates['r_start_date'], fn ($q) => $q->where('return_date', '>=', $dates['r_start_date']))
			->when($dates['r_end_date'], fn ($q) => $q->where('return_date', '<=', $dates['r_end_date']))
			->when($dates['r_warehouse_id'], fn ($q) => $q->where('warehouse_id', $dates['r_warehouse_id']))
			->orderByDesc('id')
			->paginate($per_page, ['*'], 'returns_page')
			->appends($request->query());

		return [
			'warehouse' => $warehouse,
			'returns'   => $returns,
		];
	}

	private function preparePaymentsData(Request $request, int $id): array
	{
		$dates = $this->parseReportDates($request);
		$per_page = $request->get('per_page') ?? 100;
		$startDate = $dates['p_start_date'] ?? $dates['b_start_date'];
		$endDate = $dates['p_end_date'] ?? $dates['b_end_date'];

		$payments = ResellerPaymentHistory::with('customerPayments.order.warehouse')
			->where('reseller_id', $id)
			->when($startDate, fn ($q) => $q->where('date', '>=', $startDate))
			->when($endDate, fn ($q) => $q->where('date', '<=', $endDate))
			->orderByDesc('id')
			->paginate($per_page, ['*'], 'payments_page')
			->appends($request->query());

		return [
			'payments' => $payments,
		];
	}

	private function computeOrderEarnedProfit(ProductOrder $order): float
	{
		if ($order->adjusted_at !== null && $order->relationLoaded('reseller_payments') && $order->reseller_payments->isNotEmpty()) {
			return round((float) $order->reseller_payments->sum(fn ($p) => $p->profit_amount ?? $p->amount), 2);
		}

		return $this->computeOrderProfit($order);
	}

	private function formatOrderReference(ProductOrder $order): string
	{
		$idStr = (string) $order->id;
		$pad = strlen($idStr) < 7 ? substr('000000', 0, (int) floor(7 - strlen($idStr))) : '';
		$datePart = $order->order_date
			? date('Ymd', strtotime($order->order_date))
			: ($order->created_at ? $order->created_at->format('Ymd') : date('Ymd'));

		return 'ORD-' . $datePart . '-' . $pad . $idStr;
	}

	private function prepareReportData(Request $request, int $id): array
	{
		$dates = $this->parseReportDates($request);
		$startDate = $dates['stmt_start_date'];
		$endDate = $dates['stmt_end_date'];
		$warehouseId = $dates['stmt_warehouse_id'];

		$warehouse = Warehouse::where('status', 1)->orderByDesc('id')->get();

		// 1. Calculate Opening Balance (transactions strictly before $startDate)
		$openingBalance = 0.0;
		if ($startDate) {
			$prevOrders = ProductOrder::where('reseller_id', $id)
				->where('order_status', '!=', 0)
				->where('order_date', '<', $startDate)
				->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
				->with(['resellerPaymentReceives', 'reseller_payments'])
				->get();

			foreach ($prevOrders as $pOrder) {
				$openingBalance += $this->computeOrderEarnedProfit($pOrder);
			}

			$openingBalance += (float) ProductReturn::where('reseller_id', $id)
				->whereNull('order_id')
				->where('return_date', '<', $startDate)
				->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
				->sum('total_amount');

			$prevPaymentouts = ResellerPaymentout::with(['payments.order'])
				->where('reseller_id', $id)
				->where('date', '<', $startDate)
				->when($warehouseId, function ($q) use ($warehouseId) {
					$q->whereHas('payments.order', fn ($oq) => $oq->where('warehouse_id', $warehouseId));
				})
				->get();

			foreach ($prevPaymentouts as $prevPo) {
				if ($prevPo->payments->isNotEmpty()) {
					$matchedPrevPayments = $warehouseId
						? $prevPo->payments->filter(fn ($p) => (int) ($p->order?->warehouse_id) === (int) $warehouseId)
						: $prevPo->payments;
					$openingBalance -= (float) $matchedPrevPayments->sum('amount');
				} elseif (! $warehouseId) {
					$openingBalance -= (float) $prevPo->amount;
				}
			}

			$openingBalance -= (float) ResellerPayment::where('reseller_id', $id)
				->whereNull('reseller_paymentout_id')
				->where('date', '<', $startDate)
				->when($warehouseId, function ($q) use ($warehouseId) {
					$q->whereHas('order', fn ($oq) => $oq->where('warehouse_id', $warehouseId));
				})
				->sum('amount');

			$openingBalance = round($openingBalance, 2);
		}

		// 2. Collect period transactions
		$events = [];

		$orders = ProductOrder::where('reseller_id', $id)
			->where('order_status', '!=', 0)
			->withFilters($startDate, $endDate, $warehouseId, null, null, null, null)
			->with(['warehouse', 'customer', 'resellerPaymentReceives', 'reseller_payments'])
			->orderBy('order_date', 'asc')
			->orderBy('id', 'asc')
			->get();

		foreach ($orders as $order) {
			$profit = round($this->computeOrderEarnedProfit($order), 2);
			$valDateRaw = $order->order_date ?: ($order->created_at ? $order->created_at->format('Y-m-d') : date('Y-m-d'));
			$txDateRaw = $order->created_at ? $order->created_at->format('Y-m-d') : $valDateRaw;
			$orderRef = $this->formatOrderReference($order);
			$isCustomerDest = (int) $order->delivary_method === 1;
			$destination = $isCustomerDest ? 'Customer' : 'Reseller';

			$resellerAmount = $isCustomerDest
				? round((float) ($order->customer_total_price ?? 0), 2)
				: 0.0;
			$azanAmount = round(
				(float) ($order->total_amount ?? 0)
				+ (float) ($order->shipping_charge ?? 0)
				- (float) ($order->order_discount ?? 0)
				+ (float) ($order->reseller_package_price ?? 0),
				2
			);

			$events[] = [
				'sort_date'        => date('Y-m-d', strtotime($valDateRaw)),
				'sort_priority'    => 1,
				'sort_id'          => $order->id,
				'row_type'         => 'order',
				'value_date'       => date('d M Y', strtotime($valDateRaw)),
				'transaction_date' => date('d M Y', strtotime($txDateRaw)),
				'branch'           => $order->warehouse?->name ?? '-',
				'destination'      => $destination,
				'description'      => $orderRef,
				'order_id'         => $order->id,
				'paymentout_id'    => null,
				'adjusted_orders'  => [],
				'reseller_amount'  => $resellerAmount,
				'azan_amount'      => $azanAmount,
				'profit_amount'    => $profit,
				'dr_amount'        => $profit < 0 ? abs($profit) : null,
				'cr_amount'        => $profit >= 0 ? $profit : null,
				'signed_delta'     => $profit,
			];
		}

		// Standalone returns (without order_id)
		$standaloneReturns = ProductReturn::with('warehouse')
			->where('reseller_id', $id)
			->whereNull('order_id')
			->when($startDate, fn ($q) => $q->where('return_date', '>=', $startDate))
			->when($endDate, fn ($q) => $q->where('return_date', '<=', $endDate))
			->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
			->orderBy('return_date', 'asc')
			->orderBy('id', 'asc')
			->get();

		foreach ($standaloneReturns as $ret) {
			$amt = round((float) $ret->total_amount, 2);
			$valDateRaw = $ret->return_date ?: ($ret->created_at ? $ret->created_at->format('Y-m-d') : date('Y-m-d'));
			$txDateRaw = $ret->created_at ? $ret->created_at->format('Y-m-d') : $valDateRaw;
			$retRef = $ret->reference_no ?: ('RET-' . str_pad((string) $ret->id, 6, '0', STR_PAD_LEFT));

			$events[] = [
				'sort_date'        => date('Y-m-d', strtotime($valDateRaw)),
				'sort_priority'    => 2,
				'sort_id'          => $ret->id,
				'row_type'         => 'return',
				'value_date'       => date('d M Y', strtotime($valDateRaw)),
				'transaction_date' => date('d M Y', strtotime($txDateRaw)),
				'branch'           => $ret->warehouse?->name ?? '-',
				'destination'      => '-',
				'description'      => $retRef,
				'order_id'         => null,
				'paymentout_id'    => null,
				'adjusted_orders'  => [],
				'reseller_amount'  => null,
				'azan_amount'      => null,
				'profit_amount'    => null,
				'dr_amount'        => $amt < 0 ? abs($amt) : null,
				'cr_amount'        => $amt >= 0 ? $amt : null,
				'signed_delta'     => $amt,
			];
		}

		// Reseller Payment Outs (Dr) — one row per Payment Out transaction
		$paymentouts = ResellerPaymentout::with(['payments.order.warehouse'])
			->where('reseller_id', $id)
			->when($startDate, fn ($q) => $q->where('date', '>=', $startDate))
			->when($endDate, fn ($q) => $q->where('date', '<=', $endDate))
			->when($warehouseId, function ($q) use ($warehouseId) {
				$q->whereHas('payments.order', fn ($oq) => $oq->where('warehouse_id', $warehouseId));
			})
			->orderBy('date', 'asc')
			->orderBy('id', 'asc')
			->get();

		foreach ($paymentouts as $paymentout) {
			$matchedPayments = $warehouseId
				? $paymentout->payments->filter(fn ($p) => (int) ($p->order?->warehouse_id) === (int) $warehouseId)
				: $paymentout->payments;

			$amt = $paymentout->payments->isNotEmpty()
				? round((float) $matchedPayments->sum('amount'), 2)
				: round((float) $paymentout->amount, 2);

			$valDateRaw = $paymentout->date ?: ($paymentout->created_at ? $paymentout->created_at->format('Y-m-d') : date('Y-m-d'));
			$txDateRaw = $paymentout->created_at ? $paymentout->created_at->format('Y-m-d') : $valDateRaw;

			$branches = $matchedPayments
				->map(fn ($p) => $p->order?->warehouse?->name)
				->filter()
				->unique()
				->values();
			$branchLabel = $branches->isNotEmpty() ? $branches->implode(', ') : '-';

			$txIdLabel = trim((string) ($paymentout->payment_number ?? ''));
			if ($txIdLabel === '') {
				$txIdLabel = 'PO-' . str_pad((string) $paymentout->id, 6, '0', STR_PAD_LEFT);
			}

			$adjustedOrders = $matchedPayments
				->filter(fn ($p) => (float) ($p->adjustment_amount ?? 0) > 0 || in_array($p->row_type, ['full_adjustment', 'partial_adjustment'], true))
				->map(function ($p) {
					$ord = $p->order;
					$ref = $ord
						? $this->formatOrderReference($ord)
						: ('ORD-' . str_pad((string) $p->sales_id, 7, '0', STR_PAD_LEFT));
					return [
						'order_id' => $p->sales_id,
						'ref'      => $ref,
					];
				})
				->unique('order_id')
				->values()
				->all();

			$events[] = [
				'sort_date'        => date('Y-m-d', strtotime($valDateRaw)),
				'sort_priority'    => 3,
				'sort_id'          => $paymentout->id,
				'row_type'         => 'paymentout',
				'value_date'       => date('d M Y', strtotime($valDateRaw)),
				'transaction_date' => date('d M Y', strtotime($txDateRaw)),
				'branch'           => $branchLabel,
				'destination'      => '-',
				'description'      => $txIdLabel,
				'order_id'         => null,
				'paymentout_id'    => $paymentout->id,
				'adjusted_orders'  => $adjustedOrders,
				'reseller_amount'  => null,
				'azan_amount'      => null,
				'profit_amount'    => null,
				'dr_amount'        => $amt >= 0 ? $amt : null,
				'cr_amount'        => $amt < 0 ? abs($amt) : null,
				'signed_delta'     => -$amt,
			];
		}

		// Legacy standalone ResellerPayment rows without reseller_paymentout_id (if any)
		$orphanPayouts = ResellerPayment::with(['order.warehouse'])
			->where('reseller_id', $id)
			->whereNull('reseller_paymentout_id')
			->when($startDate, fn ($q) => $q->where('date', '>=', $startDate))
			->when($endDate, fn ($q) => $q->where('date', '<=', $endDate))
			->when($warehouseId, function ($q) use ($warehouseId) {
				$q->whereHas('order', fn ($oq) => $oq->where('warehouse_id', $warehouseId));
			})
			->orderBy('date', 'asc')
			->orderBy('id', 'asc')
			->get();

		foreach ($orphanPayouts as $payout) {
			$amt = round((float) $payout->amount, 2);
			$valDateRaw = $payout->date ?: ($payout->created_at ? $payout->created_at->format('Y-m-d') : date('Y-m-d'));
			$txDateRaw = $payout->created_at ? $payout->created_at->format('Y-m-d') : $valDateRaw;
			$payRef = $payout->reference_no ?: ('PAY-' . str_pad((string) $payout->id, 6, '0', STR_PAD_LEFT));

			$events[] = [
				'sort_date'        => date('Y-m-d', strtotime($valDateRaw)),
				'sort_priority'    => 3,
				'sort_id'          => $payout->id,
				'row_type'         => 'orphan_payment',
				'value_date'       => date('d M Y', strtotime($valDateRaw)),
				'transaction_date' => date('d M Y', strtotime($txDateRaw)),
				'branch'           => $payout->order?->warehouse?->name ?? '-',
				'destination'      => $payout->order ? ((int) $payout->order->delivary_method === 1 ? 'Customer' : 'Reseller') : '-',
				'description'      => $payRef,
				'order_id'         => $payout->sales_id,
				'paymentout_id'    => null,
				'adjusted_orders'  => [],
				'reseller_amount'  => null,
				'azan_amount'      => null,
				'profit_amount'    => null,
				'dr_amount'        => $amt >= 0 ? $amt : null,
				'cr_amount'        => $amt < 0 ? abs($amt) : null,
				'signed_delta'     => -$amt,
			];
		}

		// 3. Sort chronologically (Oldest -> Newest) to compute running balance
		usort($events, function (array $a, array $b) {
			if ($a['sort_date'] !== $b['sort_date']) {
				return strcmp($a['sort_date'], $b['sort_date']);
			}
			if ($a['sort_priority'] !== $b['sort_priority']) {
				return $a['sort_priority'] <=> $b['sort_priority'];
			}
			return $a['sort_id'] <=> $b['sort_id'];
		});

		$runningBalance = $openingBalance;
		foreach ($events as &$event) {
			$runningBalance = round($runningBalance + $event['signed_delta'], 2);
			$event['balance'] = $runningBalance;
		}
		unset($event);

		$closingBalance = $runningBalance;

		// 4. Reverse to Newest -> Oldest (so top row has Closing Balance, matching attached screenshot)
		$statementRows = array_reverse($events);

		return [
			'warehouse'                 => $warehouse,
			'statement_opening_balance' => $openingBalance,
			'statement_closing_balance' => $closingBalance,
			'statement_rows'            => $statementRows,
		];
	}
	private function prepareResellerReportData(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);
		$summary = $this->buildSummary($id);

		return compact('reseller', 'summary');
	}

	private function mapSalesAllRelations($items)
	{
		$items->each(function ($item) {
			if ($item->product_returns->isNotEmpty()) {
				$firstReturn = $item->product_returns->first();
				$firstReturn->order_return_amount = $item->product_returns->sum('total_amount');
				$item->setRelation('product_return', $firstReturn);
			} else {
				$item->setRelation('product_return', null);
			}

			if ($item->customer_payments->isNotEmpty()) {
				$firstPayment = $item->customer_payments->first();
				$firstPayment->order_payment_amount = $item->customer_payments->sum('amount');
				$item->setRelation('customer_payment', $firstPayment);
			} else {
				$item->setRelation('customer_payment', null);
			}
		});

		return $items;
	}

	private function getResellerExportData(Request $request, $id): array
	{
		$reseller = Reseller::findOrFail($id);

		$s_warehouse_id = $request->s_warehouse_id ?? $request->warehouse_id;
		$s_start_date = $request->s_start_date ?? $request->start_date;
		$s_end_date = $request->s_end_date ?? $request->end_date;

		$r_warehouse_id = $request->r_warehouse_id ?? $request->warehouse;
		$r_start_date = $request->r_start_date ?? $request->start_date;
		$r_end_date = $request->r_end_date ?? $request->end_date;

		$b_start_date = $request->b_start_date ?? $request->pay_start_date ?? $request->start_date;
		$b_end_date = $request->b_end_date ?? $request->pay_end_date ?? $request->end_date;

		$sales = ProductOrder::where('reseller_id', $id)
			->with(['warehouse', 'user', 'customer', 'resellerPaymentReceives', 'order_items'])
			->withFilters($s_start_date, $s_end_date, $s_warehouse_id, null, null, null, null)
			->when($request->sales_search, function ($query, $search) {
				$search = trim($search);
				$orderId = null;
				if (preg_match('/^ORD-.*-(\d+)$/i', $search, $matches)) {
					$orderId = (int) ltrim($matches[1], '0');
				}
				$statusMap = [
					'due' => 0,
					'paid' => 1,
					'partial' => 2,
				];

				$query->where(function ($query) use ($search, $orderId, $statusMap) {
					$query->where('id', 'like', "%{$search}%")
						->orWhere('order_date', 'like', "%{$search}%")
						->orWhereHas('warehouse', fn ($warehouse) =>
							$warehouse->where('name', 'like', "%{$search}%")
						);

					if ($orderId) {
						$query->orWhere('id', $orderId);
					}

					$normalizedStatus = strtolower($search);
					if (array_key_exists($normalizedStatus, $statusMap)) {
						$query->orWhere('payment_status', $statusMap[$normalizedStatus]);
					}
				});
			})
			->where('order_status', '!=', 0)
			->orderByDesc('id')
			->get();

		$sales->each(function ($item) {
			$item->computed_profit = $this->computeOrderProfit($item);
			$item->computed_azan_profit = $this->computeOrderAzanProfit($item);
		});

		$returns = ProductReturn::where('reseller_id', $id)
			->with(['order', 'warehouse'])
			->when($r_start_date, fn ($q) => $q->where('return_date', '>=', $r_start_date))
			->when($r_end_date, fn ($q) => $q->where('return_date', '<=', $r_end_date))
			->when($r_warehouse_id, fn ($q) => $q->where('warehouse_id', $r_warehouse_id))
			->orderByDesc('id')
			->get();

		$return_without_order_id = ProductReturn::with('product_return_item')
			->where('reseller_id', $id)
			->whereNull('order_id')
			->when($b_start_date, fn ($q) => $q->where('return_date', '>=', $b_start_date))
			->when($b_end_date, fn ($q) => $q->where('return_date', '<=', $b_end_date))
			->get();

		$payment_without_order_id = ResellerPayment::where('reseller_id', $id)
			->whereNull('sales_id')
			->when($b_start_date, fn ($q) => $q->where('date', '>=', $b_start_date))
			->when($b_end_date, fn ($q) => $q->where('date', '<=', $b_end_date))
			->get();

		$report_type = $request->report_type;
		$sales_all = ProductOrder::where('reseller_id', $id)
			->with(['warehouse', 'user', 'customer', 'product_returns', 'customer_payments', 'reseller_payments', 'resellerPaymentReceives', 'order_items'])
			->withFilters($b_start_date, $b_end_date, null, null, null, null, null)
			->where('order_status', '!=', 0)
			->when($report_type !== '' && $report_type !== null && $report_type !== 'all', fn ($q) => $q->where('payment_status', $report_type))
			->orderByDesc('id')
			->get();

		$this->mapSalesAllRelations($sales_all);
		$sales_all->each(function ($item) {
			$item->computed_profit = $this->computeOrderProfit($item);
			$item->computed_azan_profit = $this->computeOrderAzanProfit($item);
		});

		$opening_balance = 0;
		if ($b_start_date) {
			$previous_orders = ProductOrder::where('reseller_id', $id)
				->with(['product_returns', 'reseller_payments'])
				->where('order_date', '<', $b_start_date)
				->where('order_status', '!=', 0)
				->get();

			$previous_orders->each(function ($item) {
				if ($item->product_returns->isNotEmpty()) {
					$firstReturn = $item->product_returns->first();
					$firstReturn->order_return_amount = $item->product_returns->sum('total_amount');
					$item->setRelation('product_return', $firstReturn);
				} else {
					$item->setRelation('product_return', null);
				}
			});

			foreach ($previous_orders as $item) {
				$order_return_amount = 0;
				if ($item->product_return) {
					$order_return_amount = $item->product_return->order_return_amount;
				}
				$profit = (($item->customer_sub_total + $item->customer_shipping_charge) - ($item->total_amount + $item->shipping_charge)) - $item->reseller_package_price;
				$reseller_paid_amount = $item->reseller_payments->sum('amount');
				$opening_balance += ($profit - $reseller_paid_amount);
			}

			$opening_balance += ProductReturn::where('reseller_id', $id)
				->whereNull('order_id')
				->where('return_date', '<', $b_start_date)
				->sum('total_amount');

			$opening_balance -= ResellerPayment::where('reseller_id', $id)
				->whereNull('sales_id')
				->where('date', '<', $b_start_date)
				->sum('amount');
		}

		return [
			'reseller' => $reseller,
			'sales' => $sales,
			'return' => $returns,
			'customer_payment' => $sales_all,
			'return_without_order_id' => $return_without_order_id,
			'payment_without_order_id' => $payment_without_order_id,
			'opening_balance' => $opening_balance,
			'total_return_without_order_id' => $return_without_order_id->sum('total_amount'),
			'total_payment_without_order_id' => $payment_without_order_id->sum('amount'),
			'start_date' => $request->start_date ?? $request->s_start_date ?? $request->b_start_date,
			'end_date' => $request->end_date ?? $request->s_end_date ?? $request->b_end_date,
		];
	}

    public function getDistrict(Request $request)
    {
        if ($request->ajax()) {
            $division_id = $request->division_id;

            $data['districts'] = District::where('division_id', $division_id)->get();
            return response()->json($data);
        }
    }
    public function getallDistrict(Request $request)
    {
        if ($request->ajax()) {
            $data['districts'] = District::where('status', 1)->get();
            return response()->json($data);
        }
    }

    public function getArea(Request $request)
    {
        if ($request->ajax()) {
            $district_id = $request->district_id;

            $data['area'] = Area::where('district_id', $district_id)->get();
            return response()->json($data);
        }
    }


    public function storeFromSale(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
            'address' => 'required',
            'district_id' => 'required',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        $created_customer = Reseller::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        // return response()->json($created_customer->id);
        $customers = Reseller::orderBy('id', 'DESC')->get();
        $customer_id = $created_customer->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromSale(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Reseller::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function updateStoreFromSale(Request $request)
    {
        // return $request->all();
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            // 'company' => $request->company,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // $customer->save();


        $customer = Reseller::find($request->id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $request->id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $request->id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }
        $customers = Reseller::where('status', 1)->get();
        $customer_id = $request->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function storeFromPos(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make('12345'),
        ];

        $created_customer = Reseller::create($customerData);
        $customer_id = $created_customer->id;
        $created_customer->customer_address()->create($customer_details);

        $customers = Reseller::orderBy('id', 'DESC')->get();

        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromPos(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Reseller::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function salesPDF(Request $request, $id)
    {
        $data = $this->getResellerExportData($request, $id);
        $data['start_date'] = $request->s_start_date;
        $data['end_date'] = $request->s_end_date;
        $pdf = PDF::loadView('admin.pages.people.reseller.salesPDF', compact('data'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Reseller-Sales-Report.pdf');
    }

    public function salesXLXS(Request $request, $id)
    {
        $data = $this->getResellerExportData($request, $id);
        $data['start_date'] = $request->s_start_date;
        $data['end_date'] = $request->s_end_date;
        $exl = Excel::download(
            new ResellerSalesReportExport($data),
            'Reseller-Sales-Report.xlsx'
        );
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        return $exl;
    }

    public function returnPDF(Request $request, $id)
    {
        $data = $this->getResellerExportData($request, $id);
        $data['start_date'] = $request->r_start_date;
        $data['end_date'] = $request->r_end_date;
        $pdf = PDF::loadView('admin.pages.people.reseller.returnPDF', compact('data'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Reseller-Return-Report.pdf');
    }

    public function returnXLXS(Request $request, $id)
    {
        $data = $this->getResellerExportData($request, $id);
        $data['start_date'] = $request->r_start_date;
        $data['end_date'] = $request->r_end_date;
        $exl = Excel::download(
            new ResellerReturnReportExport($data),
            'Reseller-Return-Report.xlsx'
        );
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        return $exl;
    }

    public function balancePDF(Request $request, $id)
    {
        $data = $this->getResellerExportData($request, $id);
        $data['start_date'] = $request->b_start_date;
        $data['end_date'] = $request->b_end_date;
        $pdf = PDF::loadView('admin.pages.people.reseller.balancePDF', compact('data'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Reseller-Balance-Report.pdf');
    }

    public function balanceXLXS(Request $request, $id)
    {
        $data = $this->getResellerExportData($request, $id);
        $data['start_date'] = $request->b_start_date;
        $data['end_date'] = $request->b_end_date;
        $exl = Excel::download(new ResellerBalanceReportExport($data), 'Reseller-Balance-Report.xlsx');
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        return $exl;
    }

    public function statementPDF(Request $request, $id)
    {
        $reseller = Reseller::with('resellerStores')->findOrFail($id);
        $reportData = $this->prepareReportData($request, (int) $id);
        $reportData['reseller'] = $reseller;
        $reportData['start_date'] = $request->stmt_start_date;
        $reportData['end_date'] = $request->stmt_end_date;
        $reportData['selected_warehouse'] = $request->stmt_warehouse_id
            ? Warehouse::find($request->stmt_warehouse_id)?->name
            : null;

        $pdf = Pdf::loadView('admin.pages.people.reseller.statementPDF', $reportData);
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Reseller-Statement-Report.pdf');
    }

    public function statementXLXS(Request $request, $id)
    {
        $reseller = Reseller::with('resellerStores')->findOrFail($id);
        $reportData = $this->prepareReportData($request, (int) $id);
        $reportData['reseller'] = $reseller;
        $reportData['start_date'] = $request->stmt_start_date;
        $reportData['end_date'] = $request->stmt_end_date;
        $reportData['selected_warehouse'] = $request->stmt_warehouse_id
            ? Warehouse::find($request->stmt_warehouse_id)?->name
            : null;

        $exl = Excel::download(
            new ResellerStatementReportExport($reportData),
            'Reseller-Statement-Report.xlsx'
        );
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        return $exl;
    }

    public function paymentInvoice(int $id)
    {
        $payment = ResellerPaymentHistory::with([
            'reseller' => function ($q) {
                $q->with('resellerStores');
            },
            'user',
            'customerPayments' => function ($q) {
                $q->with(['order' => function ($o) {
                    $o->with('warehouse');
                }]);
            }
        ])->where('id', $id)->first();

        if (!$payment) {
            abort(404, 'Payment not found');
        }

        $pdf = PDF::loadView('admin.pages.people.reseller.payment-invoice', compact('payment'));
        return $pdf->download('Reseller-Payment-Invoice.pdf');
    }

    public function resellerPaymentSales(Request $request, $id)
    {
        if ($request->boolean('all')) {
            $dates = $this->parseReportDates($request);
            $start_date = $dates['p_start_date'] ?? $dates['b_start_date'];
            $end_date = $dates['p_end_date'] ?? $dates['b_end_date'];

            $paymentIds = $request->input('payment_ids');
            if (is_string($paymentIds)) {
                $paymentIds = array_filter(explode(',', $paymentIds));
            }

            $resellerPayments = ResellerPaymentHistory::with([
                'reseller',
                'customerPayments' => function ($q) {
                    $q->with(['order' => function ($o) {
                        $o->with('warehouse');
                    }])->orderBy('id', 'asc');
                },
            ])
                ->where('reseller_id', $id)
                ->when(!empty($paymentIds), fn ($q) => $q->whereIn('id', (array) $paymentIds))
                ->when(empty($paymentIds) && $start_date, fn ($q) => $q->where('date', '>=', $start_date))
                ->when(empty($paymentIds) && $end_date, fn ($q) => $q->where('date', '<=', $end_date))
                ->orderBy('id', 'asc')
                ->get();

            $view = view('admin.pages.people.reseller-payment.wholesale-sales-modal', compact('resellerPayments'))->render();
            return response()->json(['html' => $view]);
        }

        $resellerPayment = ResellerPaymentHistory::with(['customerPayments' => function ($q) {
            $q->with(['order' => function ($o) {
                $o->with('warehouse');
            }])->orderBy('id', 'asc');
        }])->findOrFail($id);

        $view = view('admin.pages.people.reseller-payment.wholesale-sales-modal', compact('resellerPayment'))->render();
        return response()->json(['html' => $view]);
    }

    public function getAllCustomersPoints()
    {
        $customerpoints = CustomerPoint::with(['customers', 'product_orders'])->orderBy('id', 'DESC')->get();
        //return $customerpoints;
        $districts = District::orderBy('district_name', 'ASC')->get();
        return view('admin.pages.people.customer.pointslist', compact('customerpoints', 'districts'));
    }


    private function applyDeactivatedStoresTabFilters($storesQuery, Request $request): void
    {
        if ($request->deactivation_filter === ResellerInactivityService::TYPE_AUTO) {
            $storesQuery->where('reseller_stores.deactivation_type', ResellerInactivityService::TYPE_AUTO);
        } elseif ($request->deactivation_filter === ResellerInactivityService::TYPE_MANUAL) {
            $storesQuery->where('reseller_stores.deactivation_type', ResellerInactivityService::TYPE_MANUAL);
        } elseif ($request->deactivation_filter !== 'all_inactive') {
            $storesQuery->where(function ($q) {
                $q->whereNotNull('reseller_stores.deactivation_type')
                    ->orWhereNotNull('r.deactivation_type')
                    ->orWhereRaw('COALESCE(sord.valid_orders_count, 0) > 0')
                    ->orWhereRaw('COALESCE(rord.valid_orders_count, 0) > 0');
            });
        }
    }

    private function applyResellerTabFilters(
        $resellersQuery,
        string $activeTab,
        Request $request,
        string $cutoff30d,
        string $cutoff60d,
        Carbon $graceCutoff
    ): void {
        if ($activeTab === 'active') {
            $resellersQuery->where('resellers.status', 1);
        } elseif ($activeTab === 'inactive_30d') {
            $resellersQuery->where('resellers.status', 1)
                ->where(function ($q) use ($graceCutoff) {
                    $q->whereNull('resellers.created_at')->orWhere('resellers.created_at', '<', $graceCutoff);
                })
                ->where(function ($q) use ($graceCutoff) {
                    $q->whereNull('resellers.reactivated_at')->orWhere('resellers.reactivated_at', '<', $graceCutoff);
                })
                ->where(function ($q) use ($cutoff30d) {
                    $q->whereNull('ord.last_order_date')
                        ->orWhere('ord.last_order_date', '<', $cutoff30d);
                });
        } elseif ($activeTab === 'deactivated') {
            $resellersQuery->where('resellers.status', 0);
            if ($request->deactivation_filter === ResellerInactivityService::TYPE_AUTO) {
                $resellersQuery->where('resellers.deactivation_type', ResellerInactivityService::TYPE_AUTO);
            } elseif ($request->deactivation_filter === ResellerInactivityService::TYPE_MANUAL) {
                $resellersQuery->where('resellers.deactivation_type', ResellerInactivityService::TYPE_MANUAL);
            } elseif ($request->deactivation_filter !== 'all_inactive') {
                $resellersQuery->where(function ($q) {
                    $q->whereNotNull('resellers.deactivation_type')
                        ->orWhereRaw('COALESCE(ord.valid_orders_count, 0) > 0');
                });
            }
        } elseif ($activeTab === 'pending') {
            $resellersQuery->where('resellers.status', 0)
                ->whereNull('resellers.deactivation_type')
                ->whereRaw('COALESCE(ord.valid_orders_count, 0) = 0');
        } else {
            if ($request->deactivation_filter === ResellerInactivityService::TYPE_AUTO) {
                $resellersQuery->where('resellers.status', 0)
                    ->where('resellers.deactivation_type', ResellerInactivityService::TYPE_AUTO);
            } elseif ($request->deactivation_filter === ResellerInactivityService::TYPE_MANUAL) {
                $resellersQuery->where('resellers.status', 0)
                    ->where('resellers.deactivation_type', ResellerInactivityService::TYPE_MANUAL);
            }
        }

        if ($request->activity_filter === 'no_order_30d') {
            $resellersQuery->where(function ($q) use ($cutoff30d) {
                $q->whereNull('ord.last_order_date')->orWhere('ord.last_order_date', '<', $cutoff30d);
            });
        } elseif ($request->activity_filter === 'no_order_60d') {
            $resellersQuery->where(function ($q) use ($cutoff60d) {
                $q->whereNull('ord.last_order_date')->orWhere('ord.last_order_date', '<', $cutoff60d);
            });
        } elseif ($request->activity_filter === 'never_ordered') {
            $resellersQuery->whereNull('ord.last_order_date');
        }
    }

    public function search_people_for_people(Request $request, ResellerInactivityService $inactivityService)
    {
        $search_result = trim((string) $request->term);
        $tab = $request->filled('tab') ? (string) $request->input('tab') : null;
        $field = $request->input('field'); // 'store' | 'reseller' | null

        try {
            $results = [];

            if ($tab === 'deactivated_stores') {
                $orderSummarySub = $inactivityService->resellerOrderSummarySubquery();
                $storeOrderSummarySub = $inactivityService->storeOrderSummarySubquery();

                $storesQuery = ResellerStore::query()
                    ->select('reseller_stores.*')
                    ->join('resellers as r', function ($join) {
                        $join->on('r.id', '=', 'reseller_stores.reseller_id')->whereNull('r.deleted_at');
                    })
                    ->leftJoinSub($storeOrderSummarySub, 'sord', 'sord.reseller_store_id', '=', 'reseller_stores.id')
                    ->leftJoinSub($orderSummarySub, 'rord', 'rord.reseller_id', '=', 'reseller_stores.reseller_id')
                    ->with('reseller')
                    ->where('reseller_stores.status', 0);

                $this->applyDeactivatedStoresTabFilters($storesQuery, $request);

                if ($field === 'store') {
                    $storesQuery->where('reseller_stores.store_name', 'LIKE', '%' . $search_result . '%');
                } elseif ($field === 'reseller') {
                    $storesQuery->where(function ($q) use ($search_result) {
                        $q->where('r.name', 'LIKE', '%' . $search_result . '%')
                            ->orWhere('r.phone', 'LIKE', '%' . $search_result . '%');
                    });
                } else {
                    $storesQuery->where(function ($q) use ($search_result) {
                        $q->where('reseller_stores.store_name', 'LIKE', '%' . $search_result . '%')
                            ->orWhere('r.name', 'LIKE', '%' . $search_result . '%')
                            ->orWhere('r.phone', 'LIKE', '%' . $search_result . '%');
                    });
                }

                $stores = $storesQuery
                    ->orderByDesc('reseller_stores.deactivated_at')
                    ->orderByDesc('reseller_stores.id')
                    ->take(20)
                    ->get();

                foreach ($stores as $store) {
                    $ownerName = $store->reseller?->name ?? '';
                    $ownerPhone = $store->reseller?->phone ?? '';
                    $storeName = (string) ($store->store_name ?? '');

                    $results[] = [
                        'label' => ($storeName !== '' ? $storeName : 'No Store') . ' (' . $ownerName . ($ownerPhone !== '' ? ' - ' . $ownerPhone : '') . ')',
                        'value' => $storeName,
                        'store_name' => $storeName,
                        'reseller_name' => $ownerName,
                        'data' => $store->reseller_id,
                        'store_id' => $store->id,
                    ];
                }
            } else {
                $peoplesQuery = Reseller::query()->select('resellers.*')->with(['resellerStores', 'stores']);

                if ($tab !== null) {
                    $cutoff30d = Carbon::today()->subDays(ResellerInactivityService::DEFAULT_INACTIVITY_DAYS)->toDateString();
                    $cutoff60d = Carbon::today()->subDays(60)->toDateString();
                    $graceCutoff = Carbon::now()->subDays(ResellerInactivityService::DEFAULT_GRACE_DAYS);

                    $peoplesQuery->leftJoinSub($inactivityService->resellerOrderSummarySubquery(), 'ord', 'ord.reseller_id', '=', 'resellers.id');
                    $this->applyResellerTabFilters($peoplesQuery, $tab, $request, $cutoff30d, $cutoff60d, $graceCutoff);
                }

                if ($field === 'store') {
                    $peoplesQuery->whereHas('stores', function ($q) use ($search_result) {
                        $q->where('store_name', 'LIKE', '%' . $search_result . '%');
                    });
                } elseif ($field === 'reseller') {
                    $peoplesQuery->where(function ($query) use ($search_result) {
                        $query->where('resellers.name', 'LIKE', '%' . $search_result . '%')
                            ->orWhere('resellers.phone', 'LIKE', '%' . $search_result . '%');
                    });
                } else {
                    $peoplesQuery->where(function ($query) use ($search_result) {
                        $query->where('resellers.name', 'LIKE', '%' . $search_result . '%')
                            ->orWhere('resellers.phone', 'LIKE', '%' . $search_result . '%')
                            ->orWhereHas('stores', function ($q) use ($search_result) {
                                $q->where('store_name', 'LIKE', '%' . $search_result . '%');
                            });
                    });
                }

                $peoples = $peoplesQuery->orderByDesc('resellers.id')->take(20)->get();

                foreach ($peoples as $reseller) {
                    $matchedStore = $reseller->stores->first(function ($st) use ($search_result) {
                        return $search_result !== '' && stripos((string) $st->store_name, $search_result) !== false;
                    }) ?? $reseller->resellerStores ?? $reseller->stores->first();

                    $actualStoreName = $matchedStore ? (string) $matchedStore->store_name : '';
                    $displayStoreName = $actualStoreName !== '' ? $actualStoreName : 'No Store';

                    $results[] = [
                        'label' => $displayStoreName . ' (' . $reseller->name . ' - ' . $reseller->phone . ')',
                        'value' => $actualStoreName !== '' ? $actualStoreName : $displayStoreName,
                        'store_name' => $actualStoreName,
                        'reseller_name' => $reseller->name,
                        'data' => $reseller->id,
                        'store_id' => $matchedStore?->id,
                    ];
                }
            }

            if (empty($results)) {
                $results[] = [
                    'label' => 'No results found',
                    'value' => '',
                    'data' => 0,
                ];
            }

            return response()->json($results);
        } catch (\Exception $e) {
            \Log::error('Reseller search error: ' . $e->getMessage());
            return response()->json([['label' => 'Error: ' . $e->getMessage(), 'data' => 0]]);
        }
    }

	public function reseller_paymentout_list($reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$paymentoutlist = ResellerPaymentout::with('reseller')
			->where('reseller_id',$reseller_id)
			->orderBy('id', 'DESC')
        	->paginate($per_page);
		return view('admin.pages.people.reseller.paymentoutlist', compact('paymentoutlist','reseller_id'));
	}

	public function reseller_paymentout_details(Request $request, $id)
	{
		if ($request->boolean('all')) {
			$paymentoutIds = $request->input('paymentout_ids');
			if (is_string($paymentoutIds)) {
				$paymentoutIds = array_filter(explode(',', $paymentoutIds));
			}

			$paymentouts = ResellerPaymentout::with([
				'reseller.resellerStores',
				'payments.order.warehouse',
			])
				->where('reseller_id', $id)
				->when(!empty($paymentoutIds), fn ($q) => $q->whereIn('id', (array) $paymentoutIds))
				->orderBy('id', 'asc')
				->get();

			$html = view(
				'admin.pages.people.reseller.partials._paymentout_details',
				compact('paymentouts')
			)->render();

			return response()->json(['html' => $html]);
		}

		$paymentout = ResellerPaymentout::with([
			'reseller.resellerStores',
			'payments.order.warehouse',
		])->findOrFail($id);

		$html = view(
			'admin.pages.people.reseller.partials._paymentout_details',
			compact('paymentout')
		)->render();

		return response()->json(['html' => $html]);
	}

    public function resellerPDF(Request $request, $id)
    {
        $paymentout = $this->getPaymentoutExportData($id);
        $paymentNumber = preg_replace('/[^A-Za-z0-9_-]+/', '-', $paymentout->payment_number);
        $filename = 'Reseller-Paymentout-' . trim($paymentNumber, '-') . '.pdf';

        return Pdf::loadView(
            'admin.pages.people.reseller.paymentoutlistPDF',
            compact('paymentout')
        )
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    public function resellerXLXS(Request $request, $id)
    {
        $paymentout = $this->getPaymentoutExportData($id);
        $paymentNumber = preg_replace('/[^A-Za-z0-9_-]+/', '-', $paymentout->payment_number);
        $filename = 'Reseller-Paymentout-' . trim($paymentNumber, '-') . '.xlsx';

        return Excel::download(new ResellerpaymentOutListReportExport($paymentout), $filename);
    }

    private function getPaymentoutExportData($id): ResellerPaymentout
    {
        return ResellerPaymentout::with([
            'reseller.resellerStores',
            'reseller.resellerStoreAddresses',
            'payments.order.warehouse',
            'payments.order.order_items.product',
        ])->findOrFail($id);
    }

    public function reseller_paymentout_create($reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$paymentoutlist=ResellerPaymentout::with('reseller.resellerStores')
        ->where('reseller_id',$reseller_id)
		->orderBy('id', 'DESC')
        ->paginate($per_page);
        $reseller_payment_info=PaymentInfo::where('reseller_id',$reseller_id)->first();
        $reseller=Reseller::with('resellerStores')->where('id',$reseller_id)->first();
		$reseller_sales = ProductOrder::with(['reseller.resellerStores', 'warehouse', 'user', 'resellerPaymentReceives', 'order_items'])
        ->where('reseller_id', $reseller_id)
            ->whereIn('reseller_payment_status', [0, 2])
            ->where('order_status', '!=', 0)
            ->get();

        // Stamp computed_profit and computed_azan_profit on every order
        $reseller_sales->each(function ($item) {
            $item->computed_profit = $this->computeOrderProfit($item);
            $item->computed_azan_profit = $this->computeOrderAzanProfit($item);
        });

        $all_sales_totals = [
            'total_count'              => $reseller_sales->count(),
            'total_qty'                => (float) $reseller_sales->sum('total_qty'),
            'reseller_sub_total'       => (float) $reseller_sales->sum('total_amount'),
            'reseller_shipping_charge' => (float) $reseller_sales->sum('shipping_charge'),
            'reseller_order_discount'  => (float) $reseller_sales->sum('order_discount'),
            'reseller_grand_total'     => (float) $reseller_sales->sum(fn ($i) => ($i->total_amount ?? 0) + ($i->shipping_charge ?? 0)),
            'reseller_packet_price'    => (float) $reseller_sales->sum('reseller_package_price'),
            'reseller_paid'            => (float) $reseller_sales->sum('paid'),
            'reseller_due'             => (float) $reseller_sales->sum('due'),
            'azan_profit'              => (float) $reseller_sales->sum('computed_azan_profit'),
            'customer_sub_total'       => (float) $reseller_sales->sum('customer_sub_total'),
            'customer_shipping_charge' => (float) $reseller_sales->sum('customer_shipping_charge'),
            'customer_order_discount'  => (float) $reseller_sales->sum('reseller_discount'),
            'customer_total'           => (float) $reseller_sales->sum('customer_total_price'),
            'customer_paid'            => (float) $reseller_sales->sum('customer_paid'),
            'customer_due'             => (float) $reseller_sales->sum('customer_due'),
            'profit'                   => (float) $reseller_sales->sum('computed_profit'),
        ];

		return view('admin.pages.people.reseller.payment-out-create', compact('paymentoutlist','reseller_id','reseller_sales','reseller_payment_info','reseller', 'all_sales_totals'));
	}

public function reseller_invoice_paymentout_create($invoice_id){
		$per_page = \Request::get('per_page') ?: 100;
        
        $invoice = ResellerInvoice::findOrFail($invoice_id);
        $reseller_id = $invoice->reseller_id;

		$paymentoutlist=ResellerPaymentout::with('reseller.resellerStores')->where('reseller_id',$reseller_id)
		->orderBy('id', 'DESC')
        ->paginate($per_page);
        $reseller_payment_info=PaymentInfo::where('reseller_id',$reseller_id)->first();
        $reseller=Reseller::with('resellerStores')->where('id',$reseller_id)->first();
        
        if ($invoice->sale_ids) {
            $ids = array_filter(array_map('trim', explode(',', $invoice->sale_ids)));
            $reseller_sales = ProductOrder::whereIn('id', $ids)->with(['warehouse', 'user', 'resellerPaymentReceives', 'order_items', 'reseller.resellerStores'])->get();
        } else {
            $reseller_sales = collect();
        }

        // Stamp computed_profit and computed_azan_profit on every order
        $reseller_sales->each(function ($item) {
            $item->computed_profit = $this->computeOrderProfit($item);
            $item->computed_azan_profit = $this->computeOrderAzanProfit($item);
        });

        $all_sales_totals = [
            'total_count'              => $reseller_sales->count(),
            'total_qty'                => (float) $reseller_sales->sum('total_qty'),
            'reseller_sub_total'       => (float) $reseller_sales->sum('total_amount'),
            'reseller_shipping_charge' => (float) $reseller_sales->sum('shipping_charge'),
            'reseller_order_discount'  => (float) $reseller_sales->sum('order_discount'),
            'reseller_grand_total'     => (float) $reseller_sales->sum(fn ($i) => ($i->total_amount ?? 0) + ($i->shipping_charge ?? 0)),
            'reseller_packet_price'    => (float) $reseller_sales->sum('reseller_package_price'),
            'reseller_paid'            => (float) $reseller_sales->sum('paid'),
            'reseller_due'             => (float) $reseller_sales->sum('due'),
            'azan_profit'              => (float) $reseller_sales->sum('computed_azan_profit'),
            'customer_sub_total'       => (float) $reseller_sales->sum('customer_sub_total'),
            'customer_shipping_charge' => (float) $reseller_sales->sum('customer_shipping_charge'),
            'customer_order_discount'  => (float) $reseller_sales->sum('reseller_discount'),
            'customer_total'           => (float) $reseller_sales->sum('customer_total_price'),
            'customer_paid'            => (float) $reseller_sales->sum('customer_paid'),
            'customer_due'             => (float) $reseller_sales->sum('customer_due'),
            'profit'                   => (float) $reseller_sales->sum('computed_profit'),
        ];
        
		return view('admin.pages.people.reseller.payment-out-create', compact('paymentoutlist','reseller_id','reseller_sales','reseller_payment_info', 'reseller', 'all_sales_totals'));
	}

    public function reseller_paymentout_store(Request $request)
    {
        $this->validate($request, [
            'payment_number'  => 'required',
            'reseller_id'     => 'required|exists:resellers,id',
            'date'            => 'required|date',
            'amount'          => 'required|numeric|min:0',
            'order_check_box' => 'required|array|min:1',
        ]);

        $selectedOrderIds = collect($request->input('order_check_box', []))
            ->filter(fn ($value) => $value === 'on')
            ->keys()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($selectedOrderIds->isEmpty()) {
            return back()->withInput()->withErrors([
                'order_check_box' => 'Please select at least one order.',
            ]);
        }

        DB::transaction(function () use ($request, $selectedOrderIds) {
            $orders = ProductOrder::whereIn('id', $selectedOrderIds)
                ->where('reseller_id', $request->reseller_id)
                ->where('order_status', '!=', 0)
                ->lockForUpdate()
                ->get();

            if ($orders->count() !== $selectedOrderIds->count()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'order_check_box' => 'One or more selected orders could not be found.',
                ]);
            }

            $paidOrders = $orders->where('payment_status', 1);
            $dueOrders  = $orders->where('payment_status', '!=', 1);

            $submittedProfits = collect($request->input('profit', []))
                ->mapWithKeys(fn($v, $id) => [(int) $id => round((float) $v, 2)]);

            $paidProfits = $paidOrders->mapWithKeys(
                fn($order) => [$order->id => $submittedProfits->get($order->id, 0.0)]
            );

            $dueProfits = $dueOrders->mapWithKeys(
                fn($order) => [$order->id => $submittedProfits->get($order->id, 0.0)]
            );

            // Only sum positive profits for the pool.
            // Negative profits represent debts (e.g. reseller took advance from customer).
            // Those debts are ALREADY captured by $dueOrderCosts and will be offset in the loop below.
            // Subtracting negative profits here would effectively double-charge the reseller.
            $totalPaidProfit = round($paidProfits->sum(), 2);
            $totalDueProfit  = round($dueProfits->filter(fn($p) => $p > 0)->sum(), 2);
            $totalProfit     = round($totalPaidProfit + $totalDueProfit, 2);

            $dueOrderCosts = [];
            $remainingPayout = $totalProfit;
            foreach ($dueOrders as $order) {
                $totalOrderCost = (float) $order->total_amount
                    + (float) $order->shipping_charge
                    + (float) $order->reseller_package_price;
                $alreadyPaid = (float) $order->paid;
                $stillOwed   = round($totalOrderCost - $alreadyPaid, 2);
                $stillOwed   = max(0, $stillOwed);
                $dueOrderCosts[$order->id] = $stillOwed;

                $adjustmentAmount  = round(min(max($remainingPayout, 0), $stillOwed), 2);
                $remainingPayout   = round($remainingPayout - $adjustmentAmount, 2);
            }

            $paymentAmount = max(0, round((float) $request->input('amount', 0), 2));

            $createdPaymentout = ResellerPaymentout::create([
                'payment_number' => $request->payment_number,
                'reseller_id'    => $request->reseller_id,
                'date'           => $request->date,
                'amount'         => $paymentAmount,
                'payment_by'     => $request->payment_by,
                'payment_info'   => $request->payment_info,
                'status'         => $request->status,
            ]);

            foreach ($paidOrders as $order) {
                ResellerPayment::create([
                    'reseller_id'            => $request->reseller_id,
                    'sales_id'               => $order->id,
                    'date'                   => $request->date,
                    'reseller_paymentout_id' => $createdPaymentout->id,
                    'amount'                 => $paidProfits[$order->id],
                    'status'                 => 1,
                    // Adjustment-tracking columns
                    'profit_amount'          => $paidProfits[$order->id],
                    'adjustment_amount'      => 0,
                    'due_cost'               => null,
                    'row_type'               => 'full_profit',
                ]);

                $order->update(['reseller_payment_status' => 1]);
            }

            $remainingPayout = $totalProfit;

            foreach ($dueOrders as $order) {
                $orderProfit  = $dueProfits[$order->id];
                $stillOwed    = $dueOrderCosts[$order->id]; // remaining cost after previous payments

                $adjustmentAmount = round(min(max($remainingPayout, 0), $stillOwed), 2);
                $remainingPayout  = round($remainingPayout - $adjustmentAmount, 2);

                // Accumulate on top of any previously paid amount
                $newPaid = round((float) $order->paid + $adjustmentAmount, 2);
                $orderDue = round(
                    ((float) $order->total_amount + (float) $order->shipping_charge + (float) $order->reseller_package_price)
                    - $newPaid,
                    2
                );
                $orderDue = max(0, $orderDue);

               
                $resellerPaymentStatus = $orderDue > 0 ? 0 : 1;

               
                $newPaymentStatus = $orderDue > 0 ? 2 : 1;

                // Determine row classification for history display
                $rowType = match (true) {
                    $adjustmentAmount >= $stillOwed && $stillOwed > 0 => 'full_adjustment',
                    $adjustmentAmount > 0                             => 'partial_adjustment',
                    default                                           => 'uncovered',
                };

                ResellerPayment::create([
                    'reseller_id'            => $request->reseller_id,
                    'sales_id'               => $order->id,
                    'date'                   => $request->date,
                    'reseller_paymentout_id' => $createdPaymentout->id,
                    'amount'                 => $orderProfit,
                    'status'                 => 1,
                    // Adjustment-tracking columns
                    'profit_amount'          => $orderProfit,
                    'adjustment_amount'      => $adjustmentAmount,
                    'due_cost'               => $stillOwed,
                    'row_type'               => $rowType,
                ]);

                $isFullyCovered = ($orderDue <= 0);

                if ($isFullyCovered) {
                    // If reseller amount covers full, customer paid is full payment
                    $newCustomerPaid = (float) $order->customer_total_price;
                } else {
                    // If reseller amount is partial, customer paid increases by adjustment amount
                    $newCustomerPaid = round((float) $order->customer_paid + $adjustmentAmount, 2);
                }

                $customerDue = round((float) $order->customer_total_price - $newCustomerPaid, 2);
                $customerDue = max(0, $customerDue);
                
                $customerPaymentStatus = $customerDue > 0 ? 2 : 1;
                // If it was originally unpaid and now has partial payment, it's 2. If fully paid, it's 1.
                if ($customerDue > 0 && $newCustomerPaid <= 0) {
                    $customerPaymentStatus = 0;
                }

                $customerPaymentAdded = round($newCustomerPaid - (float) $order->customer_paid, 2);

                $order->update([
                    'reseller_payment_status' => $resellerPaymentStatus,
                    'payment_status'          => $newPaymentStatus,
                    'paid'                    => $newPaid,
                    'due'                     => $orderDue,
                    'customer_paid'           => $newCustomerPaid,
                    'customer_due'            => $customerDue,
                    'customer_payment_status' => $customerPaymentStatus,
                    'adjusted_at'             => $request->date,
                ]);

                if ($customerPaymentAdded > 0) {
                    CustomerPayment::create([
                        'customer_id'  => $order->customer_id,
                        'sales_id'     => $order->id,
                        'amount'       => $customerPaymentAdded,
                        'reference_no' => 'Adjustment - Payment Out #' . $createdPaymentout->id . ' | ' . $request->payment_number,
                        'date'         => $request->date,
                        'note'         => 'Adjustment from Payment Out for order #' . $order->id,
                        'status'       => 1,
                    ]);
                }


            }
        });

        return redirect()->route('admin.reseller.paymentout_list', $request->reseller_id)
            ->with('success', 'Payment Out Added Successfully');

	}

     private function computeOrderProfit(ProductOrder $item): float
    {
        // Rule 1: Send to Reseller OR order already adjusted → profit = 0
        if ((int) $item->delivary_method !== 1 || $item->adjusted_at !== null) {
            return 0.0;
        }

        // Rule 2: Profit is only calculated from 2026-08-12 onwards
        $orderDate = $item->order_date
            ? date('Y-m-d', strtotime($item->order_date))
            : ($item->created_at ? $item->created_at->format('Y-m-d') : null);

        if ($orderDate && $orderDate < '2026-08-12') {
            return 0.0;
        }

        $alreadyCollected = round($item->resellerPaymentReceives->sum('paid_amount'), 2);

        $itemDue = (is_null($item->paid) || floatval($item->due) === 0.0)
            ? (float) $item->paid
            : (float) $item->due;

        if ($item->payment_status == 1 && $item->customer_payment_status != 1) {
            // Reseller paid us, customer NOT fully paid yet
            $profit = $item->customer_total_price - $item->paid - $item->reseller_package_price - $alreadyCollected;

        } elseif ($item->payment_status == 1 && $item->customer_payment_status == 1) {
            // Both fully paid
            if ($item->reseller_receive_status == 1 && $item->reselller_payment_permission==0) {
                
                $profit = $item->customer_total_price - $item->paid - $item->reseller_package_price - $alreadyCollected;
                
            } elseif ($item->reseller_receive_status == 1 && $item->reselller_payment_permission==1) {
                
                $profit = 0;
            } else {
                $profit = $item->customer_total_price - $item->customer_discount - $item->paid - $item->reseller_package_price - $alreadyCollected;
            }

        } elseif ($item->payment_status != 1 && $item->customer_payment_status != 1) {
            if ($item->reseller_receive_status == 1) {
                $profit = $item->customer_due - $item->grand_total - $item->reseller_package_price;
            } else {
                $profit = $item->customer_total_price - $item->paid - $item->due - $item->reseller_package_price - $alreadyCollected;
            }

        } elseif ($item->payment_status != 1 && $item->customer_payment_status == 1) {
            $profit = $item->customer_total_price - $item->paid - $itemDue - $item->reseller_package_price - $alreadyCollected;

        } elseif ($item->payment_status == 2) {
            $profit = $item->customer_total_price - $item->paid - $item->due - $item->reseller_package_price - $alreadyCollected;

        } else {
            // Plain due order
            $profit = $item->customer_total_price - $itemDue - $item->reseller_package_price - $alreadyCollected;
        }

        return round((float) $profit, 2);
    }

    private function computeOrderAzanProfit(ProductOrder $item): float
    {
        $orderCost = 0;
        if ($item->relationLoaded('order_items')) {
            foreach ($item->order_items as $orderItem) {
                $orderCost += ($orderItem->cost_price ?? 0) * ($orderItem->quantity ?? 0);
            }
        } else {
            $orderCost = $item->order_items()->selectRaw('COALESCE(SUM(cost_price * quantity), 0) as total_cost')->value('total_cost') ?? 0;
        }

        return round(($item->total_amount ?? 0) - $orderCost, 2);
    }

    //invoice all method start
    public function reseller_invoice_list($reseller_id){

        $per_page = \Request::get('per_page') ?: 100;
        $reseller_info=Reseller::find($reseller_id);
        $invoices = ResellerInvoice::where('reseller_id', $reseller_id)
        ->with('reseller', 'resellerStore')  // Eager load both reseller and resellerStore
        ->orderBy('id', 'DESC')
        ->paginate($per_page);


        return view('admin.pages.people.reseller.indexInvoice', compact('invoices','reseller_id','reseller_info'));
    }

	public function reseller_create_invoice($reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$paymentoutlist=ResellerPaymentout::with('reseller')
        ->where('reseller_id',$reseller_id)
		->orderBy('id', 'DESC')
        ->paginate($per_page);
		$startDate = Carbon::now()->subDays(5)->startOfDay(); // 5 days ago, start of the day
		$endDate = Carbon::now()->endOfDay(); // Today, end of the day
        $reseller_payment_info=PaymentInfo::where('reseller_id',$reseller_id)->first();
		$reseller_sales=  ProductOrder::where('reseller_id', $reseller_id)->where('reseller_payment_status', 0)
			->when(true, function ($query) use ($startDate, $endDate) {
				$query->whereBetween('created_at', [$startDate, $endDate]);
			})
            ->with('warehouse', 'user')->get();
		return view('admin.pages.people.reseller.createinvoice', compact('paymentoutlist','reseller_id','reseller_sales','reseller_payment_info'));
	}
     public function invoice_show_date_wise(Request $request,$reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$startDate = $request->startDate.' 00:00:00'; // 5 days ago, start of the day
		$endDate = $request->endDate.' 23:59:59'; // Today, end of the day
		$reseller_sales=  ProductOrder::where('reseller_id', $reseller_id)->where('reseller_payment_status', 0)
			->when(true, function ($query) use ($startDate, $endDate) {
				$query->whereBetween('created_at', [$startDate, $endDate]);
			})
            ->with('warehouse', 'user')->get();
		$view = view('admin.pages.people.reseller.reseller-details-date-wise', compact('reseller_id','reseller_sales',))->render();
        return response()->json(['html' => $view]);
	}
    public function sales_show_date_wise(Request $request,$reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$startDate = $request->startDate.' 00:00:00'; // 5 days ago, start of the day
		$endDate = $request->endDate.' 23:59:59'; // Today, end of the day
        $reseller_invoice_id=$request->reseller_invoice_id;
        if(isset($reseller_invoice_id)){
             $reseller_invoice_id=$request->reseller_invoice_id;
            $invoice = ResellerInvoice::with(['reseller', 'resellerStore'])->findOrFail($reseller_invoice_id);

            // Parse already-selected order IDs from the stored comma-separated string
            $selected_ids = $invoice->sale_ids
                ? array_filter(array_map('trim', explode(',', $invoice->sale_ids)))
                : [];

            $unpaid_orders =ProductOrder::where('reseller_id', $reseller_id)
                ->where('reseller_payment_status', 0)
            ->where('order_status', '!=', 0)
            ->whereBetween('created_at', [$startDate, $endDate])
                //->with('warehouse', 'user')
            ->get();

            $invoiced_orders = !empty($selected_ids)
                ? ProductOrder::whereIn('id', $selected_ids)
                    ->where('order_status', '!=', 0)
                    ->with('warehouse', 'user')
                    ->get()
                : collect();

            // Merge both collections, avoiding duplicates
            $reseller_sales = $unpaid_orders->merge($invoiced_orders)->unique('id')->values();
        }else{
            $selected_ids=[];
            $reseller_sales=  ProductOrder::where('reseller_id', $reseller_id)->where('reseller_payment_status', 0)
			->when(true, function ($query) use ($startDate, $endDate) {
				$query->whereBetween('created_at', [$startDate, $endDate]);
			})
            ->with('warehouse', 'user')->get();
        }

		$view = view('admin.pages.people.reseller.reseller-details-date-wise', compact('reseller_id','reseller_sales','selected_ids'))->render();
        return response()->json(['html' => $view]);
	}


	public function reseller_store_invoice(Request $request)
    {
        //return $request;
		// Validate the request
        $this->validate($request, [
            'reseller_id' => 'required',
        ]);

        // Get all selected order IDs from the checkboxes
        $selected_order_ids = collect($request->order_check_box)
            ->filter(fn($value) => $value === 'on') // Filter only checked boxes
            ->keys() // Get the keys (order IDs)
            ->implode(','); // Convert to a comma-separated string

		// Prepare the payment data
        $payment_data = [
            'reseller_id' => $request->reseller_id,
            'sale_ids' => $selected_order_ids, // Store the comma-separated order IDs
            'date' => Carbon::today()->toDateString(),
            'delivery_amount' => $request->delivery_amount
        ];

		//return $payment_data;

		// Create the reseller payment entry
        ResellerInvoice::create($payment_data);

		// Redirect back with success message
        return redirect()->route('admin.reseller.invoice_list', $request->reseller_id)
                        ->with('success', 'Invoice Added Successfully');
	}


    public function reseller_invoice_details(Request $request, $id)
    {
        // $invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'user'])
        // ->find($id);
        $invoice = ResellerInvoice::with(['order.warehouse', 'order.items'])->find($id);
        // dd($invoice);

        return view('admin.pages.people.reseller.invoice-details', compact('invoice'));
    }

   public function reseller_invoice_show(Request $request, $id)
	{
		$orderDetails = []; // Initialize an empty array

		$invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'reseller.resellerStoreAddresses', 'user'])
			->find($id);

		if (!$invoice) {
			return response()->json(['html' => '<p>Invoice not found.</p>']);
		}

		$sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);

		foreach ($sale_ids as $orders_ids) {
			$orderDetails_data = ProductOrderItem::where('product_order_id', $orders_ids)->get()->toArray();


			$orderDetails = array_merge($orderDetails, $orderDetails_data);
		}

        $view = view('admin.pages.people.reseller.show-modal', compact('invoice','orderDetails'))->render();
        return response()->json(['html' => $view]);
    }

    public function reseller_invoice_preview(Request $request)
    {
        $orderDetails = []; 
        $sale_ids = $request->order_ids; 
        $reseller_id = $request->reseller_id;
        
        $reseller = Reseller::find($reseller_id);
        $resellerStore = ResellerStore::where('reseller_id', $reseller_id)->first();
        
        if ($sale_ids && is_array($sale_ids)) {
            foreach ($sale_ids as $order_id) {
                $items = ProductOrderItem::where('product_order_id', $order_id)->get();
                foreach ($items as $item) {
                    $itemArray = $item->toArray();
                    $lastPurchase = Product::where('id', $item->product_id)->latest()->first();
                    $itemArray['last_purchase_price'] = $lastPurchase ? $lastPurchase->last_cost_price : 0;
                    $orderDetails[] = $itemArray;
                }
            }
        }
        
        $view = view('admin.pages.people.reseller.preview-modal', compact('orderDetails', 'reseller', 'resellerStore'))->render();
        return response()->json(['html' => $view]);
    }

    public function reseller_invoice_print(Request $request, $id)
    {
        $orderDetails = [];
        $invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'reseller.resellerStoreAddresses', 'user'])
        ->find($id);

        $sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);

		foreach ($sale_ids as $orders_ids) {

			$orderDetails_data = ProductOrderItem::where('product_order_id', $orders_ids)->get()->toArray();

			$orderDetails = array_merge($orderDetails, $orderDetails_data);
		}

        $pdf = PDF::loadView('admin.pages.people.reseller.invoice-print', compact('invoice','orderDetails','sale_ids'));
        return $pdf->stream('invoice.pdf');
    }

    public function reseller_invoice_excel(Request $request, $id)
    {
        $orderDetails = [];
        $invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'user'])
            ->find($id);

        if (!$invoice) {
            return redirect()->back()->with('error', 'Invoice not found.');
        }

        $sale_ids = explode(',', $invoice->sale_ids);

        foreach ($sale_ids as $orders_ids) {
            $orderDetails_data = ProductOrderItem::where('product_order_id', $orders_ids)->get()->toArray();
            $orderDetails = array_merge($orderDetails, $orderDetails_data);
        }

        $reseller_name = preg_replace('/[^a-zA-Z0-9\s]/', '', $invoice->reseller->name);
        $reseller_name = preg_replace('/\s+/', '-', trim($reseller_name));

        return Excel::download(new ResellerInvoiceExport($invoice, $orderDetails), $reseller_name . '-Invoice-' . $id . '.xlsx');
    }
    public function reseller_invoice_pdf(Request $request, $id)
    {
        $orderDetails = [];
        $invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'user'])
            ->find($id);

        if (!$invoice) {
            return redirect()->back()->with('error', 'Invoice not found.');
        }

        $sale_ids = explode(',', $invoice->sale_ids);

        foreach ($sale_ids as $orders_ids) {
            $orderDetails_data = ProductOrderItem::where('product_order_id', $orders_ids)->get()->toArray();
            $orderDetails = array_merge($orderDetails, $orderDetails_data);
        }

        $reseller_name = preg_replace('/[^a-zA-Z0-9\s]/', '', $invoice->reseller->name);
        $reseller_name = preg_replace('/\s+/', '-', trim($reseller_name));

        $pdf = PDF::loadView('admin.pages.people.reseller.invoice-pdf', compact('invoice', 'orderDetails'));
        return $pdf->download("{$reseller_name}-Invoice-{$id}.pdf");
    }


    // ─── Edit Invoice ────────────────────────────────────────────────────────────

    public function reseller_edit_invoice(Request $request, $id)
    {
      
        $invoice = ResellerInvoice::with(['reseller', 'resellerStore'])->findOrFail($id);

        
        $selected_ids = $invoice->sale_ids
            ? array_filter(array_map('trim', explode(',', $invoice->sale_ids)))
            : [];

        $reseller_id = $invoice->reseller_id;

        //return $reseller_id;
        $startDate = Carbon::now()->subDays(5)->startOfDay(); // 5 days ago, start of the day
		$endDate = Carbon::now()->endOfDay(); // Today, end of the day

       
        $unpaid_orders =ProductOrder::where('reseller_id', $reseller_id)
            ->where('reseller_payment_status', 0)
           ->where('order_status', '!=', 0)
           ->whereBetween('created_at', [$startDate, $endDate])
           ->get();
        $invoiced_orders = !empty($selected_ids)
            ? ProductOrder::whereIn('id', $selected_ids)
                ->where('order_status', '!=', 0)
                ->with('warehouse', 'user')
                ->get()
            : collect();

        $reseller_sales = $unpaid_orders->merge($invoiced_orders)->unique('id')->values();


        return view('admin.pages.people.reseller.editinvoice',
            compact('invoice', 'reseller_id', 'reseller_sales', 'selected_ids'));
    }

    // ─── Update Invoice ──────────────────────────────────────────────────────────

    public function reseller_update_invoice(Request $request, $id)
    {
        $this->validate($request, [
            'reseller_id' => 'required',
        ]);

        // Collect only checked order IDs (checkbox value = 'on')
        $selected_order_ids = collect($request->order_check_box ?? [])
            ->filter(fn($value) => $value === 'on')
            ->keys()
            ->implode(',');

        $invoice = ResellerInvoice::findOrFail($id);

        $invoice->update([
            'sale_ids'        => $selected_order_ids,
            'delivery_amount' => $request->delivery_amount,
            'date'            => $request->date ?? Carbon::today()->toDateString(),
        ]);

        return redirect()
            ->route('admin.reseller.invoice_list', $request->reseller_id)
            ->with('success', 'Invoice Updated Successfully');
    }


}
