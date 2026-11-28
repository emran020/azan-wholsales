<?php

return [

    'driver' => env('SCOUT_DRIVER', 'meilisearch'),

    'prefix' => env('SCOUT_PREFIX', ''),

    'queue' => env('SCOUT_QUEUE', false),

    'after_commit' => false,

    'chunk' => [
        'searchable' => 500,
        'unsearchable' => 500,
    ],

    'soft_delete' => false,

    'identify' => env('SCOUT_IDENTIFY', false),

    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST', 'http://localhost:7700'),
        'key' => env('MEILISEARCH_KEY'),
        'index-settings' => [
            'products' => [
                'searchableAttributes' => ['name', 'sku', 'generic_name', 'brand_name', 'category_names'],
                'filterableAttributes' => [
                    'status',
                    'status_2',
                    'in_stock',
                    'brand_id',
                    'brand_name',
                    'generic_id',
                    'generic_name',
                    'product_type',
                    'group_display_type',
                    'category_ids',
                    'category_names',
                ],
                'sortableAttributes' => ['name', 'warehouse_quantity', 'price'],
            ],
        ],
    ],

];
