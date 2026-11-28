# Azan Wholesale / Eurasia Multi-Storefront ERP & Admin Panel (`azan-wholsales`)

> Comprehensive technical documentation generated from a full-codebase audit of `c:\laragon\www\azan-wholsales`.

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Technology Stack & Dependencies](#2-technology-stack--dependencies)
3. [System Architecture & Codebase Layout](#3-system-architecture--codebase-layout)
4. [Data Layer: Models, Database Schema, Migrations & Seeders](#4-data-layer-models-database-schema-migrations--seeders)
5. [Routing, Controllers, Middleware, Exports & Imports](#5-routing-controllers-middleware-exports--imports)
6. [Core Business Logic: Services, Repositories & Domain Workflows](#6-core-business-logic-services-repositories--domain-workflows)
7. [Multi-Provider AI Content Generation & Anti-Hallucination Platform](#7-multi-provider-ai-content-generation--anti-hallucination-platform)
8. [External Integrations, Couriers, Storage & Search](#8-external-integrations-couriers-storage--search)
9. [Background Jobs, Queues, Scheduled Tasks & Artisan Commands](#9-background-jobs-queues-scheduled-tasks--artisan-commands)
10. [Frontend, Admin UI, Observability & Service Providers](#10-frontend-admin-ui-observability--service-providers)
11. [Automated Test Suite](#11-automated-test-suite)
12. [Setup, Environment Variables & Operations](#12-setup-environment-variables--operations)
13. [Audit Findings: Bugs, Technical Debt & Security Notes](#13-audit-findings-bugs-technical-debt--security-notes)

---

## 1. Project Overview

`azan-wholsales` (internally also referenced as **`suadmin`**) is a large-scale **Laravel 12** monolithic admin panel and ERP platform powering multi-storefront e-commerce, wholesale distribution, retail Point-of-Sale (POS), pharmacy/medicine procurement, dropship reseller operations, marketplace synchronization (Daraz & partner APIs), courier fulfillment (RedX & GoPro/Paperfly), accounting, and AI-assisted product catalog authoring.

### Multi-Storefront & Multi-Warehouse Architecture

The platform manages shared inventory and catalog data across multiple storefronts (`web_id`) and physical/logical warehouses (`App\Constants\WareHouseType`):

| Identifier | Type | Value | Description |
|---|---|---|---|
| `web_id = 1` | Storefront | `SA_WEB` | **Savers Pharma** (`status`, `price`, `offer_price`) |
| `web_id = 2` | Storefront | `EU_WEB` | **Eurasia Supplies** (`status_2`, `price_2`, `offer_price_2`) |
| `web_id = 3` | Storefront | Azan | **Azan Wholesale** |
| `web_id = 4` | Storefront | Combined | Savers + Eurasia reporting scope |
| `web_id = 5` | Storefront | B2B | Savers B2B storefront |
| `warehouse_id = 1` | Warehouse | `ONLINE_SALES` | Central / Online Sales warehouse (multi-warehouse priority stock deduction in POS) |
| `warehouse_id = 2` | Warehouse | `AZAN_WHOLESALE` | Azan Wholesale |
| `warehouse_id = 3` | Warehouse | `EURASIA_SUPPLIES_WHOLESALE` | Eurasia Supplies Wholesale (mandatory invoice `reference_no`) |
| `warehouse_id = 4` | Warehouse | `DNCC_EURASIA` | DNCC Eurasia |
| `warehouse_id = 5` | Warehouse | `EURASIA_SUPPLIES` | Eurasia Supplies |
| `warehouse_id = 6` | Warehouse | `SH_DISTRIBUTION` | SH Distribution |

### Codebase Scale Summary

| Component | Location | Count |
|---|---|---|
| Eloquent Models | `app/Models/` | **174** (105 root, 52 `ResellerData/`, 8 `Ai/`, 5 `Campaign/`, 2 `SpecialOffer/`, 1 `Popup/`, 1 `Common/`) |
| Controllers | `app/Http/Controllers/` | **220** files (119 invokable, 98 multi-action/resource, 3 base/traits) |
| Services | `app/Services/` | **64** files (including 21 in `Services/Ai/`) |
| Repositories & Interfaces | `app/Repositories/` | **37** files (19 concrete classes, 18 interfaces) |
| Excel Exports / Imports | `app/Exports/`, `app/Imports/` | **62** exports / **2** imports |
| Route Files | `routes/` | **24** files (23 active, 1 unmounted `web-su.php`) |
| Form Requests / Middleware | `app/Http/Requests/`, `Middleware/` | **13** form requests / **9** middleware |
| Queue Jobs / Artisan Commands | `app/Jobs/`, `app/Console/Commands/` | **15** jobs / **7** commands |
| Observers / Traits / Constants | `app/Observers/`, `Traits/`, `Constants/` | **3** observers / **4** traits / **6** constants |
| Migrations / Seeders | `database/migrations/`, `seeders/` | **177** migrations / **67** seeders |
| Blade Views | `resources/views/` | **543+** templates across 26 admin modules |
| Automated Tests | `tests/` | **20** files (9 Feature, 11 Unit) |

---

## 2. Technology Stack & Dependencies

### Backend (`composer.json`)
- **Runtime & Framework:** PHP `^8.3`, Laravel `^12.0`, Laravel Breeze `^2.0`, Laravel Sanctum `^4.0` (local environment: Laragon with MySQL 8.0)
- **Auth & Auditing:** `spatie/laravel-permission ^6.0` (RBAC), `spatie/laravel-activitylog ^4.0` (dual-DB audit logs), `laravel/socialite ^5.6` (Facebook OAuth)
- **AI & Search:** `anthropic-ai/sdk ^0.48.0`, custom HTTP drivers for Google Gemini / OpenAI / Grok / OpenRouter / Groq, `laravel/scout ^11.4` + direct Meilisearch HTTP client
- **Files, Media, PDF & Spreadsheets:** `league/flysystem-aws-s3-v3 ^3.35`, `intervention/image ^2.7`, `barryvdh/laravel-dompdf ^3.0`, `maatwebsite/excel ^3.1`, `picqer/php-barcode-generator ^2.2`, `simplesoftwareio/simple-qrcode ^4.2`
- **Caching, Queues & Observability:** `predis/predis ^3.2`, `laravel/pulse ^1.7`, `barryvdh/laravel-debugbar ^3.9`
- **Testing:** `phpunit/phpunit ^11.0`, `mockery/mockery ^1.6`, `fakerphp/faker ^1.21`

### Internal Private Packages
1. **`eurasiasupplies/eurasia-core`** (local path repository `../../packages/eurasia-core`, PSR-4 `EurasiaCore\`):
   - Shared across `azanapi`, `eurapi`, `saversapi`, and `suadmin`.
   - Provides Daraz models (`DarazAccount`, `DarazCategoryMapping`, `DarazProductMapping`, `DarazOrderSync`, `DarazSyncLog`), Daraz services (`DarazClient`, `DarazProductSyncService`, `DarazOrderSyncService`), `CalculateWholesalePrice`, `InventoryReportRepository`, `HasBrandFeatures`, and `InteractsWithProductListing`.
2. **`eurasiasupplies/inventory-core`** (VCS `github.com/Eurasiasupplies/inventory-core`, branch `dev-feat/stock-serviec-implement`, PSR-4 `InventoryCore\`):
   - Provides `InventoryCore\Services\InventoryService::decreaseWithPriority()` for Warehouse 1 multi-warehouse priority stock deduction during POS checkout.

### Frontend (`package.json`, `webpack.mix.js`, `public/admin/`)
- **Active Admin Panel UI:** Legacy Bootstrap + jQuery 2.0.3 + jQuery UI + DataTables + Select2 + Redactor WYSIWYG + Chart.js + FullCalendar + Toastr served directly from `public/admin/`.
- **Asset Scaffolding:** Laravel Mix 6 compiles `resources/js/app.js` (Vue 2, Axios, Bootstrap 5) and `resources/sass/app.scss` to `public/js/app.js` and `public/css/app.css`. Tailwind v2 (`tailwind.config.js`, `resources/css/app.css`) and Breeze components exist for auth views, though `resources/css/app.css` is not currently wired in `webpack.mix.js`.

---

## 3. System Architecture & Codebase Layout

```mermaid
flowchart TB
    Browser["Admin / POS / Delivery-Man Users (Blade + jQuery + AJAX)"]
    API["External Callers (Daraz OAuth / Social Event API)"]

    subgraph App["Laravel 12 Monolith (azan-wholsales / suadmin)"]
        Bootstrap["bootstrap/app.php (Routes, Middleware, ActivityLogBatch, RBAC)"]
        Controllers["HTTP Layer (220 Controllers, 13 Form Requests, 62 Exports)"]
        Services["Domain Services (64) & Repositories (19)"]
        AI["AI Pipeline (RunSkill, 3 Drivers, Grounded Research & Verification)"]
        Observers["Eloquent Observers (Product, ProductPrice, ProductOrder)"]
        Jobs["Queues: su_api | daraz_sync | domain_* | default (15 Jobs)"]
        Scheduler["Cron Scheduler (routes/console.php, Asia/Dhaka)"]
        Pulse["Multi-App Laravel Pulse (AppExceptions & ExceptionsByApp)"]
    end

    subgraph Packages["Internal Packages"]
        EurasiaCore["eurasiasupplies/eurasia-core"]
        InvCore["eurasiasupplies/inventory-core"]
    end

    subgraph Data["Data & Infrastructure"]
        MySQL["MySQL Primary (eurasia)"]
        MySQL2["MySQL Logs (eurasia_logs / activity_log)"]
        Redis["Redis (Carts, Drafts, Locks, Search Cache, Queues)"]
        S3["AWS S3 (Private/Public Media + Variants)"]
        Meili["Meilisearch (products index)"]
    end

    subgraph External["Third-Party Services"]
        LLMs["Anthropic / Gemini / OpenAI / Grok / OpenRouter / Groq"]
        Daraz["Daraz Seller Center API"]
        Couriers["RedX & GoPro Courier (Paperfly)"]
        Partners["Reseller Stores / Rokomari / KireiBD / WordPress"]
    end

    Browser --> Bootstrap --> Controllers --> Services
    API --> Bootstrap
    Services --> AI --> LLMs
    Services --> Observers --> Jobs
    Scheduler --> Jobs
    Services --> EurasiaCore & InvCore
    Services --> MySQL & MySQL2 & Redis & S3 & Meili
    Jobs --> Daraz & Partners & LLMs
    Services --> Couriers
    App --> Pulse
```

### Directory Layout

```text
azan-wholsales/
├── app/
│   ├── Actions/Ai/           # RunSkill.php (single AI execution gateway)
│   ├── Console/Commands/     # 7 Artisan commands (Daraz, S3 migrations, Reseller, AI policy)
│   ├── Constants/            # ActionType, HistoryLogReference, PrimaryRolePlay, RouteNames, TransferStatus, WareHouseType
│   ├── Contracts/            # FileManagerServiceInterface, FileRepositoryInterface, S3UploadServiceInterface
│   ├── Data/                 # Readonly DTOs for ActivityLog & AI (AiResult, AiUsage, Source/Fact/IngredientVerification)
│   ├── Exports/              # 62 Maatwebsite Excel export classes
│   ├── Helper/ & Helpers/    # Legacy File trait & autoloaded global helpers.php
│   ├── Http/
│   │   ├── Controllers/      # 220 files across 19 domain namespaces + root legacy controllers
│   │   ├── Middleware/       # ActivityLogBatchMiddleware + 8 standard overrides
│   │   └── Requests/         # 13 Form Request classes
│   ├── Imports/              # ImportProduct, SkuStockImport
│   ├── Jobs/                 # 15 queued jobs (AI, Daraz, Resellers, Rokomari, KireiBD, WP, BeautyHub)
│   ├── Livewire/Pulse/       # Custom multi-app Pulse Livewire cards
│   ├── Models/               # 174 models (core, Ai/, Campaign/, Popup/, SpecialOffer/, Common/, ResellerData/)
│   ├── Observers/            # ProductObserver, ProductPriceObserver, ProductOrderObserver
│   ├── Providers/            # App, Ai, FileManagement, Auth, Event, Route, Broadcast providers
│   ├── Pulse/ & Recorders/   # Custom Pulse exception recorders
│   ├── Repositories/         # 19 repositories + 18 contracts/interfaces
│   ├── Services/             # 64 services across Sales, POS, Purchase, MedicinePurchase, Transfer, AI, S3, Couriers, APIs
│   ├── Traits/               # HasS3Upload, ManagesProductS3Uploads, RecordsProductActivity, ImageUpload
│   └── View/Components/      # Breeze AppLayout & GuestLayout
├── bootstrap/app.php         # Laravel 11/12 style application & middleware bootstrap
├── config/                   # 24 config files (notably ai.php, file-manager.php, redx.php, pulse.php, activitylog.php)
├── database/
│   ├── factories/            # UserFactory
│   ├── migrations/           # 177 migrations
│   └── seeders/              # 67 seeders + CSV data files
├── docs/                     # S3 product image & model column migration runbooks/reports
├── public/                   # Web root, admin template assets, sample CSV, exposed rdb.php (see Section 13)
├── resources/                # 543+ Blade views, JS/SCSS/CSS, translations
├── routes/                   # 24 modular route files (23 mounted, web-su.php unmounted)
└── tests/                    # 9 Feature tests + 11 Unit tests (isolated in-memory SQLite)
```

### Three Eras of Application Architecture

Because the codebase evolved over several years, three distinct patterns coexist:
1. **Era 1 — Legacy Monolithic Resource Controllers (`app/Http/Controllers/*.php`):** Large multi-action controllers (`SaleController`, `ProductController`, `PurchaseController`, `ResellerController`, `CustomerController`) combining CRUD, PHP session-backed cart AJAX, inline `$request->validate(...)`, and PDF/Excel rendering; permissions enforced in `__construct()`.
2. **Era 2 — Invokable Single-Action Refactoring (`Sales\*`, `Purchase\*`, `Transfer\*`, `Pos\*`, `Product\*`, `Adjustment\*`, `FrontEnd\*`):** Gradual strangler-fig replacement of legacy endpoints using invokable controllers, Repositories, and Redis-backed carts (`*CacheRemove` / `*CacheDestroy`). Several routes in `purchase.php` and `transfer.php` override `Route::resource` actions at the bottom of the route file.
3. **Era 3 — Modern Strictly-Typed Feature Modules (`Ai\*`, `Daraz\*`, `ActivityLog\*`, `Category\BulkCategory*`, `MedicinePurchase\*`):** `declare(strict_types=1)`, dedicated Form Requests, Contracts/DTOs, clean Services/Repositories, and route-level `can:` middleware.

---

## 4. Data Layer: Models, Database Schema, Migrations & Seeders

### Dual-Database Architecture
- **`mysql` (Default):** Main application database (`DB_DATABASE`, default `eurasia`).
- **`mysql2` (Activity Logs):** Dedicated audit database (`ACTIVITY_LOGGER_DB_DATABASE`, default `eurasia_logs`) storing `activity_log`. `App\Models\ActivityLog` extends Spatie's `Activity` model and overrides `newRelatedInstance()` and `newMorphTo()` so polymorphic `subject` and `causer` models automatically resolve on the primary `mysql` connection without cross-DB errors.

### Domain Model Inventory (174 Models)

| Domain | Count | Key Models & Highlights |
|---|---|---|
| **Catalog & Products** | 19 | `Product` (`product_type`: `1`=Single, `2`=Group, `3`=Combo, `4`=Medicine; `SoftDeletes`, `HasS3Upload`), `Category`, `Brand` (`HasBrandFeatures`), `ProductPrice` (holds per-warehouse prices **and** `quantity`), `ProductQuantity`, `ProductImage`, `ProductColor`, `ProductSize`, `ProductUnit`, `ProductAvailability`, `ManufactureCountry`, `ProductCode`, `RelatedProduct`, `GroupProduct`, `ComboProduct`, `ComboProductsList`, `PacketSize`, `AddToCart`, `ProductWishlist`. |
| **Pharmacy / Medicine** | 3 | `Generic` (`is_controlled`, `is_antibiotics`, `category_generic` pivot), `ProductForm` (EN/BN dosage forms), `Prescription` (private S3 uploads; statuses `pending`/`reviewing`/`approved`/`rejected`/`completed`). Medicine products extend `products` with `generic_id`, `product_form_id`, `cold_chain`, `pack_size`, `box_size`, `strength`, `age_restriction_enabled`, `pack_label`. |
| **Inventory & Transfers** | 10 | `Warehouse`, `Common\StockHistory` (unified stock ledger), `Transfer`, `TransferItem`, `StockMismatch` (`lost`/`expired`/`damage`/`both`), `QuantityAdjustment`, `QuantityAdjustmentItem`, `AdjustmentOtp`, `StockCount`, `StockNotify`. |
| **Sales, POS & Returns** | 11 | `ProductOrder` (registers `ProductOrderObserver`, cascades soft-deletes to `order_items`), `ProductOrderItem`, `TempProductOrder`, `TempProductOrderItem` *(class typo: `TempTempProductOrderItem`)*, `ProductReturn`, `ProductReturnItem`, `TemporaryOrderReturnItems`, `Quotation`, `QuotationItem`, `Suspense` & `SuspenseItem` (held POS carts). |
| **Purchases** | 5 | `Purchase` (supports standard & `TYPE_MEDICINE`), `PurchaseItem` (extended with `batch_no`, `exp_date`, TP, VAT, MPO/F/R discounts, `free_qty`, `medicine_packaging` JSON), `PurchaseReturn`, `PurchaseReturnItem`, `ProductReceived`. |
| **People & Geography** | 17 | `User` (`HasRoles`), `Customer`, `CustomerAddress`, `CustomerGroup`, `CustomerPoint`, `Supplier`, `Reseller`, `ResellerStore`, `ResellerStoreAddress`, `ResellerInvoice`, `ResellerPayment`, `ResellerPaymentReceive`, `PaymentInfo`, `Country`, `Division`, `District`, `Area`. |
| **Accounting & Finance** | 12 | `CustomerPayment`, `WholesaleCustomerPaymentHistory`, `ResellerPaymentHistory`, `ResellerPaymentout`, `CustomerRefund`, `SupplierPayment`, `Income`, `Expense`, `ExpenseCategory`, `ChartItem`, `TaxRate`, `Currency`. |
| **Delivery & Couriers** | 4 | `ProductDelivery`, `ExtraDeliveryCharge`, `RedxSettlement`, `RedxSettlementItem`. RedX & Paperfly/GoPro fields also live on `product_orders`. |
| **AI Platform (`Models\Ai\`)** | 8 | `AiProvider` (encrypted `api_key`), `AiSetting`, `AiSkill`, `AiSkillVersion`, `AiRequest`, `AiBudget`, `AiModelPrice`, `AiDraft`. |
| **Campaigns, Offers & CMS** | 26 | `Campaign\*` (5: `CampaignOffer`, `CampaignOfferBanner`, `CampaignOfferProduct`, `CampaignPromo`, `CampaignSpecialOffer`), `SpecialOffer\*` (2), `Popup\Popup`, `Slider`, `SliderCategory`, `PromoAd`, `PromoCategory`, `Homeoffer`, `Coupon`, `Review`, `Faq` (storefront-scoped EN/BN), `Blog`, `Page`, `EurTube`, `SocialEvent`, `Newsleter`, `SiteSetting`, `SiteSettingDetails`, `SiteUri`, `SystemSetting`, `SearchHistory`. |
| **Platform Infrastructure** | 3 | `ActivityLog` (`mysql2`), `File` (polymorphic S3 `files` table), `RecordLock`. |
| **Reseller Mirror (`ResellerData\`)** | 52 | 47 mirrored core models + 5 reseller-portal models (`ResellerInfo`, `ResellerStoresInfo` [actively used by Reseller/Rokomari APIs & jobs], `ResellerStoreImage`, `ResellerLandingSettings`, `ResellerProduct`). |
| **External / Stubs** | 4 local + 5 pkg | **Daraz (in `EurasiaCore\Models\Daraz\`):** `DarazAccount`, `DarazCategoryMapping`, `DarazProductMapping`, `DarazOrderSync`, `DarazSyncLog`. **Local legacy/duplicate stubs:** `Customer copy.php`, `CroupProduct.php`, `Inventory.php`, `Newsdaa.php`. |

### Migrations Evolution (177 Files)
1. **2014–2022 (70 migrations):** Core ERP/POS/e-commerce schema (catalog, warehouses, geography, customers, resellers, suppliers, orders, purchases, transfers, quotations, adjustments, accounting, CMS, Spatie RBAC).
2. **2023–2025 (10 migrations):** Pages, Laravel Pulse tables, cart, slider/promo categories, reviews, `reseller_stores`, `stock_histories`.
3. **Apr–Sep 2026 (56 migrations):** Online transfers & `stock_mismatches`, `record_locks`, wholesale/reseller payment histories, unified `files` table (S3 migration), full Pharmacy/Medicine domain (`generics`, `product_forms`, `prescriptions`, medicine columns, batch/expiry), RedX settlements, `product_codes`, and the 8-table AI platform (`ai_*`).
4. **Oct–Nov 2026 (41 migrations):** `customer_refunds`, `extra_delivery_charges`, Paperfly columns, medicine purchase pricing/packaging columns, multi-storefront `web_id` rollout across catalog/marketing/FAQs/brands, `reseller_api_consumption_logs`, reseller inactivity tracking & `notices`/`notice_reads`, dual-DB `activity_log` on `mysql2`, 5 `daraz_*` tables (`2026_11_23`), and bulk category import permissions (`2026_11_24`).

### Seeders (67 Files)
- **`DatabaseSeeder`:** Orchestrates 30 base seeders (`PermissionTableSeeder`, `UserTableSeeder`, settings, CMS, attributes, warehouses, Bangladesh geography, customers/suppliers, coupons, tax rates, currencies).
- **`PermissionTableSeeder`:** Seeds ~282 `web`-guard permissions across 75 groups and assigns all to `SuperAdmin`. Newer modules (Medicine, RedX, AI, Activity Logs, Daraz, Bulk Category Import) also seed permissions inside their migrations or `AiSeeder`.
- **`AiSeeder`:** Standalone seeder creating 12 AI permissions, 6 disabled providers, global AI settings (`ai_enabled=0`), Anthropic model prices, and 5 initial published skills.
- **CSV Data-Sync Seeders:** `BrandLogoDescriptionSyncSeeder` and `ProductContentSyncSeeder`.

### Observers, Traits & Constants
- **Observers (`app/Observers/`):**
  - `ProductObserver` (`AppServiceProvider`): Dispatches `SyncDarazProductJob` (`afterCommit()`) when mapped product fields (`name`, `description`, `short_description`, `status_2`, `weight`, `brand_id`, `product_type`, `wholesale_price`) change.
  - `ProductPriceObserver` (`AppServiceProvider`): Dispatches `SyncDarazStockJob` on any warehouse quantity change and `SyncDarazProductJob` (`priceOnly: true`) on Warehouse 1 `price_2`/`offer_price_2` change; records low-stock threshold crossings (`<= 5`) and purchase increments into `stock_notifications`.
  - `ProductOrderObserver` (`ProductOrder::boot()`): Logs order `created`, `status_changed`, `payment_updated`, `updated`, and `deleted` diffs to `activity_log` (`mysql2`).
- **Traits (`app/Traits/`):** `HasS3Upload` (21 models), `ManagesProductS3Uploads`, `RecordsProductActivity`, `ImageUpload` (legacy local disk).
- **Constants (`app/Constants/`):** `ActionType`, `HistoryLogReference`, `PrimaryRolePlay`, `RouteNames`, `TransferStatus`, `WareHouseType`.

---

## 5. Routing, Controllers, Middleware, Exports & Imports

### Bootstrap & Middleware (`bootstrap/app.php`)
- **Middleware Stack:** Global (`TrustProxies` with `$proxies = '*'`, `PreventRequestsDuringMaintenance`, `ValidatePostSize`, `TrimStrings`, `ConvertEmptyStringsToNull`); `web` appends **`ActivityLogBatchMiddleware`** (wraps every web request in `LogBatch::startBatch()` / `endBatch()` for unified `batch_uuid` audit grouping); `api` appends `throttle:api` (60 req/min).
- **Middleware Aliases:** Standard Laravel aliases + Spatie Permission aliases (`role`, `permission`, `role_or_permission`).
- **API Auth Errors:** Custom JSON `401` handler on `api/*` returning `{status_code: 401, success: false, message: 'Unauthenticated.'}`.

### All 24 Route Files (`routes/`)

| Route File | Prefix | Middleware / Permissions | Functional Scope |
|---|---|---|---|
| `web.php` | `/` & `/admin` | `auth` on `/admin`; controller `permission:*` | Dashboard, Settings (brands, categories, bulk category import, generics, product forms, warehouses, taxes, coupons, geo, system/site settings), Frontend CMS (sliders, blogs, EuTube, events, pages, offers, campaigns, popups, special offers, FAQs), POS resource, RedX parcel/areas. Requires 19 sub-route files. |
| `web-su.php` | *(Unmounted)* | Legacy snapshot | Older duplicate of `web.php` not loaded anywhere in `bootstrap/app.php`. |
| `api.php` | `/api` | `api`, `throttle:api` | Only 2 active unauthenticated endpoints: `POST /api/socialevents/create` and `GET /api/callback` (Daraz OAuth fallback). No active Sanctum routes. |
| `auth.php` | `/` | `guest` / `auth` | Laravel Breeze login, register, password reset, email verification, logout. |
| `channels.php` | Broadcast | Auth closure | `App.Models.User.{id}` private channel. |
| `console.php` | CLI / Cron | N/A | `inspire` + 3 scheduled jobs (`Asia/Dhaka`). |
| `account.php` | `/admin` | `auth` + controller perms | `chart_acounts`, `income`, `expense` resources & AJAX lookups. |
| `activityLog.php` | `/admin/activity-logs` | `permission:activity-log-list` / `SuperAdmin` | Invokable index, show, and `DELETE /clean` pruning. |
| `ai.php` | `/admin/ai` | Route-level `can:ai-*` | Providers, skills & versioned prompts, drafts approval queue, usage/cost analytics, inline `POST /generate/text`, global AI settings. |
| `daraz.php` | `/admin/daraz` | Route-level `can:daraz-*` | Settings, OAuth flow, token refresh, category mappings, product sync/import, bulk price recalc, order sync, sync logs. |
| `delivery.php` | `/admin` | `auth` + controller perms | `delivery` (`ProductDeliveryController`) & `delivery_man` portal (`DeliveryManController`). |
| `medicinePurchase.php` | `/admin/medicine-purchase` | `permission:medicine-purchase-*` | Dedicated pharma purchase CRUD, search, draft autosave, PDF/challan print. |
| `people.php` | `/admin/people` | `auth` + controller perms | Roles, users, suppliers + payments, customers + points + payments, resellers + stores + addresses + notices + inactivity reactivation + invoices + payment-out. |
| `pos.php` | `/admin/pos` | `auth` + controller perms | Hybrid legacy (`PosController`) + refactored Redis POS (`Pos\*` invokables), suspended sales, receipts, coupons/shipping. |
| `prescription.php` | `/admin/prescriptions` | `auth` only *(no permission check)* | Prescription list, show, status update, delete. |
| `product.php` | `/admin` | `auth` + mixed perms | Products, group/combo/medicine products, CSV & SKU stock import/export, multi-site publish/unpublish, product 360-degree detail hub + exports, barcode labels, quantity adjustments + OTP, stock notify, search history. |
| `purchase.php` | `/admin` | `auth` + mixed perms | `purchase` resource (CRUD overridden by `Purchase\*` invokables), payments, quotation-to-purchase, invoice purchase returns. |
| `purchaseReturn.php` | `/admin` | `auth` + controller perms | `purchase-return` resource, invoice/single-product returns, supplier payment edits. |
| `quotation.php` | `/admin` | `auth` + controller perms | `quotations` resource, cart AJAX, PDF & Excel exports. |
| `reports.php` | `/admin/report` | `auth` + controller perms | Balance, income, expense, inventory, low-inventory, purchase, sales, profit, product, return, alerts, adjustment, transfer, category, brand, customer, supplier, staff reports (web, PDF, Excel). |
| `return.php` | `/admin` | `auth` + controller perms | `returns` resource, order & single-product returns. |
| `review.php` | `/admin/reviews` | `auth` + controller perms | Product reviews CRUD & moderation. |
| `sales.php` | `/admin/sales` | `auth` + mixed perms | Legacy `SaleController`, refactored `Sales\*` invokables, RedX & Paperfly/GoPro dispatch, RedX settlements, `Sales\Refund\*`, `Sales\ExtraDeliveryCharge\*`, `RecordLockController`, invoice exports. |
| `transfer.php` | `/admin` | `auth` + mixed perms | `transfer` resource (CRUD overridden by `Transfer\*` invokables), transfer lifecycle, Online Transfers & Online Transfer Adjustments. |

### Controllers, Form Requests, Exports & Imports
- **Controllers (`app/Http/Controllers/`):** 70 legacy root controllers + 147 sub-namespaced controllers across `Sales/` (32), `FrontEnd/` (25), `Transfer/` (21), `Report/` (12), `Product/` (11), `Purchase/` (10 + `BaseAction`), `Auth/` (8), `Ai/` (6), `Pos/` (5 + `ResolvesSalePrice`), `ActivityLog/` (3), `Adjustment/` (3), `Category/` (3), `Customer/` (2), `Daraz/` (1), `MedicinePurchase/` (1), `Payments/Customer/` (1), `Prescription/` (1), `Redx/` (1), `Review/` (1). No `app/Http/Resources/` directory exists (JSON is returned ad-hoc).
- **Form Requests (13):** `StoreStockMismatchRequest`, `ActivityLog\{Clean,Filter}ActivityLogRequest`, `Ai\{StoreAiSkillVersion,UpdateAiProvider}Request`, `Auth\LoginRequest`, `Category\{Filter,Assign,Remove}BulkCategory*Request`, `MedicinePurchase\{SaveMedicinePurchaseDraft,StoreMedicinePurchase}Request`, `Sales\{StoreCustomerRefund,StoreProductReturn}Request`.
- **Excel Exports (62 in `app/Exports/`):** 59 implement `FromView`, 2 `FromCollection` (`OnlineTransferExport`, `ProductStockBySkuExport`), and 1 `FromArray` (`ResellerPaymentOutMainSheet`). Cover Sales/Invoices (10), Products/Stock History (13), Inventory/Adjustments (5), Purchases (4), Transfers (2), Quotations (2), Customers/Payments (7), Resellers/Statements/Payouts (7), Suppliers/Payments (6), Accounting (3), Taxonomy/Search (3).
- **Excel Imports (2 in `app/Imports/`):** `ImportProduct` (bulk product creation + warehouse price initialization + Meilisearch indexing + activity logging) and `SkuStockImport` (SKU spreadsheet reader).

---

## 6. Core Business Logic: Services, Repositories & Domain Workflows

### Sales, Pricing, Returns & Double-Entry Refunds
- **Order Creation & Editing (`OrderCreateService`, `OrderUpdateService`, `NewOrderUpdateService`, `UpdateProductService`):**
  - Supports legacy PHP session carts and modern Redis carts (`invoice:{uid}_{customerId}_SAVERS`, `invoice:{uid}:{orderId}`).
  - **Pricing Hierarchy (`UpdateProductService::calculateSalePrice`):** Reseller `wholesale_price` → Warehouse 1 active web-specific special price (`special_price_eu`/`sh` within time window) → active offer price (`offer_price_2`/`offer_price`) → base price (`price_2`/`price`).
  - Handles Type-3 Combo products by unpacking component items via `offer_quantity`, enforces mandatory `reference_no` for Warehouse 3, manages per-customer `ProductCode` mappings, and supports reseller dropship pricing (`customer_price`, `reseller_discount`, `customer_shipping_charge`).
- **Sales Returns (`ProductReturnService`):** Restores stock (including Combo components), updates `ProductOrderItem` return status (`0` full / `2` partial), recalculates totals immediately on unpaid orders (`payment_status == 0`), and defers paid-order financial adjustments to `CustomerRefundService`.
- **Customer Refunds (`CustomerRefundService`, `CustomerRefundRepository`):** Uses pessimistic `lockForUpdate()` on `ProductOrder`. Computes refundable caps across retail, reseller direct, and dropship (`delivary_method === 1`) orders, proportionally splits wholesale vs. retail refunds on dropship orders, applies LIFO reductions to `CustomerPayment`, and writes negative `ResellerPayment` profit clawbacks (`row_type = 'adjustment'`).
- **Extra Delivery Charges (`ExtraDeliveryChargeRepository`):** Transactionally adds/edits/deletes extra courier charges with `lockForUpdate()`, re-sequencing cumulative `old_shipping_charge` → `total_shipping_charge` chains and recalculating `ProductOrder` totals/due/payment status.

### Point of Sale (POS)
- **Two-Generation POS:** Warehouse 1 (or `null`) routes to the modern Redis-backed POS (`GetPosController` → `new-create.blade.php`, `PosCacheService` with 3600s TTL and one-time session migration); other warehouses use the legacy POS (`PosController` → `old-create.blade.php`).
- **Checkout (`PosOrderCreateService`):** Supports split multi-method payments, validates `totalPaid <= grandTotal + 0.009`, calculates shipping via `ShippingChargeService` (Warehouse 1 only; Dhaka `district_id = 65` vs. outside Dhaka free-shipping thresholds per `web_id`), and delegates Warehouse 1 stock deduction to `InventoryCore\Services\InventoryService::decreaseWithPriority()`.

### Purchasing & Dedicated Medicine Purchase Engine
- **Standard Purchases (`PurchaseService`, `PurchaseCartService`, `CartUpdateService`, `PurchaseReturnService`, `PurchaseRepository`):** Transactionally increments/decrements `ProductPrice` stock, recalculates weighted average `Product.cost_price` across non-deleted `PurchaseItem` rows, updates `SupplierPayment`, and records `StockHistory`.
- **Pharmacy / Medicine Purchases (`MedicinePurchaseCalculator`, `MedicinePurchasePackaging`, `MedicinePurchaseDraftService`, `MedicinePurchaseRepository`, `MedicineProductRepository`):**
  - **Pricing Formula (`MedicinePurchaseCalculator`):**
    - `TP amount = TP × qty` (TP stored with 6-decimal precision)
    - `F.Disc = TP amount × F.Disc%`; `R.Disc` capped to `TP amount − F.Disc`
    - `VAT = TP × (qty + (vat_on_free ? free_qty : 0)) × VAT%`
    - `Line Amount = TP amount − R.Disc − F.Disc + VAT`
    - `Unit Cost = Line Amount / (qty + free_qty)` (free units dilute landed unit cost)
    - Invoice-level `MPO discount` (`percent` or `flat`) applies to net TP only (VAT remains payable), with whole-integer `grand_total` rounding.
  - **Immutable Packaging Snapshots (`MedicinePurchasePackaging`):** Converts box/pack/strip hierarchies into base units and persists an immutable `medicine_packaging` JSON snapshot (`box_qty`, `strip_qty`, `box_tp`, `strip_tp`) on `purchase_items` so historical invoices/challans survive later product edits.
  - **Autosave Drafts:** Redis key `medicine_purchase:draft:{uid}` (12h TTL, up to 500 line items).
  - **Medicine SKUs:** `MedicineProductRepository` scopes strictly to `product_type = 4` and auto-generates sequential `MED-{N}` SKUs.

### Inventory, Transfers & Stock Auditing
- **Transfers (`TransferService`, `TransferCacheService`):** Transactional inter-warehouse transfers with `departure` + `received` paired `StockHistory` logs, Online Transfer forwarding/receiving, and Online Transfer Adjustment reconciliation with `StockMismatch` (`lost`/`expired`/`damage`/`both`) verification.
- **Adjustments & Locking:** `AdjustmentCartService` (Redis cart + OTP verification workflow); `RecordLockService` for concurrent edit locks on sales.
- **Catalog Bulk Tools:** `BulkCategoryImportRepository` (rich multi-filter product selection + chunked transactional `attach`/`sync`/`remove` with `lockForUpdate()`) and `GenericRepository::syncCategoriesForGenericProducts()`.
- **Reseller Inactivity Lifecycle (`ResellerInactivityService`):** Auto-deactivates resellers/stores with no valid orders (`order_status != 0`) for `N` days past grace period, tracks customizable EN/BN `notices` & `notice_reads`, supports bulk reactivation, and invalidates `azanapi:v1:reseller_*` Redis caches.
- **Activity Logging (`RecordActivityLog`, `ActivityLogRepository`, `ActivityLogData`):** Invokable global audit service (`record_activity()` helper) that captures request metadata, recursively redacts sensitive keys (`password`, `token`, `secret`, `api_key`, etc.), computes before/after diffs (`RecordActivityLog::diff()`), groups multi-model writes under a request `batch_uuid`, and persists to `mysql2`.

---

## 7. Multi-Provider AI Content Generation & Anti-Hallucination Platform

The AI module (`app/Services/Ai/`, `app/Actions/Ai/RunSkill.php`, `app/Models/Ai/`, `config/ai.php`) provides governed, grounded AI content generation for products and pharmaceutical generics.

### Supported Providers & Drivers

| Provider Key | Driver Class | Free Tier | Key Resolution |
|---|---|---|---|
| `anthropic` | `AnthropicDriver` (`anthropic-ai/sdk`, prompt caching + adaptive thinking) | No | DB encrypted `api_key` → `AI_ANTHROPIC_API_KEY` / `ANTHROPIC_API_KEY` |
| `gemini` | `GeminiDriver` (REST `v1beta`, `google_search` + `url_context` grounding) | Yes | DB encrypted `api_key` → `AI_GEMINI_API_KEY` |
| `openai` | `OpenAiCompatibleDriver` (`/chat/completions` + strict `json_schema`) | No | DB encrypted `api_key` → `AI_OPENAI_API_KEY` |
| `grok` | `OpenAiCompatibleDriver` (xAI) | No | DB encrypted `api_key` → `AI_GROK_API_KEY` |
| `openrouter` | `OpenAiCompatibleDriver` (`:free` models supported) | Yes | DB encrypted `api_key` → `AI_OPENROUTER_API_KEY` |
| `groq` | `OpenAiCompatibleDriver` | Yes | DB encrypted `api_key` → `AI_GROQ_API_KEY` |

- **Master Kill-Switch:** `ai_enabled` in `ai_settings` defaults to `false`. Every AI feature degrades cleanly when disabled or unconfigured.
- **Immutable Prompt Versioning:** `AiSkill` + `AiSkillVersion` preserve prompt cache prefixes; editing a skill always creates a new version, and the currently published version cannot be deleted.
- **5 Seeded Skills:** `product.description`, `product.short_description`, `product.specifications`, `product.warning` (enforces pharmacy guardrails & physician/pharmacist referral for medicines), and `generic.brief_description` (clinical generic fields intentionally have no AI skill).

### Grounded Generation & Anti-Hallucination Pipeline (`RunSkill`)

```mermaid
flowchart LR
    Input["Form / Job Input"] --> Strip["Strip Client Research Keys"]
    Strip --> Budget1["BudgetGuard (Global / Feature / User)"]
    Budget1 --> Research["ProductResearch (Gemini + Google Search & URL Context)"]
    Research --> Verify["FactEvidence + ProductSourceVerifier + IngredientSourceVerifier (SSRF-Safe)"]
    Verify --> Trans["IngredientTranslator (Verbatim English INCI)"]
    Trans --> Budget2["Re-check BudgetGuard"]
    Budget2 --> Writer["Writer LLM (AiClient: Pinned/Default Provider)"]
    Writer --> Policy["ProductDescriptionPolicy + DescriptionDuplicateCheck (5-gram Jaccard >= 0.6)"]
    Policy -->|Pass| Format["AiHtmlSanitizer + ProductDescriptionFormatter"]
    Policy -->|Fail / Budget / Unmatched| Fallback["ProductDescriptionFallback (best_effort + Editor Warning)"]
    Format & Fallback --> Log["CostCalculator -> ai_requests Ledger"]
    Log --> Out["Inline Modal Review OR Queued AiDraft Approval Queue"]
```

- **SSRF Protection (`IngredientSourceVerifier` / `ProductSourceVerifier`):** Blocks `file://`, `localhost`, private/reserved IPs, credentials in URLs, non-standard ports, and redirects to private networks when fetching manufacturer pages to verify claims and verbatim ingredient lists.
- **Strict Fact & Ingredient Rules:** Ingredient lists require `complete: true` and `source_kind: 'official_manufacturer'`, no truncation/ellipses, and exact numeric preservation during English translation.
- **Duplicate Detection (`DescriptionDuplicateCheck`):** Flags near-duplicate outputs (5-word shingle Jaccard similarity ≥ 0.6) against recent products/drafts and all same-brand/same-category siblings.
- **Two Execution Modes:**
  1. **Inline (`AiTextController` + `<x-ai.generate-button>`):** Mounted across 10 product/generic forms; scrapes unsaved form context, runs synchronously, displays sources + Google Search suggestions + safety notices in `#ai-review-modal`, and blocks `NEEDS_HUMAN` from entering form fields.
  2. **Queued (`App\Jobs\Ai\GenerateProductText` on `su_api` queue):** Writes to `ai_drafts` for human-in-the-loop review (`ai-text-approve`) with collapsible diffs against `previous_content`.

---

## 8. External Integrations, Couriers, Storage & Search

### Daraz Seller Center Integration
- **Core Implementation:** Models (`DarazAccount`, `DarazCategoryMapping`, `DarazProductMapping`, `DarazOrderSync`, `DarazSyncLog`) and services (`DarazClient`, `DarazProductSyncService`, `DarazOrderSyncService`) live in `eurasiasupplies/eurasia-core`.
- **Admin & Automation:** Managed via `DarazAdminController` (`routes/daraz.php`, `can:daraz-view` / `can:daraz-manage`). Supports OAuth2 authorization & token refresh, 6h-cached leaf category tree mapping, eligible product discovery (`product_type=1`, `status_2=1`, `warehouse_id=1`, `price_2>0`), percentage markup recalculation, observer-driven real-time product/price/stock sync (`daraz_sync` queue), and scheduled order pulling.

### Couriers & Delivery
- **RedX (`RedxService`, `config/redx.php`, `RedxController`, `RedxSettlementController`):**
  - Dual-account token switching via `setTokenByOrder($warehouseId, $webId)`: Savers Pharma (`REDX_ACCESS_TOKEN_SAVERSPHARMA`) vs. Eurasia (`REDX_ACCESS_TOKEN_EURASIA`), supporting sandbox mode (`REDX_SANDBOX`).
  - Creates parcels (`POST /v1.0.0-beta/parcel`), lists areas (`GET /v1.0.0-beta/areas`), sets default charges (`45` inside Dhaka `district_id=65`, `85` outside), and reconciles COD settlements into `redx_settlements` / `redx_settlement_items`.
- **GoPro Courier (`App\Services\GoPro\*`, `PaperflyController`):**
  - Exposed under Paperfly routes/columns (`paperfly_status`, `paperfly_tracking_id`) but integrates with **GoPro Courier** (`https://hems.goprocourier.com/api/v1/tanatani/*`) for OAuth token caching, districts/thanas/areas, parcel creation, tracking, and price calculation.
- **In-House Delivery:** `ProductDeliveryController` and the `Delivery-Man` role portal (`DeliveryManController`).
- *(Note: Pathao, Steadfast, and SMS gateways are not implemented.)*

### Reseller & Partner Storefront APIs
- **`ResellerApiService` (`SendResellerApiRequest` job):** Pushes `update-stock` and `update-product` (applying per-reseller wholesale markups via `EurasiaCore\Services\Reseller\CalculateWholesalePrice`) to active API-enabled `ResellerStoresInfo` endpoints using `App-ID` & `Secret-Key` headers.
- **Rokomari (`RokomariApiService`):** Updates product stock availability (`AVAILABLE`/`STOCK_OUT` across 15 event types) and prices via `/v1/business/products/{sku}/edit-{status|price}`.
- **KireiBD (`kireibdApiService`):** Posts stock batches and product updates using `config('services.kireibd.*')`.
- **WordPress / WooCommerce (`WpApiService`):** Posts to `/wp-json/awsds/v3/update-{stock|product}` with `X-API-KEY`.
- **BeautyHub (`BeautyHubApiService`):** Currently disabled (HTTP calls commented out).

### AWS S3 Unified File Manager (`FileManagerService`, `S3UploadService`, `HasS3Upload`)
- Configured in `config/file-manager.php` (default disk `s3`, `private` visibility, 10 MB default max size, 24h temporary URLs).
- Enforces strict extension/MIME blocklists (blocks `.exe`, `.sh`, `.js`, `.php`, `.py`, etc.), validates extension-to-MIME mappings, blocks `..` path traversal, generates resized `Intervention\Image` variants (`image`, `large_image`, `image_thumb`, `image_thumb2`), tracks metadata in polymorphic `files`, and cleans up all sibling variants together on delete.
- Migration runbooks in [docs/product-image-migration.md](file:///c:/laragon/www/azan-wholsales/docs/product-image-migration.md) and [docs/migration-test-report-products-219-222.md](file:///c:/laragon/www/azan-wholsales/docs/migration-test-report-products-219-222.md).

### Search (`MeilisearchProductService`)
- Pushes/deletes Warehouse 1 product documents directly to Meilisearch (`SCOUT_DRIVER=meilisearch`), polls task completion for near-sync reads, and invalidates `*product-search-data*` keys across Redis cache connections.

---

## 9. Background Jobs, Queues, Scheduled Tasks & Artisan Commands

### Queue Jobs (`app/Jobs/` — 15 Jobs)

| Queue | Job Classes | Purpose |
|---|---|---|
| `su_api` (`config('ai.queue')`) | `Ai\GenerateProductText` | Asynchronous AI content generation into `ai_drafts` (`tries=2`, `timeout=300`). |
| `daraz_sync` | `Daraz\ImportDarazProductsJob`, `SyncDarazProductJob`, `SyncDarazStockJob`, `BulkRecalculateDarazPricesJob` | Rate-limited (200ms) Daraz imports, observer-triggered product/price/stock syncs, and chunked price recalculations (`tries=3–5`). |
| `domain_{$domain}` | `SendResellerApiRequest`, `RokomariProductUpdate`, `UpdateRokomariStock` | Domain-isolated reseller & Rokomari price/stock push notifications. |
| `default` | `KireibdProductUpdate`, `UpdateKireibdStock`, `WpProductUpdate`, `UpdateWpStock`, `BeautyHubProductUpdate` *(no-op)*, `BeautyHubUpdateStock` *(no-op)*, `UpdateProductJob` *(legacy stub)* | Partner storefront sync jobs. |

### Scheduled Tasks (`routes/console.php`, Timezone: `Asia/Dhaka`, `withoutOverlapping()`)
1. `resellers:deactivate-inactive --days=30 --grace=30` — **Daily at 01:00**
2. `daraz:sync-orders --minutes=15` — **Every 5 minutes** *(see Bug #1 in Section 13)*
3. `daraz:refresh-token` — **Daily at 04:00**

### Custom Artisan Commands (`app/Console/Commands/` — 7 Commands)

| Signature | Description |
|---|---|
| `resellers:deactivate-inactive {--days=30} {--grace=30} {--dry-run}` | Deactivates inactive resellers/stores and clears API caches. |
| `daraz:import-products {--account=} {--limit=500}` | Dispatches `ImportDarazProductsJob` in chunks of 25 for unsynced eligible products. |
| `daraz:refresh-token` | Refreshes Daraz OAuth2 tokens expiring within 48 hours. |
| `daraz:sync-orders {--account=}` | Pulls recent Daraz orders for active accounts with `auto_sync_orders=true`. |
| `ai:description-policy {--publish}` | Previews or publishes updated anti-hallucination policy instructions as new `AiSkillVersion` rows. |
| `files:migrate-column-to-s3 {--model=} {--column=} {--field=} {--id=*} {--limit=} {--dry-run} {--force} {--delete-local}` | Migrates any `HasS3Upload` model's legacy local file column to S3 + `files` table (safe dry-run by default). |
| `products:migrate-documents-to-s3 {--product-id=*} {--source=column\|images} {--column=manual} {--field=manual} {--limit=} {--dry-run} {--force} {--replace} {--delete-local}` | Migrates `products.manual` or `product_images` (all 3 variants with `sort_order`/`is_default`) to S3. |

### Global Autoloaded Helpers (`app/Helpers/helpers.php`)
- `convertToInt($value)` — Rounds and casts to integer.
- `numberToWords($num)` / `numberToWordsConvert($number)` — South Asian numbering (`Thousand`, `Lakh`, `Crore`, `Arab`) returning `"<Words> Taka [and <Words> Paisa] Only"`.
- `media_url(?string $value, ?string $fallback = null)` — Safely normalizes legacy relative paths vs. absolute/signed S3 URLs.
- `html_to_plain_text(?string $value)` — Converts legacy Redactor HTML into clean plain text.
- `record_activity(...)` — Global shorthand for `App\Services\ActivityLog\RecordActivityLog`.

---

## 10. Frontend, Admin UI, Observability & Service Providers

### Admin UI & Navigation (`resources/views/admin/`)
- **Layouts:** `master.blade.php` (main shell with global quick-add modals for Customers, Resellers, and Suppliers), `master_pos.blade.php` (Warehouse 1 fullscreen POS), `master_pos_old.blade.php` (legacy warehouse POS).
- **21 Top-Level Sidebar Modules (`sidebar.blade.php`):**
  1. Dashboard & Pulse (`SuperAdmin`)
  2. Products (Single, Group, Combo, Quantity Adjustments, OTP, Stock Notified, Generics, Product Forms, Import SKU Stock)
  3. Sa Products (Medicine Products)
  4. Purchases & Supplier Payments
  5. Medicine Purchases
  6. Purchase Returns
  7. Transfers (Online Transfer, Online Adjustment Transfer, Inter-Warehouse Transfers)
  8. Sales (Sales, Customer Payments, Reseller Payments, RedX Settlement, POS Sales)
  9. Sales Returns & Customer Refunds
  10. Deliveries
  11. Quotations
  12. People (Users, Roles, Customers, Points, Resellers, Deactivated Resellers/Stores, Notice Tracking, Suppliers)
  13. Notifications
  14. Settings (Coupons, Promos, Logo, Currencies, Customer Groups, Brands, Categories + Bulk Import, Expense Categories, Attributes, Generics, Product Forms, Taxes, Warehouses, Locations, Site/System Settings)
  15. Accounts (Chart of Accounts, Income, Expense)
  16. Reports (Inventory, Balance, Purchase, Transfers, Sales, Quantity Alerts, Products, Adjustments, Categories, Brands, Customers, Suppliers, Staff)
  17. Front End CMS (Sliders, Blog, SuTube, Social Events, Pages, Home Offers, Campaigns, PopUps, Special Offers, FAQs, Search History, Reviews, Prescriptions)
  18. Delivery Portal (`Delivery-Man` role)
  19. AI (Drafts, Skills, Usage & Cost, Providers)
  20. Daraz Sync (Settings, Category Mapping, Products Sync, Orders, Logs)
  21. Activity Logs
- **Unused Legacy UI Copies:** `resources/views/admin/partials/sidebar-su.blade.php` and `resources/views/admin/pages/frontend-su/` (15 files) have zero active references.

### Multi-App Laravel Pulse Observability
- Controlled by `PULSE_ENABLED` (default `false`) and gated via `Gate::define('viewPulse')` to `SuperAdmin` only.
- Extends standard Pulse recorders with two custom multi-app exception recorders sharing a central Pulse store across apps (`APP_NAME`):
  1. `App\Pulse\Recorders\AppExceptions` + Livewire card `pulse.app-exceptions` (mounted in `resources/views/vendor/pulse/dashboard.blade.php`, unwrapping Blade `ViewException` to the underlying class and first non-vendor trace frame).
  2. `App\Recorders\ExceptionsByApp` + Livewire card `pulse.exceptions-by-app` (registered and recorded, though not currently mounted on the dashboard view).

### Service Providers (`app/Providers/`)
Registered in `config/app.php`:
- `AppServiceProvider`: Binds 10 domain repositories + singleton `EurasiaCore\Repositories\InventoryReportRepository`; forces HTTPS when `app.url` uses `https://`; sets Bootstrap pagination; attaches `ProductObserver` & `ProductPriceObserver`; defines `viewPulse` Gate; registers custom Pulse Livewire components.
- `AiServiceProvider`: Binds all 7 AI repository contracts.
- `FileManagementServiceProvider`: Registers singletons for `FileRepositoryInterface`, `S3UploadServiceInterface`, and `FileManagerServiceInterface`.
- `RouteServiceProvider`: Sets `HOME = '/admin/dashboard'` and defines `api` rate limiter (60 req/min).
- `AuthServiceProvider`, `EventServiceProvider`, and `BroadcastServiceProvider` *(commented out in `config/app.php`)*.

---

## 11. Automated Test Suite

Tests in `tests/` run on PHPUnit 11 (`phpunit.xml`). Database-backed tests build isolated dual **in-memory SQLite** connections (primary + `activity_test_logs` mirroring `mysql` + `mysql2`) so running tests never mutates the local MySQL database.

### Feature Tests (`tests/Feature/` — 9 Files)
- `ActivityLogBrandTest`: Dual-DB brand CRUD, dirty-only diffing, no-op suppression, multi-site status toggles, blocked deletes, original-resolution multi-banner S3 uploads.
- `ActivityLogCategoryTest`: Category, `SliderCategory`, and `PromoCategory` CRUD, `web_id` tracking, top-menu order swap logging, child-delete guards, S3 cover snapshots.
- `ActivityLogCouponTest`: Coupon CRUD, POS `coupon_applied` logging, secret redaction (`[REDACTED]`), `LogBatch` grouping, cross-DB index/show views, RBAC 403s, and SuperAdmin-only log pruning.
- `ActivityLogProductTest`: Full lifecycle auditing (`created_by`/`updated_by`, category/warehouse price diffs, Savers/Eurasia publish toggles, S3 image deletion, purchase-item delete guard) across single, group, and combo products.
- `CategoryOrderTest`: Independent `showing_order` & `showing_order_2` validation (zero allowed, negatives rejected).
- `CategoryProductsModalTest`: Excludes medicine (`product_type=4`) and soft-deleted products from counts/modals, deduplicates pivot rows, verifies filters/sorting/403s.
- `GenericProductsModalTest`: Generics modal filtering, bulk `assign-categories` validation/idempotency/sync of `category_product` & `category_generic`, pagination preservation, detach on delete.
- `MedicinePurchasePackagingTest`: Immutable `medicine_packaging` JSON snapshots, piece/pack/box math, 6-decimal TP round-tripping, and 11-column Medicine Purchase Challan PDF rendering.
- `ExampleTest`: Placeholder sanity test.

### Unit Tests (`tests/Unit/` — 11 Files)
- `BrandFeatureTest`: `feature_for` JSON array normalization, SEO fields, migration up/down rollback tests.
- `DescriptionDuplicateCheckTest`: Near-duplicate detection against saved sibling products and pending `ai_drafts`.
- `GeminiSearchTest`: `GeminiDriver` `google_search` + `url_context` payload, thought stripping, grounding metadata extraction.
- `IngredientSourceVerifierTest`: Verbatim ingredient verification against fetched HTML + SSRF protection tests (blocks `file://`, localhost/private IPs, bad ports, private redirects).
- `ProductSourceVerifierTest`: Paraphrased product claim verification, numeric mismatch detection (70% vs. 98%), HTTP 403 handling.
- `ProductResearchTest`: Exact-product grounding, internal SKU stripping, official-manufacturer ingredient rules, Japanese/French full-width normalization & English translation, single retry & billable usage accounting.
- `ProductDescriptionPolicyTest`: Anti-hallucination policy checks, `RunSkill` pipeline, `NEEDS_HUMAN` handling, catalogue fallback (XSS-escaped), billable failed-call recording.
- `ProductDescriptionFormatterTest`: Storefront inline styling, idempotency, and `AiHtmlSanitizer` XSS stripping.
- `MedicinePurchaseCalculatorTest`: Line/invoice TP, F/R/MPO discounts, `vat_on_free`, free-qty landed cost dilution, integer grand total rounding.
- `PackLabelTest`: `Product::pack_label` custom vs. fallback formatting.
- `ProductOrderAttachmentTest`: `ProductOrder::attachment_url` S3-first + legacy fallback resolution.

---

## 12. Setup, Environment Variables & Operations

### Prerequisites
- **Laragon** (Apache/Nginx + MySQL 8.0) on Windows
- PHP 8.3+ with extensions (`pdo_mysql`, `gd`/`imagick`, `mbstring`, `xml`, `curl`, `zip`, `redis`)
- Composer 2 (requires access to `../../packages/eurasia-core` and private GitHub repo `Eurasiasupplies/inventory-core`)
- Laragon MySQL 8.0 database: `wholesale_database` (imported from `C:\Users\DESH ENTERPRISE\Downloads\live_eurasia.sql`)
- Redis 7+ (required for POS/Sales/Purchase/Transfer/Adjustment carts, Medicine drafts, Meilisearch cache invalidation, and queues)
- Node.js & npm/yarn (optional, for Laravel Mix assets)

### Key Environment Variables
```env
# Core
APP_NAME="Azan Wholesale"
APP_ENV=local
APP_URL=http://localhost
APP_TIMEZONE=Asia/Dhaka

# Laragon MySQL Databases
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wholesale_database
DB_USERNAME=root
DB_PASSWORD=

ACTIVITY_LOGGER_ENABLED=true
ACTIVITY_LOGGER_DB_CONNECTION=mysql2
ACTIVITY_LOGGER_DB_DATABASE=activity_log

# Redis & Queues
REDIS_HOST=127.0.0.1
QUEUE_CONNECTION=database # or redis; AI defaults to AI_QUEUE=su_api

# Local Public File Storage
FILESYSTEM_DRIVER=public
FILE_MANAGER_DISK=public
FILE_MANAGER_VISIBILITY=public
FILE_MANAGER_BASE_PATH=

# Search (Meilisearch)
SCOUT_DRIVER=meilisearch
MEILISEARCH_HOST=http://127.0.0.1:7700
MEILISEARCH_KEY=

# Multi-Provider AI (env fallback; UI DB keys take precedence)
AI_ANTHROPIC_API_KEY=
AI_OPENAI_API_KEY=
AI_GEMINI_API_KEY=
AI_GROK_API_KEY=
AI_OPENROUTER_API_KEY=
AI_GROQ_API_KEY=
AI_QUEUE=su_api

# Couriers & Marketplaces
REDX_SANDBOX=false
REDX_ACCESS_TOKEN_EURASIA=
REDX_ACCESS_TOKEN_SAVERSPHARMA=
DARAZ_CALLBACK_URL=

# Partner Storefront APIs
ROKOMARI_API_DEV_URL=
ROKOMARI_API_PRODUCTION_URL=
WP_API_DEV_URL=
WP_API_POD_URL=
KIREIBD_API_PRODUCTION_URL=
BEAUTYHUB_API_PRODUCTION_URL=

# Observability
PULSE_ENABLED=false
```

### Common Operational Commands
```bash
# Install dependencies & migrate both databases
composer install
php artisan migrate
php artisan db:seed
php artisan db:seed --class=AiSeeder

# Run queue workers (separate pools recommended for AI, Daraz, and default/reseller queues)
php artisan queue:work --queue=su_api --timeout=300
php artisan queue:work --queue=daraz_sync --timeout=300
php artisan queue:work --queue=default

# Run scheduler (via cron every minute)
php artisan schedule:run

# Run automated tests
php artisan test
```

---

## 13. Audit Findings: Bugs, Technical Debt & Security Notes

The full-codebase audit surfaced several concrete issues worth addressing:

### High-Priority Security Findings
1. **Exposed Database Admin Tool in Webroot (`public/rdb.php`):** A standalone **Adminer 5.5.1** script is committed directly inside `public/` (alongside `public/Customer_Refund_Plan_Report.pdf`). Remove `public/rdb.php` from public webroots immediately.
2. **Hardcoded Third-Party Credentials:**
   - `config/services.php` contains hardcoded Facebook OAuth `client_id` and `client_secret` instead of `env(...)`.
   - `app/Services/GoPro/GoProAuthService.php` contains hardcoded `clientId`, `clientSecret`, and fallback phone/password credentials.
3. **Unauthenticated Mutating Web Route (`routes/web.php`):** `GET /product_slug` sits outside `auth` middleware and mutates `products.slug` in the database; `GET /cookie-test` and `POST /getData` (pointing to non-existent `TestController::getData`) are also unauthenticated.
4. **Inconsistent Authorization Middleware:** Several authenticated routes lack Spatie `permission:`/`can:` checks — including `PrescriptionController`, `ResellerPaymentController`, `StaffReportController`, `StockCountController`, `RedxController`, `PaperflyController`, `RecordLockController`, and some newer invokable helper actions in `Sales\*`, `Purchase\*`, `Transfer\*`, and `Product\*`.

### Confirmed Functional Bugs
1. **Scheduled Command Option Mismatch (`routes/console.php`):** Schedules `daraz:sync-orders --minutes=15`, but `SyncDarazOrdersCommand` only declares `{--account=}` and will throw `InvalidOptionException` when run by the scheduler.
2. **Zero-TTL Record Locks (`app/Services/RecordLockService.php`):** `protected int $ttl = 0;` causes concurrent edit locks to expire immediately upon creation.
3. **GoPro Area Caching Bug (`app/Services/GoPro/GoProLocationService.php`):** `getAreasByDistrict()` checks undefined `$this->areasCache` and writes to `$this->thanasCache`.
4. **Rokomari Token Cache Bypass (`app/Services/RokomariApiService.php`):** Calls `$this->generateToken()` directly in request headers instead of cached `$this->getAccessToken()`, defeating the 7-day token cache.
5. **Product CSV Import Bugs (`app/Imports/ImportProduct.php`):** Implements `WithHeadingRow` yet reads numeric indexes `$row[0]`–`$row[23]`, and queries `Category::where(...)` instead of color/unit models for `product_color_id` and `product_unit_id`.
6. **Route Shadowing & Duplicate Names:**
   - `routes/sales.php`: `POST /admin/sales` (`SalesStoreController`) is shadowed by a later `POST /admin/sales` (`SalesNewStoreController`).
   - `routes/purchase.php` & `routes/product.php`: `GET`/`POST` (`admin.purchase.return.invoice`) and `GET`/`PUT` (`admin.product.edit-product-label`) reuse identical route names.
   - `routes/web.php`: `Route::resource('homeoffer', OfferController::class)` is followed by duplicate manual `homeoffer` routes.
   - `app/Services/Sales/NewOrderUpdateService.php`: Payment update logic inside `handlePayment()` is commented out.

### Technical Debt & Dead/Unmounted Code
- **Unmounted/Unused Files:** `routes/web-su.php`, `resources/views/admin/partials/sidebar-su.blade.php`, `resources/views/admin/pages/frontend-su/*`, `resources/views/admin/pages/pos/create.blade.php`, `app/Services/Sales/*-backup-13-apr-2026.php`, `verify_blade.py` (hardcoded to an external drive path), and 4 unused/broken controllers (`DashboardOldController`, `ResellerreviewController`, `Product\SearchProductDetailsController`, `TestController`).
- **Duplicate/Stub Models:** `app/Models/Customer copy.php`, `app/Models/CroupProduct.php`, `app/Models/Inventory.php`, `app/Models/Newsdaa.php`, and `TempTempProductOrderItem` class typo in `TempProductOrderItem.php`.
- **Disabled/Placeholder Partner Services:** `BeautyHubApiService` (HTTP calls commented out), `ApiProductUpdateService` / `ApiProductPriceUpdateService` (POST to `https://example.com`), `ProductService::pushApiUpdates()` and `TransferService::resellerNotificationSend()` (empty stubs).
- **Missing `vendor/` on Disk:** `composer install` has not been run in this checkout (neither `eurasia-core` nor `inventory-core` is currently present on disk).
