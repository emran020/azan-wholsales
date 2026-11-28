<?php

declare(strict_types=1);

namespace App\Http\Controllers\Daraz;

use App\Http\Controllers\Controller;
use App\Jobs\Daraz\BulkRecalculateDarazPricesJob;
use App\Jobs\Daraz\ImportDarazProductsJob;
use App\Models\Category;
use EurasiaCore\Models\Daraz\DarazAccount;
use EurasiaCore\Models\Daraz\DarazCategoryMapping;
use EurasiaCore\Models\Daraz\DarazOrderSync;
use EurasiaCore\Models\Daraz\DarazProductMapping;
use EurasiaCore\Models\Daraz\DarazSyncLog;
use EurasiaCore\Services\Daraz\DarazClient;
use EurasiaCore\Services\Daraz\DarazOrderSyncService;
use EurasiaCore\Services\Daraz\DarazProductSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DarazAdminController extends Controller
{
    public function __construct(
        private readonly DarazClient $darazClient,
        private readonly DarazProductSyncService $productSyncService,
        private readonly DarazOrderSyncService $orderSyncService
    ) {}

    private function getAccount(): DarazAccount
    {
        return DarazAccount::firstOrCreate(
            ['country_code' => 'BD'],
            [
                'name'                  => 'Daraz Bangladesh',
                'gateway_url'           => 'https://api.daraz.com.bd/rest',
                'price_percentage'      => 0,
                'default_package_weight'=> 0.50,
                'default_package_length'=> 15,
                'default_package_width' => 15,
                'default_package_height'=> 10,
                'azan_api_base_url'     => config('app.url'),
                'is_active'             => false,
                'auto_sync_stock'       => true,
                'auto_sync_price'       => true,
                'auto_sync_orders'      => true,
            ]
        );
    }

    public function settings(): View
    {
        $account = $this->getAccount();

        $stats = [
            'eligible_products' => DB::table('products')
                ->where('product_type', 1)
                ->where('status_2', 1)
                ->whereNull('deleted_at')
                ->count(),
            'synced_products' => DarazProductMapping::where('daraz_account_id', $account->id)
                ->where('sync_status', 'synced')
                ->count(),
            'failed_products' => DarazProductMapping::where('daraz_account_id', $account->id)
                ->where('sync_status', 'failed')
                ->count(),
            'synced_orders' => DarazOrderSync::where('daraz_account_id', $account->id)
                ->where('sync_status', DarazOrderSync::STATUS_SYNCED)
                ->count(),
            'failed_orders' => DarazOrderSync::where('daraz_account_id', $account->id)
                ->where('sync_status', DarazOrderSync::STATUS_FAILED)
                ->count(),
        ];

        return view('admin.pages.daraz.settings', compact('account', 'stats'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $account = $this->getAccount();

        $validated = $request->validate([
            'name'                      => 'required|string|max:100',
            'country_code'              => 'required|string|max:10',
            'gateway_url'               => 'required|url|max:255',
            'app_key'                   => 'nullable|string|max:120',
            'app_secret'                => 'nullable|string|max:255',
            'access_token'              => 'nullable|string|max:500',
            'refresh_token'             => 'nullable|string|max:500',
            'auth_code'                 => 'nullable|string|max:255',
            'price_percentage'          => 'required|numeric|min:-90|max:500',
            'default_daraz_category_id' => 'nullable|integer|min:1',
            'default_package_weight'    => 'required|numeric|min:0.01|max:500',
            'default_package_length'    => 'required|numeric|min:1|max:500',
            'default_package_width'     => 'required|numeric|min:1|max:500',
            'default_package_height'    => 'required|numeric|min:1|max:500',
            'azan_api_base_url'         => 'nullable|url|max:255',
            'azan_app_id'               => 'nullable|string|max:120',
            'azan_secret_key'           => 'nullable|string|max:255',
            'reseller_store_id'         => 'nullable|integer|min:1',
        ]);

        $account->name                      = $validated['name'];
        $account->country_code              = strtoupper($validated['country_code']);
        $account->gateway_url               = $this->darazClient->normalizeGatewayUrl($validated['gateway_url']);
        $account->app_key                   = $validated['app_key'] ?: $account->app_key;
        $account->price_percentage          = (float) $validated['price_percentage'];
        $account->default_category_id       = $validated['default_daraz_category_id'] ? (int) $validated['default_daraz_category_id'] : null;
        $account->default_package_weight    = (float) $validated['default_package_weight'];
        $account->default_package_length    = (float) $validated['default_package_length'];
        $account->default_package_width     = (float) $validated['default_package_width'];
        $account->default_package_height    = (float) $validated['default_package_height'];
        $account->azan_api_base_url         = $validated['azan_api_base_url'] ? rtrim($validated['azan_api_base_url'], '/') : null;
        $account->azan_app_id               = $validated['azan_app_id'] ?: $account->azan_app_id;
        $account->reseller_store_id         = $validated['reseller_store_id'] ? (int) $validated['reseller_store_id'] : null;

        $account->is_active        = $request->boolean('is_active');
        $account->auto_sync_stock  = $request->boolean('auto_sync_stock');
        $account->auto_sync_price  = $request->boolean('auto_sync_price');
        $account->auto_sync_orders = $request->boolean('auto_sync_orders');

        if (!empty($validated['app_secret'])) {
            $account->app_secret = DarazAccount::encryptSecret($validated['app_secret']);
        }
        if (!empty($validated['access_token'])) {
            $account->access_token = DarazAccount::encryptSecret($validated['access_token']);
        }
        if (!empty($validated['refresh_token'])) {
            $account->refresh_token = DarazAccount::encryptSecret($validated['refresh_token']);
        }
        if (!empty($validated['azan_secret_key'])) {
            $account->azan_secret_key = DarazAccount::encryptSecret($validated['azan_secret_key']);
        }

        $account->save();

        // Optional OAuth code exchange
        if (!empty($validated['auth_code'])) {
            try {
                $res = $this->darazClient->createTokenFromCode($account, $validated['auth_code']);
                if (!empty($res['ok']) || !empty($res['raw']['access_token'])) {
                    return redirect()
                        ->route('admin.daraz.settings')
                        ->with('success', 'Daraz settings saved and OAuth Access Token generated successfully.');
                }

                return redirect()
                    ->route('admin.daraz.settings')
                    ->with('error', 'Settings saved, but OAuth code exchange failed: ' . ($res['message'] ?? 'Unknown error'));
            } catch (\Throwable $e) {
                return redirect()
                    ->route('admin.daraz.settings')
                    ->with('error', 'Settings saved, but OAuth code exchange threw an error: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('admin.daraz.settings')
            ->with('success', 'Daraz settings and price percentage saved successfully.');
    }

    public function oauthRedirect(): RedirectResponse
    {
        $account = $this->getAccount();

        if (!$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Please save your Daraz App Key and App Secret before authorizing.');
        }

        $callbackUrl  = env('DARAZ_CALLBACK_URL', 'https://eurasiasupplies.com/api/callback');
        $authorizeUrl = $this->darazClient->getAuthorizeUrl($account, $callbackUrl);

        return redirect()->away($authorizeUrl);
    }

    public function oauthCallback(Request $request): RedirectResponse
    {
        $account = $this->getAccount();
        $code    = trim((string) $request->query('code', ''));

        if ($code === '') {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Daraz OAuth callback did not return an authorization code.');
        }

        try {
            $res = $this->darazClient->createTokenFromCode($account, $code);
            if (!empty($res['ok']) || !empty($res['raw']['access_token'])) {
                $account->refresh();
                $exp = $account->token_expires_at ? $account->token_expires_at->format('Y-m-d H:i') : 'saved';
                return redirect()
                    ->route('admin.daraz.settings')
                    ->with('success', "Daraz Access Token generated and saved successfully (expires {$exp}).");
            }

            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Failed to exchange Daraz OAuth code: ' . ($res['message'] ?? 'Unknown error'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Daraz OAuth token exchange error: ' . $e->getMessage());
        }
    }

    public function refreshAccessToken(): RedirectResponse
    {
        $account = $this->getAccount();

        if (!$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Please save your Daraz App Key and App Secret first.');
        }

        if ($account->getDecryptedRefreshToken() === '') {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'No Refresh Token stored yet. Please authorize with Daraz or exchange an Auth Code first.');
        }

        try {
            $res = $this->darazClient->refreshToken($account);
            if (!empty($res['ok']) || !empty($res['raw']['access_token'])) {
                $account->refresh();
                $exp = $account->token_expires_at ? $account->token_expires_at->format('Y-m-d H:i') : 'updated';
                return redirect()
                    ->route('admin.daraz.settings')
                    ->with('success', "Daraz Access Token refreshed successfully (new expiry: {$exp}).");
            }

            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Daraz token refresh failed: ' . ($res['message'] ?? 'Unknown error'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Daraz token refresh error: ' . $e->getMessage());
        }
    }

    public function testConnection(): RedirectResponse
    {
        $account = $this->getAccount();

        if (!$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Please save Daraz App Key and App Secret first.');
        }

        $hasToken = $account->getDecryptedAccessToken() !== '';
        $endpoint = $hasToken ? '/seller/get' : '/category/tree/get';

        try {
            $res = $this->darazClient->get($account, $endpoint, [], $hasToken);

            if (!empty($res['ok'])) {
                $sellerName = $res['data']['name'] ?? 'Connected';
                return redirect()
                    ->route('admin.daraz.settings')
                    ->with('success', "Daraz API connection succeeded ({$endpoint}): {$sellerName}");
            }

            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Daraz API connection failed: ' . ($res['message'] ?: ('Code ' . ($res['code'] ?? 'unknown'))));
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Daraz API connection error: ' . $e->getMessage());
        }
    }

    public function recalculateAllPrices(): RedirectResponse
    {
        $account = $this->getAccount();

        if (!$account->is_active || !$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.settings')
                ->with('error', 'Activate the Daraz account and save credentials before recalculating prices.');
        }

        BulkRecalculateDarazPricesJob::dispatch($account->id);

        return redirect()
            ->route('admin.daraz.settings')
            ->with('success', "Queued price recalculation for all synced Daraz products using {$account->price_percentage}% adjustment.");
    }

    public function categories(Request $request): View
    {
        $account = $this->getAccount();
        $search  = trim((string) $request->input('q', ''));

        $query = DarazCategoryMapping::where('daraz_category_mappings.daraz_account_id', $account->id)
            ->leftJoin('categories', 'categories.id', '=', 'daraz_category_mappings.local_category_id')
            ->select('daraz_category_mappings.*', 'categories.name as local_category_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('categories.name', 'like', "%{$search}%")
                    ->orWhere('daraz_category_mappings.local_category_id', 'like', "%{$search}%")
                    ->orWhere('daraz_category_mappings.daraz_category_id', 'like', "%{$search}%")
                    ->orWhere('daraz_category_mappings.daraz_category_name', 'like', "%{$search}%");
            });
        }

        $mappings = $query->orderByDesc('daraz_category_mappings.id')
            ->paginate(25)
            ->appends($request->query());

        $localCategories = Category::select('id', 'name')
            ->where('status_2', 1)
            ->orderBy('name')
            ->get();

        return view('admin.pages.daraz.categories', compact('account', 'mappings', 'localCategories', 'search'));
    }

    public function storeCategoryMapping(Request $request): RedirectResponse
    {
        $account = $this->getAccount();

        $validated = $request->validate([
            'local_category_id'   => 'required|integer|exists:categories,id',
            'daraz_category_id'   => 'required|integer|min:1',
            'daraz_category_name' => 'nullable|string|max:255',
        ]);

        DarazCategoryMapping::updateOrCreate(
            [
                'daraz_account_id'  => $account->id,
                'local_category_id' => (int) $validated['local_category_id'],
            ],
            [
                'daraz_category_id'   => (int) $validated['daraz_category_id'],
                'daraz_category_name' => $validated['daraz_category_name'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.daraz.categories')
            ->with('success', 'Daraz category mapping saved.');
    }

    public function deleteCategoryMapping(int $id): RedirectResponse
    {
        $account = $this->getAccount();

        DarazCategoryMapping::where('daraz_account_id', $account->id)
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.daraz.categories')
            ->with('success', 'Category mapping removed.');
    }

    public function fetchDarazCategories(Request $request): JsonResponse
    {
        $account  = $this->getAccount();
        $query    = strtolower(trim((string) $request->query('q', '')));
        $refresh  = $request->boolean('refresh');
        $cacheKey = 'daraz_leaf_categories_' . $account->id;

        if (!$account->hasCredentials()) {
            return response()->json([
                'ok'      => false,
                'message' => 'Please save Daraz App Key and App Secret in Settings first.',
                'items'   => [],
            ], 422);
        }

        try {
            if ($refresh) {
                Cache::forget($cacheKey);
            }

            $leaves = Cache::remember($cacheKey, now()->addHours(6), function () use ($account) {
                $res = $this->darazClient->getCategoryTree($account);
                if (empty($res['ok']) || !is_array($res['data'])) {
                    throw new \RuntimeException($res['message'] ?: 'Failed to fetch category tree from Daraz.');
                }

                $flat = [];
                $this->flattenDarazCategoryTree($res['data'], '', $flat);
                return $flat;
            });

            $filtered = $leaves;
            if ($query !== '') {
                $filtered = array_values(array_filter($leaves, function (array $item) use ($query) {
                    return str_contains(strtolower($item['path']), $query)
                        || str_contains((string) $item['id'], $query);
                }));
            }

            return response()->json([
                'ok'    => true,
                'total' => count($leaves),
                'count' => count($filtered),
                'items' => array_slice($filtered, 0, 100),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => $e->getMessage(),
                'items'   => [],
            ], 500);
        }
    }

    private function flattenDarazCategoryTree(array $nodes, string $prefix, array &$out): void
    {
        foreach ($nodes as $node) {
            if (!is_array($node)) {
                continue;
            }
            $name = trim((string) ($node['name'] ?? ''));
            $id   = (int) ($node['category_id'] ?? 0);
            $path = $prefix !== '' ? ($prefix . ' > ' . $name) : $name;
            $children = $node['children'] ?? [];
            $isLeaf = !empty($node['leaf']) || empty($children);

            if ($isLeaf && $id > 0) {
                $out[] = [
                    'id'   => $id,
                    'name' => $name,
                    'path' => $path,
                ];
            } elseif (is_array($children) && !empty($children)) {
                $this->flattenDarazCategoryTree($children, $path, $out);
            }
        }
    }

    public function products(Request $request): View
    {
        $account = $this->getAccount();
        $search  = trim((string) $request->input('q', ''));
        $status  = (string) $request->input('status', 'all');

        $query = DB::table('products as p')
            ->leftJoin('product_prices as pp', function ($join) {
                $join->on('pp.product_id', '=', 'p.id')
                    ->where('pp.warehouse_id', '=', 1)
                    ->whereNull('pp.deleted_at');
            })
            ->leftJoin('daraz_product_mappings as dpm', function ($join) use ($account) {
                $join->on('dpm.product_id', '=', 'p.id')
                    ->where('dpm.daraz_account_id', '=', $account->id);
            })
            ->where('p.product_type', 1)
            ->where('p.status_2', 1)
            ->whereNull('p.deleted_at')
            ->select([
                'p.id',
                'p.sku',
                'p.name',
                'p.product_type',
                'p.status_2',
                'p.wholesale_price',
                'pp.price_2',
                'pp.offer_price_2',
                DB::raw('(SELECT COALESCE(SUM(pp_all.quantity), 0) FROM product_prices pp_all WHERE pp_all.product_id = p.id AND pp_all.deleted_at IS NULL) as total_qty'),
                'dpm.id as mapping_id',
                'dpm.daraz_item_id',
                'dpm.daraz_sku_id',
                'dpm.seller_sku',
                'dpm.sync_status',
                'dpm.last_synced_mrp',
                'dpm.last_synced_sell_price',
                'dpm.last_synced_stock',
                'dpm.last_error',
                'dpm.last_synced_at',
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('p.name', 'like', "%{$search}%")
                    ->orWhere('p.sku', 'like', "%{$search}%");
            });
        }

        if ($status === 'synced') {
            $query->where('dpm.sync_status', 'synced');
        } elseif ($status === 'failed') {
            $query->where('dpm.sync_status', 'failed');
        } elseif ($status === 'unmapped') {
            $query->whereNull('dpm.id');
        }

        $products = $query->orderByDesc('p.id')->paginate(25)->appends($request->query());

        $pageProductIds = $products->pluck('id')->all();
        $productCategories = collect();
        if (!empty($pageProductIds)) {
            $productCategories = DB::table('category_product as cp')
                ->join('categories as c', 'c.id', '=', 'cp.category_id')
                ->leftJoin('daraz_category_mappings as dcm', function ($j) use ($account) {
                    $j->on('dcm.local_category_id', '=', 'c.id')
                        ->where('dcm.daraz_account_id', '=', $account->id);
                })
                ->whereIn('cp.product_id', $pageProductIds)
                ->select([
                    'cp.product_id',
                    'c.id as category_id',
                    'c.name as category_name',
                    'dcm.daraz_category_id',
                    'dcm.daraz_category_name',
                ])
                ->get()
                ->groupBy('product_id');
        }

        $productSyncService = $this->productSyncService;

        return view('admin.pages.daraz.products', compact('account', 'products', 'productCategories', 'search', 'status', 'productSyncService'));
    }

    public function productDetails(int $productId): JsonResponse
    {
        $account = $this->getAccount();

        $product = DB::table('products as p')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->where('p.id', $productId)
            ->whereNull('p.deleted_at')
            ->select([
                'p.id',
                'p.sku',
                'p.name',
                'p.product_type',
                'p.status_2',
                'p.weight',
                'p.wholesale_price',
                'p.short_description',
                'b.brand_name',
            ])
            ->first();

        if (!$product) {
            return response()->json(['ok' => false, 'message' => 'Product not found.'], 404);
        }

        // Warehouse stocks + Warehouse 1 pricing
        $warehouseRows = DB::table('product_prices as pp')
            ->leftJoin('warehouses as w', 'w.id', '=', 'pp.warehouse_id')
            ->where('pp.product_id', $productId)
            ->whereNull('pp.deleted_at')
            ->orderBy('pp.warehouse_id')
            ->get([
                'pp.warehouse_id',
                'w.name as warehouse_name',
                'pp.quantity',
                'pp.price_2',
                'pp.offer_price_2',
                'pp.offer_start_date_2',
                'pp.offer_end_date_2',
            ]);

        $wh1 = $warehouseRows->firstWhere('warehouse_id', 1);
        $totalQty = $this->productSyncService->getTotalStockAcrossWarehouses($productId);

        $pricing = $this->productSyncService->calculatePrices(
            (float) ($wh1->price_2 ?? 0),
            (float) ($product->wholesale_price ?? 0),
            (float) $account->price_percentage
        );

        // Local categories + Daraz category mapping
        $localCategories = DB::table('category_product as cp')
            ->join('categories as c', 'c.id', '=', 'cp.category_id')
            ->leftJoin('daraz_category_mappings as dcm', function ($j) use ($account) {
                $j->on('dcm.local_category_id', '=', 'c.id')
                    ->where('dcm.daraz_account_id', '=', $account->id);
            })
            ->where('cp.product_id', $productId)
            ->get([
                'c.id',
                'c.name',
                'dcm.daraz_category_id',
                'dcm.daraz_category_name',
            ]);

        $resolvedCategoryId = $localCategories->first(fn ($c) => !empty($c->daraz_category_id))?->daraz_category_id
            ?? $account->default_category_id;

        // Images (S3 files + legacy product_images)
        $images = [];
        try {
            $s3Files = DB::table('files')
                ->where('entity_id', $productId)
                ->where('entity_type', 'like', '%Product')
                ->whereIn('entity_field', ['feature_image', 'thumbnail', 'image', 'gallery'])
                ->where(function ($q) {
                    $q->whereNull('file_format')
                        ->orWhereIn('file_format', ['large_image', 'image', 'image_thumb']);
                })
                ->orderByDesc('is_default')
                ->orderBy('sort_order')
                ->limit(6)
                ->get(['disk', 's3_key']);

            foreach ($s3Files as $f) {
                if (!empty($f->s3_key)) {
                    try {
                        $defaultDisk = (string) config('file-manager.default_disk', 'public');
                        $disk = (! empty($f->disk) && $f->disk !== 's3' && is_array(config("filesystems.disks.{$f->disk}")))
                            ? (string) $f->disk
                            : $defaultDisk;
                        $url = $disk === 'public'
                            ? asset('storage/'.ltrim((string) $f->s3_key, '/'))
                            : \Illuminate\Support\Facades\Storage::disk($disk)->url($f->s3_key);
                        if (str_starts_with($url, 'http')) {
                            $images[] = $url;
                        }
                    } catch (\Throwable $e) {
                        // ignore
                    }
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        if (empty($images)) {
            $legacy = DB::table('product_images')
                ->where('product_id', $productId)
                ->orderByDesc('is_default')
                ->limit(6)
                ->pluck('image');
            foreach ($legacy as $img) {
                if (!empty($img)) {
                    $images[] = str_starts_with((string) $img, 'http')
                        ? (string) $img
                        : 'https://eurasiasupplies.com/euadmin/storage/images/product/' . ltrim((string) $img, '/');
                }
            }
        }

        $mapping = DarazProductMapping::where('daraz_account_id', $account->id)
            ->where('product_id', $productId)
            ->first();

        $recentLogs = DarazSyncLog::where('daraz_account_id', $account->id)
            ->where('product_id', $productId)
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'action', 'status', 'endpoint', 'message', 'created_at']);

        return response()->json([
            'ok'      => true,
            'product' => [
                'id'                => $product->id,
                'sku'               => $product->sku,
                'name'              => $product->name,
                'brand_name'        => $product->brand_name ?: 'No Brand',
                'weight'            => $product->weight,
                'wholesale_price'   => (float) ($product->wholesale_price ?? 0),
                'product_type'      => (int) $product->product_type,
                'status_2'          => (int) $product->status_2,
                'short_description' => strip_tags((string) ($product->short_description ?? '')),
                'edit_url'          => url("/admin/products/{$product->id}/edit"),
            ],
            'images' => array_values(array_unique($images)),
            'pricing' => [
                'price_2'          => (float) ($wh1->price_2 ?? 0),
                'wholesale_price'  => (float) ($product->wholesale_price ?? 0),
                'offer_price_2'    => (float) ($wh1->offer_price_2 ?? 0),
                'price_percentage' => (float) $account->price_percentage,
                'daraz_mrp'        => $pricing['mrp_price'],
                'daraz_sell'       => $pricing['sell_price'],
            ],
            'stock' => [
                'total_qty'  => $totalQty,
                'warehouses' => $warehouseRows->map(fn ($w) => [
                    'warehouse_id'   => (int) $w->warehouse_id,
                    'warehouse_name' => $w->warehouse_name ?: ('Warehouse #' . $w->warehouse_id),
                    'quantity'       => (int) ($w->quantity ?? 0),
                ])->values(),
            ],
            'categories' => [
                'resolved_daraz_category_id' => $resolvedCategoryId ? (int) $resolvedCategoryId : null,
                'default_category_id'        => $account->default_category_id ? (int) $account->default_category_id : null,
                'local'                      => $localCategories,
            ],
            'mapping' => $mapping ? [
                'daraz_item_id'          => $mapping->daraz_item_id,
                'daraz_sku_id'           => $mapping->daraz_sku_id,
                'daraz_shop_sku'         => $mapping->daraz_shop_sku,
                'seller_sku'             => $mapping->seller_sku,
                'sync_status'            => $mapping->sync_status,
                'last_synced_mrp'        => $mapping->last_synced_mrp,
                'last_synced_sell_price' => $mapping->last_synced_sell_price,
                'last_synced_stock'      => $mapping->last_synced_stock,
                'last_error'             => $mapping->last_error,
                'last_synced_at'         => optional($mapping->last_synced_at)->format('Y-m-d H:i:s'),
            ] : null,
            'logs' => $recentLogs->map(fn ($l) => [
                'id'         => $l->id,
                'action'     => $l->action,
                'status'     => $l->status,
                'endpoint'   => $l->endpoint,
                'message'    => $l->message,
                'created_at' => optional($l->created_at)->format('Y-m-d H:i:s'),
            ]),
        ]);
    }

    public function importEligibleProducts(Request $request): RedirectResponse
    {
        $account = $this->getAccount();

        if (!$account->is_active || !$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.products')
                ->with('error', 'Please activate the Daraz account and configure credentials in Settings first.');
        }

        $limit = max(1, min(500, (int) $request->input('limit', 100)));

        $alreadySyncedIds = DB::table('daraz_product_mappings')
            ->where('daraz_account_id', $account->id)
            ->where('sync_status', DarazProductMapping::STATUS_SYNCED)
            ->pluck('product_id');

        $productIds = DB::table('products as p')
            ->join('product_prices as pp', function ($j) {
                $j->on('pp.product_id', '=', 'p.id')
                    ->where('pp.warehouse_id', '=', 1)
                    ->whereNull('pp.deleted_at')
                    ->where('pp.price_2', '>', 0);
            })
            ->where('p.product_type', 1)
            ->where('p.status_2', 1)
            ->whereNull('p.deleted_at')
            ->whereNotIn('p.id', $alreadySyncedIds)
            ->orderBy('p.id')
            ->limit($limit)
            ->pluck('p.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (empty($productIds)) {
            return redirect()
                ->route('admin.daraz.products')
                ->with('success', 'All eligible products (product_type=1 & status_2=1) are already synced to Daraz.');
        }

        $chunks = array_chunk($productIds, 10);
        foreach ($chunks as $chunk) {
            ImportDarazProductsJob::dispatch($account->id, $chunk);
        }

        $count = count($productIds);
        $batchCount = count($chunks);

        return redirect()
            ->route('admin.daraz.products')
            ->with('success', "Queued {$count} eligible product(s) in {$batchCount} batch(es) for import to Daraz (product_type=1 & status_2=1).");
    }

    public function syncSingleProduct(int $productId, Request $request): RedirectResponse
    {
        $account = $this->getAccount();
        $action  = (string) $request->input('action', 'import');

        if (!$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.products')
                ->with('error', 'Please configure Daraz credentials in Settings first.');
        }

        $result = match ($action) {
            'stock'  => $this->productSyncService->syncStock($account, $productId, null, true),
            'price'  => $this->productSyncService->syncPrice($account, $productId, true),
            'update' => $this->productSyncService->syncProductUpdate($account, $productId, true),
            default  => $this->productSyncService->importProduct($account, $productId),
        };

        if (!empty($result['ok'])) {
            return redirect()
                ->route('admin.daraz.products')
                ->with('success', "Product #{$productId} ({$action}): " . ($result['message'] ?? 'Synced successfully.'));
        }

        return redirect()
            ->route('admin.daraz.products')
            ->with('error', "Product #{$productId} ({$action}) failed: " . ($result['message'] ?? 'Unknown error'));
    }

    public function orders(Request $request): View
    {
        $account = $this->getAccount();
        $status  = (string) $request->input('status', 'all');

        $query = DarazOrderSync::where('daraz_account_id', $account->id)
            ->orderByDesc('id');

        if (in_array($status, ['synced', 'failed', 'pending', 'conflict'], true)) {
            $query->where('sync_status', $status);
        }

        $orders = $query->paginate(25)->appends($request->query());

        return view('admin.pages.daraz.orders', compact('account', 'orders', 'status'));
    }

    public function pullOrdersNow(Request $request): RedirectResponse
    {
        $account = $this->getAccount();

        if (!$account->hasCredentials()) {
            return redirect()
                ->route('admin.daraz.orders')
                ->with('error', 'Please configure Daraz credentials in Settings first.');
        }

        $minutes      = max(5, min(1440, (int) $request->input('minutes', 60)));
        $createdAfter = now()->subMinutes($minutes)->toIso8601String();
        $summary      = $this->orderSyncService->syncRecentOrders($account, $createdAfter);

        if (empty($summary['ok'])) {
            return redirect()
                ->route('admin.daraz.orders')
                ->with('error', 'Daraz order pull failed: ' . ($summary['message'] ?? 'Unknown error'));
        }

        return redirect()
            ->route('admin.daraz.orders')
            ->with(
                'success',
                "Pulled Daraz orders (last {$minutes}m): fetched=" . ($summary['fetched'] ?? 0) . ", synced=" . ($summary['synced'] ?? 0) . ", failed=" . ($summary['failed'] ?? 0) . "."
            );
    }

    public function retryOrder(int $id): RedirectResponse
    {
        $account = $this->getAccount();

        $orderSync = DarazOrderSync::where('daraz_account_id', $account->id)
            ->findOrFail($id);

        $res = $this->orderSyncService->retryOrderSync($orderSync);

        if (!empty($res['ok'])) {
            return redirect()
                ->route('admin.daraz.orders')
                ->with('success', "Daraz order {$orderSync->daraz_order_id} retried and synced successfully.");
        }

        return redirect()
            ->route('admin.daraz.orders')
            ->with('error', "Retry failed for Daraz order {$orderSync->daraz_order_id}: " . ($res['message'] ?? 'Unknown error'));
    }

    public function logs(Request $request): View
    {
        $account = $this->getAccount();
        $status  = (string) $request->input('status', '');
        $action  = trim((string) $request->input('action', ''));

        $query = DarazSyncLog::where('daraz_account_id', $account->id)
            ->orderByDesc('id');

        if ($status !== '') {
            $query->where('status', $status);
        }
        if ($action !== '') {
            $query->where('action', 'like', "%{$action}%");
        }

        $logs = $query->paginate(30)->appends($request->query());

        return view('admin.pages.daraz.logs', compact('account', 'logs', 'status', 'action'));
    }
}
