<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Customer;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CouponController extends Controller
{
    public function __construct(
        private readonly RecordActivityLog $recordActivity,
    ) {
        $this->middleware('permission:coupon-list|coupon-create|coupon-edit|coupon-delete', ['only' => ['index', 'show', 'customerSearch']]);
        $this->middleware('permission:coupon-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:coupon-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:coupon-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $search = $request->input('search');

        $query = Coupon::with('customer:id,name,phone,email');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('coupon_code', 'LIKE', '%' . $search . '%')
                  ->orWhere('coupon_type', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', '%' . $search . '%')
                         ->orWhere('phone', 'LIKE', '%' . $search . '%')
                         ->orWhere('email', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $coupons = $query->orderBy('start_date', 'ASC')
                         ->paginate($per_page)
                         ->withQueryString();

        return view('admin.pages.settings.coupon.index', compact('coupons'));
    }

    public function customerSearch(Request $request)
    {
        $search = trim((string) ($request->input('term') ?? $request->input('q', '')));
        $perPage = min(max((int) $request->input('per_page', 20), 10), 50);
        $page = max((int) $request->input('page', 1), 1);

        $paginator = Customer::query()
            ->select('id', 'name', 'phone', 'email')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('phone', 'LIKE', '%' . $search . '%')
                        ->orWhere('email', 'LIKE', '%' . $search . '%')
                        ->orWhere('id', $search);
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate($perPage, ['*'], 'page', $page);

        $results = $paginator->getCollection()->map(function (Customer $customer) {
            $name = trim((string) $customer->name) !== '' ? $customer->name : ('Customer #' . $customer->id);
            $meta = array_values(array_filter([$customer->phone, $customer->email]));
            $label = !empty($meta) ? $name . ' (' . implode(' | ', $meta) . ')' : $name;

            return [
                'id'    => $customer->id,
                'text'  => $label,
                'name'  => $name,
                'phone' => $customer->phone ?? '',
                'email' => $customer->email ?? '',
            ];
        })->values();

        return response()->json([
            'results'      => $results,
            'more'         => $paginator->hasMorePages(),
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'total'        => $paginator->total(),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'start_date'=> 'required',
            'expired_date' => 'required',
            'coupon_type' => 'required',
            'cupon_number' => 'required|between:0,99.99',
            'max_use' => 'required',
            'max_amount_use' => 'nullable|integer',
            'number_of_time_used' => 'required',
        ]);
        $couponData = [
            'web_id' => $request->web_id,
            'customer_id' => $request->customer,
            'coupon_code' => $request->cupon_number,
            'start_date' => $request->start_date,
            'expired_date' => $request->expired_date,
            'coupon_type' => $request->coupon_type,
            'value' => $request->value,
            'max_amount_use' => $request->max_amount_use,
            'max_use' => $request->max_use,
            'number_of_time_used' => $request->number_of_time_used,
            
        ];
        $coupon = Coupon::create($couponData);

        ($this->recordActivity)(
            event: 'created',
            description: "Coupon [{$coupon->coupon_code}] was created",
            subject: $coupon,
            logName: 'coupon',
            attributes: $coupon->fresh()?->getAttributes() ?? $coupon->getAttributes(),
        );

        return redirect()->route('admin.coupon.index')->with('success', 'Coupon Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $coupon = Coupon::with('customer:id,name,phone,email')->findOrFail($id);
            $view = view('admin.pages.settings.coupon.updateform', compact('coupon'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'start_date'=> 'required',
            'expired_date' => 'required',
            'coupon_type' => 'required',
            'cupon_number' => 'required|between:0,99.99',
            'max_use' => 'required',
            'max_amount_use' => 'nullable|integer',
            'number_of_time_used' => 'required',
        ]);


        $couponData = [
            'web_id' => $request->web_id,
            'customer_id' => $request->customer,
            'coupon_code' => $request->cupon_number,
            'start_date' => $request->start_date,
            'expired_date' => $request->expired_date,
            'coupon_type' => $request->coupon_type,
            'value' => $request->value,
            'max_use' => $request->max_use,
            'max_amount_use' => $request->max_amount_use,
            'number_of_time_used' => $request->number_of_time_used,

        ];
        $coupon = Coupon::findOrFail($id);
        $before = $coupon->getAttributes();

        $coupon->update($couponData);

        $diff = RecordActivityLog::diff($before, $coupon->fresh()?->getAttributes() ?? $coupon->getAttributes());
        if ($diff['attributes'] !== []) {
            ($this->recordActivity)(
                event: 'updated',
                description: "Coupon [{$coupon->coupon_code}] was updated",
                subject: $coupon,
                logName: 'coupon',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }

        return redirect()->route('admin.coupon.index')->with('info', 'Coupon Updated successfully!');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $snapshot = $coupon->getAttributes();
        $coupon->delete();

        ($this->recordActivity)(
            event: 'deleted',
            description: "Coupon [{$coupon->coupon_code}] was deleted",
            subject: $coupon,
            logName: 'coupon',
            old: $snapshot,
        );

        return redirect()->back()->with('error', 'Coupon Deleted successfully!');
    }

    public function status($id)
    {
        $coupon = Coupon::findOrFail($id);
        $oldStatus = (int) $coupon->status;
        $newStatus = $oldStatus === 0 ? 1 : 0;

        $coupon->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 1 ? 'Active' : 'Inactive';

        ($this->recordActivity)(
            event: 'status_changed',
            description: "Coupon [{$coupon->coupon_code}] status changed to {$statusLabel}",
            subject: $coupon,
            logName: 'coupon',
            old: ['status' => $oldStatus],
            attributes: ['status' => $newStatus],
        );

        return redirect()->route('admin.coupon.index')->with('success', 'Coupon Update successfully!');
    }
}
