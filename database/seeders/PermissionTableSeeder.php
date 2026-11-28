<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            //Role
            [
                'group_name' => 'role',
                'permissions' => [
                    'role-list',
                    'role-create',
                    'role-edit',
                    'role-delete',
                ]
            ],

            //user
            [
                'group_name' => 'user',
                'permissions' => [
                    'user-list',
                    'user-create',
                    'user-edit',
                    'user-delete',
                ]
            ],

            //customers
            [
                'group_name' => 'customers',
                'permissions' => [
                    'customers-list',
                    'customers-create',
                    'customers-edit',
                    'customers-delete',
                    'customer-points'
                ]
            ],

            //suppliers
            [
                'group_name' => 'suppliers',
                'permissions' => [
                    'suppliers-list',
                    'suppliers-create',
                    'suppliers-edit',
                    'suppliers-delete'
                ]
            ],
            //resellers
            [
                'group_name' => 'resellers',
                'permissions' => [
                    'resellers-list',
                    'resellers-create',
                    'resellers-edit',
                    'resellers-delete'
                ]
            ],
            //delivery
            [
                'group_name' => 'delivery',
                'permissions' => [
                    'delivery-list',
                    'delivery-create',
                    'delivery-edit',
                    'delivery-delete',
                    'status'
                ]
            ],

            //calendar
            [
                'group_name' => 'calendar',
                'permissions' => [
                    'calendar-list',
                    'calendar-create',
                    'calendar-edit',
                    'calendar-delete'
                ]
            ],

            //quotations
            [
                'group_name' => 'quotations',
                'permissions' => [
                    'quotations-list',
                    'quotations-create',
                    'quotations-edit',
                    'quotations-delete'
                ]
            ],

            //transfer
            [
                'group_name' => 'transfer',
                'permissions' => [
                    'transfer-list',
                    'transfer-create',
                    'transfer-edit',
                    'transfer-delete',
                    'online-transfer-list',
                    'back-to-forward',
                    // 'transfer-received-online'
                ]
            ],

            //brands
            [
                'group_name' => 'brands',
                'permissions' => [
                    'brands-list',
                    'brands-create',
                    'brands-edit',
                    'brands-delete'
                ]
            ],

            //categories
            [
                'group_name' => 'categories',
                'permissions' => [
                    'categories-list',
                    'categories-create',
                    'categories-edit',
                    'categories-delete'
                ]
            ],

            //slider categories
            [
                'group_name' => 'slider-categories',
                'permissions' => [
                    'slider-categories-list',
                    'slider-categories-create',
                    'slider-categories-edit',
                    'slider-categories-delete'
                ]
            ],

            //promo categories
            [
                'group_name' => 'promo-categories',
                'permissions' => [
                    'promo-categories-list',
                    'promo-categories-create',
                    'promo-categories-edit',
                    'promo-categories-delete'
                ]
            ],

            //special categories
            [
                'group_name' => 'special-categories',
                'permissions' => [
                    'special-categories-list',
                    'special-categories-create',
                    'special-categories-edit',
                    'special-categories-delete'
                ]
            ],

            //home categories
            [
                'group_name' => 'home-categories',
                'permissions' => [
                    'home-categories-list',
                    'home-categories-create',
                    'home-categories-edit',
                    'home-categories-delete'
                ]
            ],

            //warehouses
            [
                'group_name' => 'warehouses',
                'permissions' => [
                    'warehouses-list',
                    'warehouses-create',
                    'warehouses-edit',
                    'warehouses-delete'
                ]
            ],

            //sitesettings
            [
                'group_name' => 'sitesettings',
                'permissions' => [
                    'sitesettings-list',
                    'sitesettings-create',
                    'sitesettings-edit',
                    'sitesettings-delete',
                    'site-update'
                ]
            ],

            //logo
            [
                'group_name' => 'logo',
                'permissions' => [
                    'logo-list',
                    'logo-create',
                    'logo-edit',
                    'logo-delete'
                ]
            ],

            //promo
            [
                'group_name' => 'promo',
                'permissions' => [
                    'promo-list',
                    'promo-create',
                    'promo-edit',
                    'promo-delete'
                ]
            ],

            //expense_categories
            [
                'group_name' => 'expense_categories',
                'permissions' => [
                    'expense_categories-list',
                    'expense_categories-create',
                    'expense_categories-edit',
                    'expense_categories-delete'
                ]
            ],

            //units
            [
                'group_name' => 'units',
                'permissions' => [
                    'units-list',
                    'units-create',
                    'units-edit',
                    'units-delete'
                ]
            ],

            //currencies
            [
                'group_name' => 'currencies',
                'permissions' => [
                    'currencies-list',
                    'currencies-create',
                    'currencies-edit',
                    'currencies-delete'
                ]
            ],

            //customer_groups
            [
                'group_name' => 'customer_groups',
                'permissions' => [
                    'customer_groups-list',
                    'customer_groups-create',
                    'customer_groups-edit',
                    'customer_groups-delete'
                ]
            ],

            //coupon
            [
                'group_name' => 'coupon',
                'permissions' => [
                    'coupon-list',
                    'coupon-create',
                    'coupon-edit',
                    'coupon-delete'
                ]
            ],

            //divisions
            [
                'group_name' => 'divisions',
                'permissions' => [
                    'divisions-list',
                    'divisions-create',
                    'divisions-edit',
                    'divisions-delete'
                ]
            ],

            //districts
            [
                'group_name' => 'districts',
                'permissions' => [
                    'districts-list',
                    'districts-create',
                    'districts-edit',
                    'districts-delete'
                ]
            ],

            //areas
            [
                'group_name' => 'areas',
                'permissions' => [
                    'areas-list',
                    'areas-create',
                    'areas-edit',
                    'areas-delete'
                ]
            ],

            //sales
            [
                'group_name' => 'sales',
                'permissions' => [
                    'sales-list',
                    'sales-create',
                    'sales-edit',
                    'sales-delete',
                    'redx-settlement',
                    'reselller-payment-permission',
                    'extra-delivery-charge',
                ]
            ],

            //Customers Payment
            [
                'group_name' => 'customers-payment',
                'permissions' => [
                    'customers-payment-list',
                    'customers-payment-create',
                    'customers-payment-edit',
                    'customers-payment-delete'
                ]
            ],

            //returns
            [
                'group_name' => 'returns',
                'permissions' => [
                    'returns-list',
                    'returns-create',
                    'returns-edit',
                    'returns-delete',
                    'return-product'
                ]
            ],

            //customer-refunds
            [
                'group_name' => 'customer-refunds',
                'permissions' => [
                    'customer-refunds-list',
                    'customer-refunds-create',
                    'customer-refunds-edit',
                    'customer-refunds-delete',
                ]
            ],

            //sliders
            [
                'group_name' => 'sliders',
                'permissions' => [
                    'sliders-list',
                    'sliders-create',
                    'sliders-edit',
                    'sliders-delete'
                ]
            ],

            //blogs
            [
                'group_name' => 'blogs',
                'permissions' => [
                    'blogs-list',
                    'blogs-create',
                    'blogs-edit',
                    'blogs-delete'
                ]
            ],

            //eutube
            [
                'group_name' => 'eutube',
                'permissions' => [
                    'eutube-list',
                    'eutube-create',
                    'eutube-edit',
                    'eutube-delete'
                ]
            ],

            //social_events
            [
                'group_name' => 'social_events',
                'permissions' => [
                    'social_events-list',
                    'social_events-create',
                    'social_events-edit',
                    'social_events-delete'
                ]
            ],

            //pages
            [
                'group_name' => 'pages',
                'permissions' => [
                    'pages-list',
                    'pages-create',
                    'pages-edit',
                    'pages-delete'
                ]
            ],

            //homeoffer
            [
                'group_name' => 'homeOffer',
                'permissions' => [
                    'homeoffer-list',
                    'homeoffer-create',
                    'homeoffer-edit',
                    'homeoffer-delete'
                ]
            ],

            //campaignoffer
            [
                'group_name' => 'campaignoffer',
                'permissions' => [
                    'campaignoffer-list',
                    'campaignoffer-create',
                    'campaignoffer-edit',
                    'campaignoffer-delete'
                ]
            ],

            //pop-up
            [
                'group_name' => 'pop-up',
                'permissions' => [
                    'pop-up-list',
                    'pop-up-create',
                    'pop-up-edit',
                    'pop-up-delete'
                ]
            ],

            //special-offers
            [
                'group_name' => 'special-offers',
                'permissions' => [
                    'special-offers-list',
                    'special-offers-create',
                    'special-offers-edit',
                    'special-offers-delete'
                ]
            ],

            //pos
            [
                'group_name' => 'pos',
                'permissions' => [
                    'pos-list',
                    'pos-create',
                    'pos-edit',
                    'pos-delete'
                ]
            ],

            //notifications
            [
                'group_name' => 'notifications',
                'permissions' => [
                    'notifications-list',
                    'notifications-create',
                    'notifications-edit',
                    'notifications-delete'
                ]
            ],

            //chart_acounts
            [
                'group_name' => 'chart_acounts',
                'permissions' => [
                    'chart_acounts-list',
                    'chart_acounts-create',
                    'chart_acounts-edit',
                    'chart_acounts-delete'
                ]
            ],

            //income
            [
                'group_name' => 'income',
                'permissions' => [
                    'income-list',
                    'income-create',
                    'income-edit',
                    'income-delete'
                ]
            ],

            //expense
            [
                'group_name' => 'expense',
                'permissions' => [
                    'expense-list',
                    'expense-create',
                    'expense-edit',
                    'expense-delete'
                ]
            ],

            //products
            [
                'group_name' => 'products',
                'permissions' => [
                    'products-list',
                    'products-create',
                    'products-edit',
                    'products-delete'
                ]
            ],

            //group-products
            [
                'group_name' => 'group-products',
                'permissions' => [
                    'group-products-list',
                    'group-products-create',
                    'group-products-edit',
                    'group-products-delete'
                ]
            ],

            //combo-products
            [
                'group_name' => 'combo-products',
                'permissions' => [
                    'combo-products-list',
                    'combo-products-create',
                    'combo-products-edit',
                    'combo-products-delete'
                ]
            ],

            //otp-adjustments
            [
                'group_name' => 'otp-adjustments',
                'permissions' => [
                    'otp-adjustments-list',
                    'otp-adjustments-create',
                    'otp-adjustments-edit',
                    'otp-adjustments-delete'
                ]
            ],

            //stock-notifications
            [
                'group_name' => 'stock-notifications',
                'permissions' => [
                    'stock-notifications-list',
                    'stock-notifications-create',
                    'stock-notifications-edit',
                    'stock-notifications-delete'
                ]
            ],

            //purchase
            [
                'group_name' => 'purchase',
                'permissions' => [
                    'purchase-list',
                    'purchase-create',
                    'purchase-edit',
                    'purchase-delete'
                ]
            ],

            //supplier-payment
            [
                'group_name' => 'supplier-payment',
                'permissions' => [
                    'supplier-payment-list',
                    'supplier-payment-create',
                    'supplier-payment-edit',
                    'supplier-payment-delete'
                ]
            ],

            //purchase-return
            [
                'group_name' => 'purchase-return',
                'permissions' => [
                    'purchase-return-list',
                    'purchase-return-create',
                    'purchase-return-edit',
                    'purchase-return-delete',
                    'add-purchase-return-by-single-product'
                ]
            ],

            //system_settings
            [
                'group_name' => 'system_settings',
                'permissions' => [
                    'system_settings-list',
                    'system_settings-create',
                    'system_settings-edit',
                    'system_settings-delete'
                ]
            ],

            //giftcard
            [
                'group_name' => 'giftcard',
                'permissions' => [
                    'giftcard-list',
                    'giftcard-create',
                    'giftcard-edit',
                    'giftcard-delete'
                ]
            ],

            //quantity_adjustments
            [
                'group_name' => 'quantity_adjustments',
                'permissions' => [
                    'quantity_adjustments-list',
                    'quantity_adjustments-create',
                    'quantity_adjustments-edit',
                    'quantity_adjustments-delete'
                ]
            ],

            //color
            [
                'group_name' => 'color',
                'permissions' => [
                    'color-list',
                    'color-create',
                    'color-edit',
                    'color-delete'
                ]
            ],

            //size
            [
                'group_name' => 'size',
                'permissions' => [
                    'product-size-list',
                    'product-size-create',
                    'product-size-edit',
                    'product-size-delete'
                ]
            ],

            //packet size
            [
                'group_name' => 'packet-size',
                'permissions' => [
                    'packet-size-list',
                    'packet-size-create',
                    'packet-size-edit',
                    'packet-size-delete'
                ]
            ],

            //tax
            [
                'group_name' => 'tax',
                'permissions' => [
                    'tax-list',
                    'tax-create',
                    'tax-edit',
                    'tax-delete'
                ]
            ],

            //inventory-reports
            [
                'group_name' => 'inventory-reports',
                'permissions' => [
                    'inventory-summary',
                    'low-inventory',
                ]
            ],

            //balance-reports
            [
                'group_name' => 'balance-reports',
                'permissions' => [
                    'income',
                    'expense',
                    'total-balance'
                ]
            ],

            //purchase-reports
            [
                'group_name' => 'purchase-reports',
                'permissions' => [
                    'report-by-purchase',
                    'report-by-product',
                    'report-by-item'
                ]
            ],

            //transfer-report
            [
                'group_name' => 'transfer-report',
                'permissions' => [
                    'transfer-report'
                ]
            ],

            //sales-reports
            [
                'group_name' => 'sales-reports',
                'permissions' => [
                    'report-by-sale',
                    'sale-report-by-product',
                    'sale-report-by-item'
                ]
            ],

            //product-quantity-alert
            [
                'group_name' => 'product-quantity-alert',
                'permissions' => [
                    'product-quantity-alert'
                ]
            ],

            //product-reports
            [
                'group_name' => 'product-reports',
                'permissions' => [
                    'product-reports'
                ]
            ],

            //adjustments-report
            [
                'group_name' => 'adjustments-report',
                'permissions' => [
                    'adjustments-report'
                ]
            ],

            //categories-report
            [
                'group_name' => 'categories-report',
                'permissions' => [
                    'categories-report'
                ]
            ],

            //brands-report
            [
                'group_name' => 'brands-report',
                'permissions' => [
                    'brands-report'
                ]
            ],

            //customer-report
            [
                'group_name' => 'customer-report',
                'permissions' => [
                    'customer-report'
                ]
            ],

            //supplier-report
            [
                'group_name' => 'supplier-report',
                'permissions' => [
                    'supplier-report'
                ]
            ],

            //search-history
            [
                'group_name' => 'search-history',
                'permissions' => [
                    'search-history'
                ]
            ],

            //review
            [
                'group_name' => 'review',
                'permissions' => [
                    'review-list',
                    'review-create',
                    'review-edit',
                    'review-delete'
                ]
            ],

            //faq — the action permissions plus one per storefront (App\Models\Faq::STOREFRONTS)
            [
                'group_name' => 'faq',
                'permissions' => [
                    'faq-list',
                    'faq-create',
                    'faq-edit',
                    'faq-delete',
                    'faq-savers',
                    'faq-eurasia',
                    'faq-azan',
                    'faq-savers-b2b',
                ]
            ],
        ];

        // 🔄 Loop through and create/update permissions
        foreach ($permissions as $permissionGroup) {
            $groupName = $permissionGroup['group_name'];

            foreach ($permissionGroup['permissions'] as $perm) {
                Permission::firstOrCreate(
                    [
                        'name'       => $perm,
                        'guard_name' => 'web',   // ✅ important
                    ],
                    [
                        'group_name' => $groupName,
                    ]
                );
            }
        }

        $superAdmin = \Spatie\Permission\Models\Role::where('name', 'SuperAdmin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions(Permission::all());
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
