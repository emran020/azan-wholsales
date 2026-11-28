<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Jobs\WholesalerRouting\SyncWholesalerCatalogJob;
use App\Models\Warehouse;
use App\Models\WholesalerRouting\Wholesaler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WholesalerController extends Controller
{
    public function index(): View
    {
        $wholesalers = Wholesaler::query()
            ->with('warehouse:id,name')
            ->withCount('wholesalerProducts')
            ->orderByDesc('priority_score')
            ->get();

        $warehouses = Warehouse::query()->where('status', 1)->orderBy('name')->get(['id', 'name']);
        $drivers = array_keys((array) config('wholesaler-routing.adapters', []));

        return view('admin.pages.wholesaler-routing.wholesalers.index', compact('wholesalers', 'warehouses', 'drivers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:60', 'unique:wholesalers,slug'],
            'adapter_driver' => ['required', 'string', 'in:'.implode(',', array_keys((array) config('wholesaler-routing.adapters', [])))],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'api_base_url' => ['nullable', 'url', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'api_secret' => ['nullable', 'string', 'max:255'],
            'bearer_token' => ['nullable', 'string', 'max:500'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
            'priority_score' => ['required', 'integer', 'min:1', 'max:100'],
            'rate_limit_per_min' => ['required', 'integer', 'min:1', 'max:5000'],
            'sync_interval_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'supports_webhooks' => ['nullable', 'boolean'],
            'supports_cancel' => ['nullable', 'boolean'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED'],
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['name']);
        if (Wholesaler::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.strtolower(Str::random(4));
        }

        Wholesaler::create([
            'name' => $data['name'],
            'slug' => $slug,
            'adapter_driver' => $data['adapter_driver'],
            'warehouse_id' => $data['warehouse_id'] ?? null,
            'api_base_url' => $data['api_base_url'] ?? null,
            'api_credentials' => array_filter([
                'api_key' => $data['api_key'] ?? null,
                'api_secret' => $data['api_secret'] ?? null,
                'bearer_token' => $data['bearer_token'] ?? null,
            ]),
            'webhook_secret' => $data['webhook_secret'] ?: Str::random(32),
            'priority_score' => (int) $data['priority_score'],
            'rate_limit_per_min' => (int) $data['rate_limit_per_min'],
            'sync_interval_minutes' => (int) $data['sync_interval_minutes'],
            'supports_webhooks' => $request->boolean('supports_webhooks'),
            'supports_cancel' => $request->boolean('supports_cancel'),
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.routing.wholesalers.index')
            ->with('success', 'Wholesaler added successfully.');
    }

    public function update(Request $request, Wholesaler $wholesaler): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'api_base_url' => ['nullable', 'url', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'api_secret' => ['nullable', 'string', 'max:255'],
            'bearer_token' => ['nullable', 'string', 'max:500'],
            'priority_score' => ['required', 'integer', 'min:1', 'max:100'],
            'rate_limit_per_min' => ['required', 'integer', 'min:1', 'max:5000'],
            'sync_interval_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED'],
        ]);

        $creds = is_array($wholesaler->api_credentials) ? $wholesaler->api_credentials : [];
        foreach (['api_key', 'api_secret', 'bearer_token'] as $field) {
            if (! empty($data[$field])) {
                $creds[$field] = $data[$field];
            }
        }

        $wholesaler->update([
            'name' => $data['name'],
            'api_base_url' => $data['api_base_url'] ?? $wholesaler->api_base_url,
            'api_credentials' => $creds,
            'priority_score' => (int) $data['priority_score'],
            'rate_limit_per_min' => (int) $data['rate_limit_per_min'],
            'sync_interval_minutes' => (int) $data['sync_interval_minutes'],
            'supports_webhooks' => $request->boolean('supports_webhooks'),
            'supports_cancel' => $request->boolean('supports_cancel'),
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.routing.wholesalers.index')
            ->with('success', "Wholesaler [{$wholesaler->name}] updated.");
    }

    public function syncNow(Request $request, Wholesaler $wholesaler): RedirectResponse
    {
        SyncWholesalerCatalogJob::dispatch($wholesaler->id, $request->boolean('full', false));

        return redirect()->route('admin.routing.wholesalers.index')
            ->with('success', "Sync triggered for [{$wholesaler->name}].");
    }
}
