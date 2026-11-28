<?php

declare(strict_types=1);

return [
    'site_name' => env('APP_NAME', 'satronga.com'),

    'queues' => [
        'sync' => env('WHOLESALER_SYNC_QUEUE', 'wholesaler_sync'),
        'routing' => env('ORDER_ROUTING_QUEUE', 'order_routing'),
        'webhooks' => env('RESELLER_WEBHOOK_QUEUE', 'reseller_webhooks'),
    ],

    'routing' => [
        'default_currency' => env('ROUTING_DEFAULT_CURRENCY', 'BDT'),
        'default_price_lock_minutes' => (int) env('ROUTING_PRICE_LOCK_MINUTES', 10),
        'default_max_slippage_percent' => (float) env('ROUTING_MAX_SLIPPAGE_PERCENT', 2.00),
        'health_window_minutes' => (int) env('ROUTING_HEALTH_WINDOW_MINUTES', 15),
        'health_penalty_failure_rate' => (float) env('ROUTING_HEALTH_PENALTY_RATE', 20.0),
        'min_healthy_score' => (float) env('ROUTING_MIN_HEALTHY_SCORE', 70.0),
        'stale_stock_hours' => (int) env('ROUTING_STALE_STOCK_HOURS', 24),
        'http_timeout_seconds' => (int) env('ROUTING_HTTP_TIMEOUT', 15),
    ],

    'deduplication' => [
        'auto_create_master_sku' => (bool) env('DEDUP_AUTO_CREATE_MASTER_SKU', true),
        'fuzzy_review_min_score' => (float) env('DEDUP_FUZZY_MIN_SCORE', 65.0),
        'fuzzy_auto_match_score' => (float) env('DEDUP_FUZZY_AUTO_SCORE', 95.0),
    ],

    'api_logs' => [
        'connection' => env('ACTIVITY_LOGGER_DB_CONNECTION', 'mysql2'),
        'table' => 'api_logs',
        'retention_days' => (int) env('API_LOGS_RETENTION_DAYS', 30),
        'max_payload_bytes' => 65536,
    ],

    'adapters' => [
        'internal_warehouse' => \App\Services\WholesalerRouting\Adapters\InternalWarehouseAdapter::class,
        'generic_rest' => \App\Services\WholesalerRouting\Adapters\GenericRestWholesalerAdapter::class,
    ],
];
