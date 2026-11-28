<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * FAQs for every storefront. The faq-* action permissions gate what a user can
 * do; the per-storefront permissions in Faq::STOREFRONTS gate whose FAQs they
 * can do it to, so every action is also checked against the row's web_id.
 */
class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:faq-list|faq-create|faq-edit|faq-delete', ['only' => ['index']]);
        $this->middleware('permission:faq-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:faq-edit', ['only' => ['edit', 'update', 'status']]);
        $this->middleware('permission:faq-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $storefronts = $this->storefronts();

        // An unknown or forbidden filter falls back to every allowed storefront.
        $webId = (int) $request->query('web_id');
        $webIds = isset($storefronts[$webId]) ? [$webId] : array_keys($storefronts);

        $faqs = Faq::whereIn('web_id', $webIds)
            ->orderBy('web_id')
            ->ordered()
            ->get();

        return view('admin.pages.frontend.faq.index', compact('faqs', 'storefronts', 'webId'));
    }

    public function create()
    {
        $storefronts = $this->storefronts();

        return view('admin.pages.frontend.faq.create_or_edit', compact('storefronts'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Faq::create($data + ['created_by' => Auth::id()]);

        return redirect()->route('admin.faqs.index', ['web_id' => $data['web_id']])
            ->with('success', 'FAQ created successfully!');
    }

    public function edit(Faq $faq)
    {
        $this->authorizeStorefront($faq);

        return view('admin.pages.frontend.faq.create_or_edit', [
            'edit' => $faq,
            'storefronts' => $this->storefronts(),
        ]);
    }

    public function update(Request $request, Faq $faq)
    {
        $this->authorizeStorefront($faq);

        $data = $this->validated($request);

        $faq->update($data + ['updated_by' => Auth::id()]);

        return redirect()->route('admin.faqs.index', ['web_id' => $data['web_id']])
            ->with('info', 'FAQ updated successfully!');
    }

    public function destroy(Faq $faq)
    {
        $this->authorizeStorefront($faq);

        $faq->delete();

        return redirect()->back()->with('error', 'FAQ deleted successfully!');
    }

    public function status(Request $request, Faq $faq)
    {
        $this->authorizeStorefront($faq);

        $request->validate(['status' => ['required', 'in:0,1']]);

        $faq->update(['status' => $request->status, 'updated_by' => Auth::id()]);

        return redirect()->back()->with('info', 'FAQ status changed successfully!');
    }

    /**
     * @return array<int, string>
     */
    private function storefronts(): array
    {
        $storefronts = Faq::storefrontsFor(Auth::user());

        abort_if($storefronts === [], 403, 'You do not have access to any storefront FAQs.');

        return $storefronts;
    }

    private function authorizeStorefront(Faq $faq): void
    {
        abort_unless(array_key_exists($faq->web_id, $this->storefronts()), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            // Only storefronts the user has access to, so an edit can't move a
            // FAQ out of reach either.
            'web_id' => ['required', 'integer', Rule::in(array_keys($this->storefronts()))],
            'title' => ['required', 'string', 'max:255'],
            'descriptions' => ['required', 'string'],
            'title_bn' => ['required', 'string', 'max:255'],
            'descriptions_bn' => ['required', 'string'],
            'position' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:0,1'],
        ], [], [
            'web_id' => 'website',
            'title' => 'question (English)',
            'descriptions' => 'answer (English)',
            'title_bn' => 'question (Bangla)',
            'descriptions_bn' => 'answer (Bangla)',
        ]);

        $data['position'] = $data['position'] ?? 0;

        return $data;
    }
}
