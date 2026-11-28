<?php

namespace App\Http\Controllers\Prescription;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Prescription::with(['customer', 'files']);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('prescription_number', 'LIKE', "%{$search}%")
                  ->orWhere('patient_name', 'LIKE', "%{$search}%")
                  ->orWhere('patient_phone', 'LIKE', "%{$search}%")
                  ->orWhere('patient_email', 'LIKE', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('phone', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('web_id') && $request->web_id !== 'all') {
            $query->where('web_id', (int) $request->web_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $countTotal     = Prescription::count();
        $countPending   = Prescription::where('status', 'pending')->count();
        $countReviewing = Prescription::where('status', 'reviewing')->count();
        $countApproved  = Prescription::where('status', 'approved')->count();
        $countRejected  = Prescription::where('status', 'rejected')->count();

        $prescriptions = $query->latest()->paginate(20)->withQueryString();

        return view('admin.pages.prescriptions.index', compact(
            'prescriptions',
            'countTotal',
            'countPending',
            'countReviewing',
            'countApproved',
            'countRejected'
        ));
    }

    public function show(int $id): View
    {
        $prescription = Prescription::with(['customer', 'files'])->findOrFail($id);

        return view('admin.pages.prescriptions.show', compact('prescription'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status'      => 'required|in:pending,reviewing,approved,rejected,completed',
            'admin_notes' => 'nullable|string|max:2000',
            'order_id'    => 'nullable|integer',
        ]);

        $prescription = Prescription::findOrFail($id);
        $prescription->update([
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
            'order_id'    => $request->filled('order_id') ? (int) $request->order_id : $prescription->order_id,
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Prescription status updated successfully!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $prescription = Prescription::findOrFail($id);
        $prescription->delete();

        return redirect()->route('admin.prescriptions.index')->with('success', 'Prescription removed successfully!');
    }
}
