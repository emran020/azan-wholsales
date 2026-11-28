<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Models\Reseller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResellerApiCredentialController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $resellers = Reseller::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")->orWhere('api_key', 'like', "%{$search}%"))
            ->orderByRaw('api_key IS NULL ASC')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.pages.wholesaler-routing.reseller-api.index', compact('resellers', 'search'));
    }

    public function generateCredentials(Reseller $reseller): RedirectResponse
    {
        $apiKey = 'str_live_'.Str::lower(Str::random(32));
        $plainSecret = 'str_sec_'.Str::random(40);
        $webhookSecret = 'str_wh_'.Str::random(32);

        $reseller->forceFill([
            'api_key' => $apiKey,
            'api_secret_hash' => Hash::make($plainSecret),
            'webhook_secret' => $webhookSecret,
            'api_status' => 'ACTIVE',
        ])->save();

        return redirect()->route('admin.routing.reseller-api.index')
            ->with('generated_credentials', [
                'reseller_name' => $reseller->name,
                'api_key' => $apiKey,
                'api_secret' => $plainSecret,
                'webhook_secret' => $webhookSecret,
            ]);
    }

    public function updateSettings(Request $request, Reseller $reseller): RedirectResponse
    {
        $data = $request->validate([
            'margin_type' => ['required', 'in:PERCENTAGE,FIXED'],
            'margin_value' => ['required', 'numeric', 'min:0', 'max:999999'],
            'webhook_url' => ['nullable', 'url', 'max:255'],
            'max_slippage_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'price_lock_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'rate_limit_per_min' => ['required', 'integer', 'min:10', 'max:5000'],
            'api_status' => ['required', 'in:ACTIVE,BLOCKED'],
        ]);

        $reseller->forceFill([
            'margin_type' => $data['margin_type'],
            'margin_value' => $data['margin_value'],
            'webhook_url' => $data['webhook_url'] ?? null,
            'split_allowed' => $request->boolean('split_allowed'),
            'max_slippage_percent' => $data['max_slippage_percent'],
            'price_lock_minutes' => (int) $data['price_lock_minutes'],
            'rate_limit_per_min' => (int) $data['rate_limit_per_min'],
            'api_status' => $data['api_status'],
        ])->save();

        return back()->with('success', "API routing settings updated for [{$reseller->name}].");
    }
}
