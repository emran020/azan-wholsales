<?php

namespace App\Services\Reseller;

use App\Models\Reseller;
use App\Models\ResellerStore;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResellerInactivityService
{
    public const TYPE_AUTO = 'auto_inactivity';
    public const TYPE_MANUAL = 'manual';

    public const DEFAULT_INACTIVITY_DAYS = 30;
    public const DEFAULT_GRACE_DAYS = 30;

    public const NOTICE_TEMPLATE_TYPES = [
        'auto_deactivate' => [
            'label' => 'Auto-Deactivate Reseller (30d No Order)',
            'default_title' => 'রিসেলার প্যানেল নিষ্ক্রিয়করণ (Account Deactivated)',
            'default_details' => 'সম্মানিত {name}, আমাদের সিস্টেম পলিসি অনুযায়ী গত {days} দিনে কোনো অর্ডার সম্পন্ন না করায় আপনার রিসেলার প্যানেল ও স্টোর স্বয়ংক্রিয়ভাবে নিষ্ক্রিয় (Deactivate) হয়েছে। পুনরায় সক্রিয় করতে সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        ],
        'auto_store_deactivate' => [
            'label' => 'Auto-Deactivate Store (30d No Order)',
            'default_title' => 'রিসেলার স্টোর নিষ্ক্রিয়করণ (Store Deactivated)',
            'default_details' => 'সম্মানিত {name}, গত {days} দিনে কোনো অর্ডার সম্পন্ন না করায় আপনার স্টোর "{store_name}" স্বয়ংক্রিয়ভাবে নিষ্ক্রিয় (Deactivate) হয়েছে। পুনরায় সক্রিয় করতে সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        ],
        'manual_deactivate' => [
            'label' => 'Manual Deactivate Reseller',
            'default_title' => 'রিসেলার প্যানেল নিষ্ক্রিয়করণ (Account Deactivated)',
            'default_details' => 'সম্মানিত {name}, আপনার রিসেলার প্যানেল নিষ্ক্রিয় (Deactivate) করা হয়েছে। কারণ: {reason}। যেকোনো সহায়তার জন্য সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        ],
        'reactivate' => [
            'label' => 'Activate / Reactivate Reseller',
            'default_title' => 'রিসেলার প্যানেল সক্রিয় হয়েছে (Account Activated)',
            'default_details' => 'সম্মানিত {name}, আপনার রিসেলার প্যানেল ও স্টোর সক্রিয় (Active) করা হয়েছে। এখন থেকে আপনি নিয়মিত অর্ডার পরিচালনা করতে পারবেন।',
        ],
        'store_deactivate' => [
            'label' => 'Manual Deactivate Store',
            'default_title' => 'রিসেলার স্টোর নিষ্ক্রিয়করণ (Store Deactivated)',
            'default_details' => 'সম্মানিত {name}, আপনার স্টোর "{store_name}" নিষ্ক্রিয় (Deactivate) করা হয়েছে। কারণ: {reason}। যেকোনো সহায়তার জন্য সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
        ],
        'store_activate' => [
            'label' => 'Activate / Reactivate Store',
            'default_title' => 'রিসেলার স্টোর সক্রিয় হয়েছে (Store Activated)',
            'default_details' => 'সম্মানিত {name}, আপনার স্টোর "{store_name}" সক্রিয় (Active) করা হয়েছে।',
        ],
    ];

    /**
     * Subquery aggregating valid (non-cancelled, non-deleted) order activity per reseller.
     */
    public function resellerOrderSummarySubquery(): Builder
    {
        return DB::table('product_orders')
            ->selectRaw('
                reseller_id,
                COUNT(*) AS valid_orders_count,
                MAX(COALESCE(order_date, DATE(created_at))) AS last_order_date
            ')
            ->whereNotNull('reseller_id')
            ->whereNull('deleted_at')
            ->where('order_status', '!=', 0)
            ->groupBy('reseller_id');
    }

    /**
     * Subquery aggregating valid order activity per reseller store.
     */
    public function storeOrderSummarySubquery(): Builder
    {
        return DB::table('product_orders')
            ->selectRaw('
                reseller_store_id,
                COUNT(*) AS valid_orders_count,
                MAX(COALESCE(order_date, DATE(created_at))) AS last_order_date
            ')
            ->whereNotNull('reseller_store_id')
            ->whereNull('deleted_at')
            ->where('order_status', '!=', 0)
            ->groupBy('reseller_store_id');
    }

    /**
     * Return all dynamic notice templates stored in `notices` (falling back to defaults).
     *
     * @return array<string, array{label: string, notice_title: string, notice_details: string}>
     */
    public function getNoticeTemplates(): array
    {
        $stored = Schema::hasColumn('notices', 'notice_type')
            ? DB::table('notices')
                ->whereIn('notice_type', array_keys(self::NOTICE_TEMPLATE_TYPES))
                ->get(['notice_type', 'notice_title', 'notice_details'])
                ->keyBy('notice_type')
            : collect();

        $templates = [];
        foreach (self::NOTICE_TEMPLATE_TYPES as $type => $meta) {
            $row = $stored->get($type);
            $templates[$type] = [
                'label' => $meta['label'],
                'notice_title' => $row?->notice_title ?: $meta['default_title'],
                'notice_details' => $row?->notice_details ?: $meta['default_details'],
            ];
        }

        return $templates;
    }

    /**
     * Upsert dynamic notice templates into the `notices` table.
     *
     * @param  array<string, array{notice_title?: string, notice_details?: string}>  $templates
     */
    public function saveNoticeTemplates(array $templates): void
    {
        $now = Carbon::now();

        foreach (self::NOTICE_TEMPLATE_TYPES as $type => $meta) {
            if (! isset($templates[$type])) {
                continue;
            }

            $title = trim((string) ($templates[$type]['notice_title'] ?? ''));
            $details = trim((string) ($templates[$type]['notice_details'] ?? ''));

            if ($title === '' || $details === '') {
                continue;
            }

            $exists = DB::table('notices')->where('notice_type', $type)->exists();
            if ($exists) {
                DB::table('notices')
                    ->where('notice_type', $type)
                    ->update([
                        'reseller_id' => null,
                        'notice_title' => $title,
                        'notice_details' => $details,
                        'reseller_status' => 'sepecifiq_reseller',
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('notices')->insert([
                    'reseller_id' => null,
                    'notice_title' => $title,
                    'notice_details' => $details,
                    'notice_status' => 1,
                    'reseller_status' => 'sepecifiq_reseller',
                    'notice_type' => $type,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Render a notice template by replacing `{name}`, `{store_name}`, `{days}`, `{reason}`.
     *
     * @param  array<string, string|int|null>  $context
     * @return array{title: string, details: string}
     */
    public function renderNoticeTemplate(string $type, array $context = [], ?array $preloadedTemplates = null): array
    {
        $templates = $preloadedTemplates ?? $this->getNoticeTemplates();
        $tpl = $templates[$type] ?? [
            'notice_title' => self::NOTICE_TEMPLATE_TYPES[$type]['default_title'] ?? 'Notice',
            'notice_details' => self::NOTICE_TEMPLATE_TYPES[$type]['default_details'] ?? '',
        ];

        $replacements = [
            '{name}' => (string) ($context['name'] ?? 'রিসেলার'),
            '{store_name}' => (string) ($context['store_name'] ?? ''),
            '{days}' => (string) ($context['days'] ?? self::DEFAULT_INACTIVITY_DAYS),
            '{reason}' => (string) ($context['reason'] ?? ''),
        ];

        return [
            'title' => strtr($tpl['notice_title'], $replacements),
            'details' => strtr($tpl['notice_details'], $replacements),
        ];
    }

    /**
     * Identify and optionally deactivate active resellers and reseller stores
     * that have placed no valid order in the last `$days` days (respecting `$graceDays`).
     *
     * @return array{
     *   dry_run: bool,
     *   cutoff_date: string,
     *   grace_cutoff: string,
     *   resellers_count: int,
     *   stores_count: int,
     *   reseller_ids: array<int>,
     *   store_ids: array<int>
     * }
     */
    public function deactivateInactive(
        int $days = self::DEFAULT_INACTIVITY_DAYS,
        int $graceDays = self::DEFAULT_GRACE_DAYS,
        bool $dryRun = false,
        ?int $performedBy = null
    ): array {
        $days = max(1, $days);
        $graceDays = max(0, $graceDays);

        $now = Carbon::now();
        $orderCutoffDate = Carbon::today()->subDays($days)->toDateString();
        $graceCutoff = $now->copy()->subDays($graceDays);

        // 1. Active resellers past grace period with no valid order since $orderCutoffDate
        $inactiveResellers = DB::table('resellers as r')
            ->leftJoinSub($this->resellerOrderSummarySubquery(), 'ord', 'ord.reseller_id', '=', 'r.id')
            ->whereNull('r.deleted_at')
            ->where('r.status', 1)
            ->where(function ($q) use ($graceCutoff) {
                $q->whereNull('r.created_at')->orWhere('r.created_at', '<', $graceCutoff);
            })
            ->where(function ($q) use ($graceCutoff) {
                $q->whereNull('r.reactivated_at')->orWhere('r.reactivated_at', '<', $graceCutoff);
            })
            ->where(function ($q) use ($orderCutoffDate) {
                $q->whereNull('ord.last_order_date')
                    ->orWhere('ord.last_order_date', '<', $orderCutoffDate);
            })
            ->select(['r.id', 'r.name', 'r.phone', 'ord.last_order_date'])
            ->get();

        $deactivatedResellerIds = $inactiveResellers->pluck('id')->map(fn ($id) => (int) $id)->all();

        // Active stores belonging to those inactive resellers
        $storesOfInactiveResellers = $deactivatedResellerIds === []
            ? collect()
            : DB::table('reseller_stores as rs')
                ->leftJoinSub($this->storeOrderSummarySubquery(), 'sord', 'sord.reseller_store_id', '=', 'rs.id')
                ->whereNull('rs.deleted_at')
                ->where('rs.status', 1)
                ->whereIn('rs.reseller_id', $deactivatedResellerIds)
                ->select(['rs.id', 'rs.reseller_id', 'rs.store_name', 'rs.app_id', 'rs.secret_key', 'sord.last_order_date'])
                ->get();

        // 2. Individual idle stores of multi-store resellers who are still active overall
        //    (only when the reseller has no untagged `reseller_store_id IS NULL` order in the window)
        $standaloneIdleStores = DB::table('reseller_stores as rs')
            ->join('resellers as r', 'r.id', '=', 'rs.reseller_id')
            ->leftJoinSub($this->storeOrderSummarySubquery(), 'sord', 'sord.reseller_store_id', '=', 'rs.id')
            ->whereNull('rs.deleted_at')
            ->whereNull('r.deleted_at')
            ->where('rs.status', 1)
            ->where('r.status', 1)
            ->when($deactivatedResellerIds !== [], fn ($q) => $q->whereNotIn('rs.reseller_id', $deactivatedResellerIds))
            ->where(function ($q) use ($graceCutoff) {
                $q->whereNull('rs.created_at')->orWhere('rs.created_at', '<', $graceCutoff);
            })
            ->where(function ($q) use ($graceCutoff) {
                $q->whereNull('rs.reactivated_at')->orWhere('rs.reactivated_at', '<', $graceCutoff);
            })
            ->where(function ($q) use ($graceCutoff) {
                $q->whereNull('r.reactivated_at')->orWhere('r.reactivated_at', '<', $graceCutoff);
            })
            ->where(function ($q) use ($orderCutoffDate) {
                $q->whereNull('sord.last_order_date')
                    ->orWhere('sord.last_order_date', '<', $orderCutoffDate);
            })
            ->whereNotExists(function ($sub) use ($orderCutoffDate) {
                $sub->selectRaw('1')
                    ->from('product_orders as po')
                    ->whereColumn('po.reseller_id', 'rs.reseller_id')
                    ->whereNull('po.reseller_store_id')
                    ->whereNull('po.deleted_at')
                    ->where('po.order_status', '!=', 0)
                    ->whereRaw('COALESCE(po.order_date, DATE(po.created_at)) >= ?', [$orderCutoffDate]);
            })
            ->select(['rs.id', 'rs.reseller_id', 'r.name as reseller_name', 'rs.store_name', 'rs.app_id', 'rs.secret_key', 'sord.last_order_date'])
            ->get();

        $allDeactivatedStoreRows = $storesOfInactiveResellers
            ->concat($standaloneIdleStores)
            ->unique('id')
            ->values();

        $deactivatedStoreIds = $allDeactivatedStoreRows->pluck('id')->map(fn ($id) => (int) $id)->all();

        if ($dryRun || ($deactivatedResellerIds === [] && $deactivatedStoreIds === [])) {
            return [
                'dry_run' => $dryRun,
                'cutoff_date' => $orderCutoffDate,
                'grace_cutoff' => $graceCutoff->toDateTimeString(),
                'resellers_count' => count($deactivatedResellerIds),
                'stores_count' => count($deactivatedStoreIds),
                'reseller_ids' => $deactivatedResellerIds,
                'store_ids' => $deactivatedStoreIds,
            ];
        }

        $resellerLastOrders = $inactiveResellers->pluck('last_order_date', 'id');
        $templates = $this->getNoticeTemplates();

        DB::transaction(function () use (
            $inactiveResellers,
            $allDeactivatedStoreRows,
            $standaloneIdleStores,
            $resellerLastOrders,
            $templates,
            $days,
            $now
        ) {
            $notices = [];

            foreach ($inactiveResellers as $reseller) {
                $reason = $reseller->last_order_date
                    ? "Auto-deactivated: No order in last {$days} days (Last order: {$reseller->last_order_date})"
                    : "Auto-deactivated: No order placed in last {$days} days";

                DB::table('resellers')
                    ->where('id', $reseller->id)
                    ->update([
                        'status' => 0,
                        'deactivation_type' => self::TYPE_AUTO,
                        'deactivated_at' => $now,
                        'deactivation_reason' => $reason,
                        'updated_at' => $now,
                    ]);

                $rendered = $this->renderNoticeTemplate('auto_deactivate', [
                    'name' => $reseller->name,
                    'days' => $days,
                    'reason' => $reason,
                ], $templates);

                $notices[] = [
                    'reseller_id' => $reseller->id,
                    'notice_title' => $rendered['title'],
                    'notice_details' => $rendered['details'],
                    'notice_status' => 0,
                    'reseller_status' => 'sepecifiq_reseller',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($allDeactivatedStoreRows as $store) {
                $effectiveLastOrder = $store->last_order_date ?? ($resellerLastOrders[$store->reseller_id] ?? null);
                $reason = $effectiveLastOrder
                    ? "Auto-deactivated: No store order in last {$days} days (Last order: {$effectiveLastOrder})"
                    : "Auto-deactivated: No store order in last {$days} days";

                DB::table('reseller_stores')
                    ->where('id', $store->id)
                    ->update([
                        'status' => 0,
                        'deactivation_type' => self::TYPE_AUTO,
                        'deactivated_at' => $now,
                        'deactivation_reason' => $reason,
                        'updated_at' => $now,
                    ]);
            }

            foreach ($standaloneIdleStores as $store) {
                $rendered = $this->renderNoticeTemplate('auto_store_deactivate', [
                    'name' => $store->reseller_name ?? 'রিসেলার',
                    'store_name' => $store->store_name,
                    'days' => $days,
                ], $templates);

                $notices[] = [
                    'reseller_id' => $store->reseller_id,
                    'notice_title' => $rendered['title'],
                    'notice_details' => $rendered['details'],
                    'notice_status' => 0,
                    'reseller_status' => 'sepecifiq_reseller',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($notices, 250) as $chunk) {
                DB::table('notices')->insert($chunk);
            }
        });

        $this->flushCaches(
            $allDeactivatedStoreRows->pluck('reseller_id')->merge($deactivatedResellerIds)->unique()->all(),
            $allDeactivatedStoreRows->all()
        );

        return [
            'dry_run' => false,
            'cutoff_date' => $orderCutoffDate,
            'grace_cutoff' => $graceCutoff->toDateTimeString(),
            'resellers_count' => count($deactivatedResellerIds),
            'stores_count' => count($deactivatedStoreIds),
            'reseller_ids' => $deactivatedResellerIds,
            'store_ids' => $deactivatedStoreIds,
        ];
    }

    /**
     * Activate/Reactivate or manually Deactivate a Reseller (and optionally their stores).
     */
    public function changeResellerStatus(
        int $resellerId,
        int $newStatus,
        ?string $reason = null,
        bool $affectStores = true,
        ?int $performedBy = null
    ): void {
        $reseller = Reseller::with('stores')->findOrFail($resellerId);
        $now = Carbon::now();
        $firstStoreName = (string) ($reseller->stores->first()?->store_name ?? '');

        DB::transaction(function () use ($reseller, $newStatus, $reason, $affectStores, $now, $firstStoreName) {
            if ($newStatus === 1) {
                $reseller->update([
                    'status' => 1,
                    'deactivation_type' => null,
                    'deactivated_at' => null,
                    'deactivation_reason' => null,
                    'reactivated_at' => $now,
                ]);

                if ($affectStores) {
                    foreach ($reseller->stores as $store) {
                        $store->update([
                            'status' => 1,
                            'deactivation_type' => null,
                            'deactivated_at' => null,
                            'deactivation_reason' => null,
                            'reactivated_at' => $now,
                        ]);
                    }
                }

                $rendered = $this->renderNoticeTemplate('reactivate', [
                    'name' => $reseller->name,
                    'store_name' => $firstStoreName,
                ]);
                $this->createResellerNotice((int) $reseller->id, $rendered['title'], $rendered['details'], $now);
            } else {
                $cleanReason = trim((string) $reason) !== '' ? trim((string) $reason) : 'Manually deactivated by admin';

                $reseller->update([
                    'status' => 0,
                    'deactivation_type' => self::TYPE_MANUAL,
                    'deactivated_at' => $now,
                    'deactivation_reason' => $cleanReason,
                ]);

                if ($affectStores) {
                    foreach ($reseller->stores as $store) {
                        $store->update([
                            'status' => 0,
                            'deactivation_type' => self::TYPE_MANUAL,
                            'deactivated_at' => $now,
                            'deactivation_reason' => $cleanReason,
                        ]);
                    }
                }

                $rendered = $this->renderNoticeTemplate('manual_deactivate', [
                    'name' => $reseller->name,
                    'store_name' => $firstStoreName,
                    'reason' => $cleanReason,
                ]);
                $this->createResellerNotice((int) $reseller->id, $rendered['title'], $rendered['details'], $now);
            }
        });

        $this->flushCaches([$reseller->id], $reseller->stores->all());
    }

    /**
     * Activate/Reactivate or manually Deactivate an individual Reseller Store.
     * Reactivating a store automatically reactivates its parent Reseller if deactivated.
     */
    public function changeStoreStatus(
        int $storeId,
        int $newStatus,
        ?string $reason = null,
        ?int $performedBy = null
    ): void {
        $store = ResellerStore::with('reseller')->findOrFail($storeId);
        $now = Carbon::now();

        DB::transaction(function () use ($store, $newStatus, $reason, $now) {
            $resellerName = $store->reseller?->name ?? 'রিসেলার';

            if ($newStatus === 1) {
                $store->update([
                    'status' => 1,
                    'deactivation_type' => null,
                    'deactivated_at' => null,
                    'deactivation_reason' => null,
                    'reactivated_at' => $now,
                ]);

                if ($store->reseller && (int) $store->reseller->status === 0) {
                    $store->reseller->update([
                        'status' => 1,
                        'deactivation_type' => null,
                        'deactivated_at' => null,
                        'deactivation_reason' => null,
                        'reactivated_at' => $now,
                    ]);
                }

                $rendered = $this->renderNoticeTemplate('store_activate', [
                    'name' => $resellerName,
                    'store_name' => $store->store_name,
                ]);
                $this->createResellerNotice((int) $store->reseller_id, $rendered['title'], $rendered['details'], $now);
            } else {
                $cleanReason = trim((string) $reason) !== '' ? trim((string) $reason) : 'Store manually deactivated by admin';

                $store->update([
                    'status' => 0,
                    'deactivation_type' => self::TYPE_MANUAL,
                    'deactivated_at' => $now,
                    'deactivation_reason' => $cleanReason,
                ]);

                $rendered = $this->renderNoticeTemplate('store_deactivate', [
                    'name' => $resellerName,
                    'store_name' => $store->store_name,
                    'reason' => $cleanReason,
                ]);
                $this->createResellerNotice((int) $store->reseller_id, $rendered['title'], $rendered['details'], $now);
            }
        });

        $this->flushCaches([(int) $store->reseller_id], [$store]);
    }

    /**
     * Bulk reactivate multiple resellers (and optionally their stores).
     */
    public function bulkReactivateResellers(
        array $resellerIds,
        bool $reactivateStores = true,
        ?int $performedBy = null
    ): int {
        $ids = array_values(array_unique(array_filter(array_map('intval', $resellerIds))));
        $count = 0;

        foreach ($ids as $id) {
            if (Reseller::whereKey($id)->exists()) {
                $this->changeResellerStatus($id, 1, null, $reactivateStores, $performedBy);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Bulk reactivate multiple reseller stores (and their parent resellers if inactive).
     */
    public function bulkReactivateStores(array $storeIds, ?int $performedBy = null): int
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $storeIds))));
        $count = 0;

        foreach ($ids as $id) {
            if (ResellerStore::whereKey($id)->exists()) {
                $this->changeStoreStatus($id, 1, null, $performedBy);
                $count++;
            }
        }

        return $count;
    }

    private function createResellerNotice(int $resellerId, string $title, string $details, Carbon $now): void
    {
        if ($resellerId <= 0) {
            return;
        }

        DB::table('notices')->insert([
            'reseller_id' => $resellerId,
            'notice_title' => $title,
            'notice_details' => $details,
            'notice_status' => 0,
            'reseller_status' => 'sepecifiq_reseller',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * Clear azanapi store approval & API credential caches when status changes.
     *
     * @param  array<int>  $resellerIds
     * @param  array<int, object>  $stores
     */
    private function flushCaches(array $resellerIds, array $stores = []): void
    {
        try {
            foreach ($resellerIds as $resellerId) {
                Cache::forget("azanapi:v1:reseller_approved_store:{$resellerId}");
            }

            foreach ($stores as $store) {
                $appId = trim((string) ($store->app_id ?? ''));
                $secretKey = trim((string) ($store->secret_key ?? ''));
                if ($appId !== '' && $secretKey !== '') {
                    $hash = md5($appId . ':' . $secretKey);
                    Cache::forget('azanapi:v1:reseller_api_cred:v4:' . $hash);
                    Cache::forget('azanapi:v1:reseller_api_cred:v5:' . $hash);
                }
            }
        } catch (\Throwable) {
            // Non-fatal if cache store is temporarily unreachable
        }
    }
}
