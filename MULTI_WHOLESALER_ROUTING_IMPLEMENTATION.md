# Multi-Wholesaler Product Aggregation & Smart Reseller Order Routing System
## Complete SRS & Laravel 12 Implementation Blueprint for `azan-wholsales`

> **Target Codebase:** `c:\laragon\www\azan-wholsales` (Laravel 12.71, PHP 8.3.36, MySQL 8.0 `wholesale_database` + `activity_log` on `mysql2`, Redis, Spatie RBAC & Activitylog, Local Public Storage)  
> **Architecture Standard:** Follows the codebase's Era 3 strictly-typed modular pattern (`declare(strict_types=1)`, Contracts/DTOs, Service + Repository layers, Form Requests, route-level `can:*` permissions, and `modern-theme.css` Admin UI).

---

## Table of Contents

1. [Project Overview & Integration Strategy](#1-project-overview--integration-strategy)
2. [System Architecture & End-to-End Data Flow](#2-system-architecture--end-to-end-data-flow)
3. [Database Schema Design (MySQL 8.0 & Dual-DB `mysql2`)](#3-database-schema-design-mysql-80--dual-db-mysql2)
4. [Core Engines & Business Logic Specifications](#4-core-engines--business-logic-specifications)
5. [REST API & Webhook Specifications](#5-rest-api--webhook-specifications)
6. [Background Queues, Workers, Scheduler & Artisan Commands](#6-background-queues-workers-scheduler--artisan-commands)
7. [Admin Panel UI & RBAC Permissions](#7-admin-panel-ui--rbac-permissions)
8. [Exact Codebase File Blueprint](#8-exact-codebase-file-blueprint)
9. [Edge Cases, Concurrency, Failover & Testing Matrix](#9-edge-cases-concurrency-failover--testing-matrix)
10. [Phased Implementation Roadmap](#10-phased-implementation-roadmap)

---

## 1. Project Overview & Integration Strategy

### 1.1 Overview (প্রোজেক্ট ওভারভিউ)
The **Multi-Wholesaler Product Aggregation & Smart Reseller Order Routing System** extends `azan-wholsales` into a centralized multi-supplier middleware platform. It aggregates product catalogs, real-time stock levels, and wholesale pricing from multiple external wholesalers (as well as Azan's own internal warehouses) into a unified **Master SKU catalog**, exposes a rate-limited **Reseller REST API** with dynamic margin pricing, and automatically routes incoming reseller orders to the optimal wholesaler with row-level stock locking, auto-failover, and optional order splitting.

### 1.2 Core Objectives (মূল উদ্দেশ্যসমূহ)
- **Multi-Source Data Aggregation:** Real-time webhook ingestion and scheduled queue-based sync from heterogeneous wholesaler APIs with per-wholesaler throttling and backoff.
- **Master SKU Standardization & Deduplication:** Match identical products across multiple wholesalers via UPC/EAN/ISBN/MPN or fuzzy title + brand matching (with human review queue).
- **Double-Entry Stock Ledger:** Full auditability of every stock delta (`SYNC_IN`, `RESERVED`, `COMMITTED`, `RELEASED`, `AUDIT`) across every wholesaler-SKU mapping.
- **Smart Order Routing Engine:** Deterministic ranking (Stock Priority → Lowest Cost Tie-Breaker → Wholesaler Health/Priority Weight), pessimistic `FOR UPDATE` locking, automatic multi-hop failover, and split-order allocation.
- **Reseller API & Margin Infrastructure:** Isolated `X-API-KEY` / `X-API-SECRET` authentication, dynamic percentage/fixed markup rules, Redis price locks, cost slippage guards, and HMAC-signed outbound webhooks.
- **Dual-DB Observability & Audit Trail:** Store high-volume raw `api_logs` (inbound/outbound payloads & latency) and Spatie `activity_log` records in the dedicated **`activity_log` (`mysql2`)** database so operational tables in `wholesale_database` stay fast.

### 1.3 Mapping the SRS onto Existing `azan-wholsales` Infrastructure

| SRS Component | Original Generic Stack | Native `azan-wholsales` Implementation |
|---|---|---|
| Primary Transactional DB | PostgreSQL (UUID / JSONB) | **MySQL 8.0 InnoDB (`wholesale_database`, `mysql`)** using `CHAR(36)` UUID primary keys (`HasUuids`), `JSON` columns, and `SELECT ... FOR UPDATE` row locking |
| API & Audit Logs DB | Primary DB | **Dedicated MySQL 8.0 (`activity_log`, `mysql2`)** for `api_logs` + `RecordActivityLog` |
| Queue & Distributed Workers | Celery / BullMQ + Redis | **Laravel 12 Queues + Redis** (`wholesaler_sync`, `order_routing`, `reseller_webhooks`) + `routes/console.php` scheduler (`Asia/Dhaka`) |
| Master Catalog | Standalone `master_products` | **`master_products` bridged via nullable `product_id` FK** to existing `products` table (39,549 products), preserving existing POS, categories, brands, and local images |
| Own Warehouses | External only | **`InternalWarehouseAdapter`** registers Azan's own `product_prices` warehouses as a first-class wholesaler alongside external wholesalers |
| Reseller Accounts | New `resellers` table | **Extends existing `resellers` (2,485 records) & `reseller_stores`** with API key/secret hash, margin config, `split_allowed`, `webhook_url`, and slippage settings |
| ERP Sales Bridge | Standalone `orders` | **`routed_orders` + `routed_order_items` + `order_routings`** with optional `product_order_id` FK linking to `product_orders` for accounting & invoicing |
| Admin Dashboard | Separate Admin UI | **Native Blade views** styled with `public/admin/assets/custom/modern-theme.css` + Spatie RBAC (`can:*`) |

---

## 2. System Architecture & End-to-End Data Flow

### 2.1 High-Level Architecture Diagram

```mermaid
flowchart TB
    Resellers["External Resellers / Partner Storefronts"]

    subgraph Gateway["API Gateway Layer (routes/api.php -> /api/v1/*)"]
        Auth["AuthenticateResellerApi (X-API-KEY + X-API-SECRET)"]
        Rate["ThrottleResellerApi (Redis Per-Reseller Rate Limit)"]
        ApiLog["LogApiTraffic Middleware (Async -> mysql2.api_logs)"]
    end

    subgraph Core["Core Domain Engines (app/Services/WholesalerRouting/)"]
        Pricing["ResellerPricingService (Dynamic Margin + 10m Redis Price Lock + Slippage Guard)"]
        Router["SmartOrderRoutingService (Rank -> Lock FOR UPDATE -> Place -> Failover / Split)"]
        Dedup["ProductDeduplicationService (UPC/EAN Exact + Fuzzy Review Queue)"]
        Ledger["StockLedgerService (Double-Entry stock_movements)"]
    end

    subgraph Async["Laravel Queues & Scheduler (Redis + routes/console.php)"]
        QSync["Queue: wholesaler_sync"]
        QRoute["Queue: order_routing"]
        QHook["Queue: reseller_webhooks"]
    end

    subgraph Adapters["Wholesaler Adapter Layer (Strategy Pattern)"]
        A0["InternalWarehouseAdapter (Azan Local Warehouses)"]
        A1["Wholesaler A REST Adapter"]
        A2["Wholesaler B Webhook/REST Adapter"]
        A3["Wholesaler C Custom Adapter"]
    end

    subgraph Storage["Data Layer"]
        DB1[("MySQL: wholesale_database (InnoDB + FOR UPDATE)")]
        DB2[("MySQL2: activity_log (api_logs + activity_log)")]
        Redis[("Redis (Price Locks, Health Metrics, Queues, Rate Limits)")]
    end

    Resellers --> Auth --> Rate --> ApiLog --> Core
    Core --> DB1 & Redis
    ApiLog --> DB2
    Core --> QSync & QRoute & QHook
    QSync & QRoute --> Adapters
    Adapters --> A0 & A1 & A2 & A3
    QHook -->|"HMAC-Signed order.status_updated"| Resellers
```

### 2.2 Outbound Smart Order Routing & Failover Sequence

```mermaid
sequenceDiagram
    autonumber
    participant R as Reseller
    participant GW as API Gateway (/api/v1/orders)
    participant DB as MySQL (wholesale_database)
    participant Q as Queue (order_routing)
    participant RE as SmartOrderRoutingService
    participant W1 as Wholesaler #1 (Best Rank)
    participant W2 as Wholesaler #2 (Fallback)
    participant WH as Webhook Job

    R->>GW: POST /api/v1/orders (X-API-KEY, X-API-SECRET, items, shipping)
    GW->>DB: Validate Auth, Idempotency, Price Lock & Slippage
    GW->>DB: Create routed_orders (status = PENDING)
    GW->>Q: Dispatch ProcessOrderRoutingJob
    GW-->>R: 202 Accepted { order_id, status: "PROCESSING" }

    Q->>RE: Execute Routing (status = ROUTING)
    RE->>DB: BEGIN TX -> SELECT wholesaler_products ... FOR UPDATE
    RE->>DB: Check slippage <= max_slippage_percent; Reserve stock (RESERVED)
    RE->>DB: COMMIT TX
    RE->>W1: Place Order API Call (logged to mysql2.api_logs)
    W1-->>RE: 500 Internal Error / Timeout
    RE->>DB: Log order_routings (attempt 1: FAILED); Release W1 stock (RELEASED)
    RE->>RE: Penalize W1 health score in Redis

    RE->>DB: BEGIN TX -> Lock W2 FOR UPDATE -> Reserve stock (RESERVED) -> COMMIT
    RE->>W2: Place Order API Call (logged to mysql2.api_logs)
    W2-->>RE: 200 OK { wholesaler_order_id, tracking_number }
    RE->>DB: Log order_routings (attempt 2: SUCCESS); Commit stock (COMMITTED)
    RE->>DB: Update routed_orders (status = PLACED)
    RE->>WH: Dispatch DispatchResellerWebhookJob
    WH->>R: POST webhook_url { event: "order.status_updated", status: "PLACED" }
```

---

## 3. Database Schema Design (MySQL 8.0 & Dual-DB `mysql2`)

All new transactional tables live on the default **`mysql` (`wholesale_database`)** connection using InnoDB (`utf8mb4_unicode_ci`) for ACID transactions and row-level locking (`FOR UPDATE`). High-volume `api_logs` lives on **`mysql2` (`activity_log`)**.

### Table 1: `wholesalers` (`mysql`)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Unique wholesaler identifier |
| `name` | `VARCHAR(100)` | `NOT NULL` | Display name |
| `slug` | `VARCHAR(60)` | `UNIQUE, NOT NULL` | URL-safe slug for webhooks (`/internal/v1/webhooks/wholesaler/{slug}`) |
| `adapter_driver` | `VARCHAR(50)` | `NOT NULL, DEFAULT 'generic_rest'` | Adapter class key (`internal_warehouse`, `generic_rest`, `shopify`, custom) |
| `warehouse_id` | `BIGINT UNSIGNED` | `NULLABLE, FK -> warehouses.id` | Linked local warehouse when `adapter_driver = internal_warehouse` |
| `api_base_url` | `VARCHAR(255)` | `NULLABLE` | External wholesaler API base URL |
| `api_credentials` | `LONGTEXT` | `NOT NULL` (Laravel `encrypted:array` cast) | Encrypted JSON holding API key, secret, bearer token, headers |
| `webhook_secret` | `TEXT` | `NULLABLE` (Laravel `encrypted` cast) | Shared secret for verifying inbound wholesaler webhooks |
| `priority_score` | `INT` | `NOT NULL, DEFAULT 10` | Admin-configured base priority weight (1–100) |
| `health_score` | `DECIMAL(5,2)` | `NOT NULL, DEFAULT 100.00` | Rolling 24h reliability score (0.00–100.00) |
| `rate_limit_per_min` | `INT UNSIGNED` | `NOT NULL, DEFAULT 60` | Outbound API throttling cap |
| `sync_interval_minutes` | `INT UNSIGNED` | `NOT NULL, DEFAULT 15` | Cron sync frequency (`0` = webhook-only) |
| `supports_webhooks` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | Whether wholesaler pushes real-time stock updates |
| `supports_cancel` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | Whether wholesaler supports automated order cancellation |
| `status` | `ENUM('ACTIVE','INACTIVE','SUSPENDED')` | `NOT NULL, DEFAULT 'ACTIVE', INDEX` | Operational status |
| `last_synced_at` | `TIMESTAMP` | `NULLABLE` | Last successful catalog/stock sync timestamp |
| `created_at` / `updated_at` / `deleted_at` | `TIMESTAMP` | `NULLABLE` | Timestamps & soft deletes |

### Table 2: `master_products` (`mysql`)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Unique master product ID |
| `product_id` | `BIGINT UNSIGNED` | `NULLABLE, UNIQUE, FK -> products.id` | Optional bridge to existing `azan-wholsales` catalog `products` row |
| `master_sku` | `VARCHAR(64)` | `UNIQUE, NOT NULL` | Standardized Master SKU (e.g. `MSKU-APPL-15-128`) |
| `title` | `VARCHAR(255)` | `NOT NULL, FULLTEXT` | Standardized product title |
| `description` | `LONGTEXT` | `NULLABLE` | Standardized description |
| `brand_id` | `BIGINT UNSIGNED` | `NULLABLE, INDEX` | Link to `brands.id` for deduplication & filtering |
| `category_id` | `BIGINT UNSIGNED` | `NULLABLE, INDEX` | Link to `categories.id` for reseller category isolation |
| `upc_ean` | `VARCHAR(50)` | `UNIQUE, NULLABLE` | Primary barcode / GTIN / UPC / EAN |
| `mpn` | `VARCHAR(80)` | `NULLABLE, INDEX` | Manufacturer Part Number (secondary dedup key) |
| `base_price` | `DECIMAL(12,2)` | `NOT NULL, DEFAULT 0.00` | Reference lowest/median wholesale price |
| `total_available_stock` | `INT UNSIGNED` | `NOT NULL, DEFAULT 0, INDEX` | Cached sum of active `wholesaler_products.current_stock` |
| `currency` | `CHAR(3)` | `NOT NULL, DEFAULT 'BDT'` | Pricing currency |
| `is_active` | `TINYINT(1)` | `NOT NULL, DEFAULT 1, INDEX` | Master catalog visibility |
| `created_at` / `updated_at` / `deleted_at` | `TIMESTAMP` | `NULLABLE` | Timestamps & soft deletes |

### Table 3: `wholesaler_products` (`mysql`)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Mapping ID |
| `wholesaler_id` | `CHAR(36)` | `NOT NULL, FK -> wholesalers.id` | Source wholesaler |
| `master_product_id` | `CHAR(36)` | `NOT NULL, FK -> master_products.id` | Target master product |
| `wholesaler_sku` | `VARCHAR(100)` | `NOT NULL` | Wholesaler's native SKU |
| `wholesaler_title` | `VARCHAR(255)` | `NULLABLE` | Original wholesaler product title |
| `current_stock` | `INT` | `NOT NULL, DEFAULT 0` | Sellable stock currently available |
| `reserved_stock` | `INT` | `NOT NULL, DEFAULT 0` | Stock currently locked in-flight during routing |
| `wholesale_price` | `DECIMAL(12,2)` | `NOT NULL` | Current purchase cost from this wholesaler |
| `previous_wholesale_price` | `DECIMAL(12,2)` | `NULLABLE` | Prior cost for slippage/audit comparison |
| `is_active` | `TINYINT(1)` | `NOT NULL, DEFAULT 1` | Enable/disable specific wholesaler listing |
| `raw_metadata` | `JSON` | `NULLABLE` | Extra wholesaler-specific attributes (variant ID, warehouse code) |
| `last_synced_at` | `TIMESTAMP` | `NOT NULL` | Last sync time |
| `created_at` / `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps |
| **Composite Constraints** | — | `UNIQUE (wholesaler_id, wholesaler_sku)` | Prevents duplicate wholesaler mappings |
| **Routing Index** | — | `INDEX idx_routing_lookup (master_product_id, is_active, current_stock, wholesale_price)` | Optimizes Smart Routing `FOR UPDATE` query |

### Table 4: `product_dedup_reviews` (`mysql`)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Review item ID |
| `wholesaler_id` | `CHAR(36)` | `NOT NULL, FK -> wholesalers.id` | Source wholesaler |
| `wholesaler_sku` | `VARCHAR(100)` | `NOT NULL` | Unmapped wholesaler SKU |
| `incoming_title` | `VARCHAR(255)` | `NOT NULL` | Wholesaler product title |
| `incoming_upc_ean` | `VARCHAR(50)` | `NULLABLE` | Barcode if present |
| `incoming_brand` | `VARCHAR(100)` | `NULLABLE` | Brand string from feed |
| `incoming_price` | `DECIMAL(12,2)` | `NOT NULL` | Incoming wholesale price |
| `incoming_stock` | `INT` | `NOT NULL, DEFAULT 0` | Incoming stock |
| `suggested_master_product_id` | `CHAR(36)` | `NULLABLE, FK -> master_products.id` | Top fuzzy-matched candidate |
| `confidence_score` | `DECIMAL(5,2)` | `NOT NULL, DEFAULT 0.00` | Match score (0–100%) |
| `status` | `ENUM('PENDING','LINKED','CREATED_NEW','REJECTED')` | `NOT NULL, DEFAULT 'PENDING', INDEX` | Moderation state |
| `raw_payload` | `JSON` | `NULLABLE` | Full incoming item payload |
| `reviewed_by` | `BIGINT UNSIGNED` | `NULLABLE, FK -> users.id` | Admin reviewer |
| `reviewed_at` | `TIMESTAMP` | `NULLABLE` | Review timestamp |
| `created_at` / `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps |

### Table 5: `stock_movements` (`mysql`)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Immutable ledger transaction ID |
| `wholesaler_product_id` | `CHAR(36)` | `NOT NULL, FK -> wholesaler_products.id, INDEX` | Target wholesaler listing |
| `movement_type` | `ENUM('SYNC_IN','RESERVED','COMMITTED','RELEASED','AUDIT')` | `NOT NULL, INDEX` | Double-entry transaction verb |
| `quantity` | `INT` | `NOT NULL` | Signed delta (`+` credit / `-` debit) |
| `before_stock` | `INT` | `NOT NULL` | Stock snapshot before movement |
| `after_stock` | `INT` | `NOT NULL` | Stock snapshot after movement |
| `reference_type` | `VARCHAR(40)` | `NULLABLE` | `routed_order`, `sync_job`, `webhook`, `manual_audit` |
| `reference_id` | `VARCHAR(100)` | `NULLABLE, INDEX` | Order UUID, Sync Batch ID, or User ID |
| `notes` | `VARCHAR(255)` | `NULLABLE` | Human-readable reason |
| `created_by` | `BIGINT UNSIGNED` | `NULLABLE` | Admin user ID for manual audits |
| `created_at` | `TIMESTAMP` | `NOT NULL, DEFAULT CURRENT_TIMESTAMP, INDEX` | Ledger timestamp (append-only) |

### Table 6: Reseller API Extension (Alter `resellers` — `mysql`)
Extends the existing `resellers` table (keeping all existing columns intact):

| Added Column | MySQL 8 Type | Constraints | Description |
|---|---|---|---|
| `api_key` | `VARCHAR(64)` | `UNIQUE, NULLABLE` | Public API key (`X-API-KEY`, prefix `rsl_live_...`) |
| `api_secret_hash` | `VARCHAR(255)` | `NULLABLE` | Bcrypt/HMAC-verified secret (`X-API-SECRET`) |
| `margin_type` | `ENUM('PERCENTAGE','FIXED')` | `NOT NULL, DEFAULT 'PERCENTAGE'` | Custom markup strategy |
| `margin_value` | `DECIMAL(10,2)` | `NOT NULL, DEFAULT 0.00` | Percentage (e.g. `12.50`) or fixed BDT amount |
| `webhook_url` | `VARCHAR(255)` | `NULLABLE` | Outbound event webhook URL |
| `webhook_secret` | `TEXT` | `NULLABLE` (`encrypted` cast) | HMAC-SHA256 signing secret for outbound webhooks |
| `split_allowed` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | Permit multi-wholesaler order splitting |
| `max_slippage_percent` | `DECIMAL(5,2)` | `NOT NULL, DEFAULT 2.00` | Max allowed wholesale cost increase before review hold |
| `price_lock_minutes` | `INT UNSIGNED` | `NOT NULL, DEFAULT 10` | Redis price quote lock TTL |
| `rate_limit_per_min` | `INT UNSIGNED` | `NOT NULL, DEFAULT 120` | Per-reseller API throttling limit |
| `allowed_category_ids` | `JSON` | `NULLABLE` | Optional category allowlist (`null` = all categories) |
| `api_status` | `ENUM('ACTIVE','BLOCKED')` | `NOT NULL, DEFAULT 'ACTIVE', INDEX` | API access kill-switch |

### Table 7: `routed_orders` & `routed_order_items` (`mysql`)

**`routed_orders`:**

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | System order UUID |
| `reseller_id` | `BIGINT UNSIGNED` | `NOT NULL, FK -> resellers.id, INDEX` | Ordering reseller |
| `product_order_id` | `BIGINT UNSIGNED` | `NULLABLE, FK -> product_orders.id` | Optional sync bridge to core ERP sales ledger |
| `reseller_order_id` | `VARCHAR(100)` | `NOT NULL` | Reseller's external order reference |
| `total_amount` | `DECIMAL(12,2)` | `NOT NULL` | Total charged to reseller (including margin) |
| `total_wholesale_cost` | `DECIMAL(12,2)` | `NOT NULL, DEFAULT 0.00` | Actual sum of routed wholesaler purchase costs |
| `currency` | `CHAR(3)` | `NOT NULL, DEFAULT 'BDT'` | Currency code |
| `status` | `ENUM('PENDING','ROUTING','REVIEW_REQUIRED','PLACED','PARTIALLY_PLACED','DISPATCHED','DELIVERED','FAILED','CANCELLED')` | `NOT NULL, DEFAULT 'PENDING', INDEX` | Full order lifecycle state |
| `failure_reason` | `VARCHAR(500)` | `NULLABLE` | Summary when `FAILED` or `REVIEW_REQUIRED` |
| `tracking_number` | `VARCHAR(120)` | `NULLABLE, INDEX` | Primary carrier tracking ID |
| `carrier` | `VARCHAR(80)` | `NULLABLE` | Carrier name (RedX, GoPro, FedEx, etc.) |
| `shipping_address` | `JSON` | `NOT NULL` | `{ name, street, city, zip, phone }` |
| `is_split` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | True if fulfilled across multiple wholesalers |
| `created_at` / `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps |
| **Idempotency Key** | — | `UNIQUE (reseller_id, reseller_order_id)` | Prevents duplicate orders on network retries |

**`routed_order_items`:**

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Line item UUID |
| `routed_order_id` | `CHAR(36)` | `NOT NULL, FK -> routed_orders.id, INDEX` | Parent order |
| `master_product_id` | `CHAR(36)` | `NOT NULL, FK -> master_products.id` | Ordered master product |
| `master_sku` | `VARCHAR(64)` | `NOT NULL` | Snapshot of Master SKU |
| `quantity` | `INT UNSIGNED` | `NOT NULL` | Requested quantity |
| `fulfilled_quantity` | `INT UNSIGNED` | `NOT NULL, DEFAULT 0` | Quantity successfully placed across wholesalers |
| `quoted_wholesale_price` | `DECIMAL(12,2)` | `NOT NULL` | Locked base wholesale price at quote/submission |
| `unit_reseller_price` | `DECIMAL(12,2)` | `NOT NULL` | Unit price charged to reseller |
| `line_total` | `DECIMAL(12,2)` | `NOT NULL` | `quantity * unit_reseller_price` |

### Table 8: `order_routings` (`mysql`)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `CHAR(36)` | `PRIMARY KEY` (UUID) | Routing attempt UUID |
| `routed_order_id` | `CHAR(36)` | `NOT NULL, FK -> routed_orders.id, INDEX` | Parent order |
| `routed_order_item_id` | `CHAR(36)` | `NOT NULL, FK -> routed_order_items.id` | Target line item |
| `wholesaler_id` | `CHAR(36)` | `NOT NULL, FK -> wholesalers.id, INDEX` | Attempted wholesaler |
| `wholesaler_product_id` | `CHAR(36)` | `NOT NULL, FK -> wholesaler_products.id` | Exact locked wholesaler SKU |
| `wholesaler_order_id` | `VARCHAR(100)` | `NULLABLE, INDEX` | External order ID returned by wholesaler |
| `attempt_number` | `INT UNSIGNED` | `NOT NULL, DEFAULT 1` | Sequence (1st, 2nd, 3rd...) |
| `allocated_quantity` | `INT UNSIGNED` | `NOT NULL` | Quantity attempted in this hop (supports splits) |
| `actual_unit_cost` | `DECIMAL(12,2)` | `NOT NULL` | Live wholesale price at routing time |
| `status` | `ENUM('RETRYING','SUCCESS','FAILED','CANCELLED')` | `NOT NULL, INDEX` | Attempt outcome |
| `error_code` | `VARCHAR(60)` | `NULLABLE` | `TIMEOUT`, `HTTP_5XX`, `OUT_OF_STOCK`, `SLIPPAGE_EXCEEDED`, `AUTH_ERROR` |
| `response_payload` | `JSON` | `NULLABLE` | Full raw response from wholesaler API |
| `latency_ms` | `INT UNSIGNED` | `NOT NULL, DEFAULT 0` | Outbound call duration |
| `created_at` / `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps |

### Table 9: `api_logs` (Dedicated **`mysql2` (`activity_log`)** Database)

| Column | MySQL 8 Type | Constraints & Indexes | Description |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Sequential log ID |
| `direction` | `ENUM('INBOUND','OUTBOUND')` | `NOT NULL, INDEX` | Reseller/Webhook inbound vs. Wholesaler/Webhook outbound |
| `channel` | `VARCHAR(40)` | `NOT NULL, INDEX` | `reseller_api`, `wholesaler_sync`, `wholesaler_order`, `wholesaler_webhook`, `reseller_webhook` |
| `actor_id` | `VARCHAR(64)` | `NULLABLE, INDEX` | Reseller ID or Wholesaler UUID |
| `correlation_id` | `CHAR(36)` | `NULLABLE, INDEX` | Order UUID or Sync Batch UUID |
| `method` | `VARCHAR(10)` | `NOT NULL` | HTTP verb (`GET`, `POST`, `PUT`) |
| `endpoint` | `VARCHAR(255)` | `NOT NULL` | Full path / target URL |
| `request_headers` | `JSON` | `NULLABLE` | Redacted headers (`X-API-SECRET`, `Authorization` stripped) |
| `request_payload` | `JSON` | `NULLABLE` | Incoming/outgoing body (sensitive keys redacted) |
| `response_payload` | `JSON` | `NULLABLE` | Response body (truncated if > 64 KB) |
| `status_code` | `SMALLINT UNSIGNED` | `NOT NULL, INDEX` | HTTP status code (`0` for network timeout) |
| `execution_time_ms` | `INT UNSIGNED` | `NOT NULL` | Processing latency in milliseconds |
| `created_at` | `TIMESTAMP` | `NOT NULL, DEFAULT CURRENT_TIMESTAMP, INDEX` | Log timestamp (prunable via cron) |

---

## 4. Core Engines & Business Logic Specifications

### 4.1 Wholesaler Adapter Layer (`app/Services/WholesalerRouting/Adapters/`)
Follows the same Driver/Manager pattern already proven in `app/Services/Ai/Drivers/`:

```php
interface WholesalerAdapterInterface
{
    /** @return iterable<WholesalerCatalogItemData> */
    public function fetchCatalog(Wholesaler $wholesaler, ?Carbon $updatedSince = null): iterable;

    public function fetchStock(Wholesaler $wholesaler, array $wholesalerSkus): array;

    public function placeOrder(Wholesaler $wholesaler, WholesalerOrderPayload $payload): WholesalerOrderResult;

    public function fetchOrderStatus(Wholesaler $wholesaler, string $wholesalerOrderId): WholesalerStatusResult;

    public function cancelOrder(Wholesaler $wholesaler, string $wholesalerOrderId): bool;

    public function verifyWebhook(Wholesaler $wholesaler, Request $request): bool;

    /** @return array<WholesalerStockUpdateData> */
    public function parseWebhook(Wholesaler $wholesaler, Request $request): array;
}
```

- **`InternalWarehouseAdapter`:** Reads directly from `product_prices` + `products` for Azan's own warehouses (`WareHouseType`), enabling Azan's local stock to compete transparently alongside external wholesalers in the exact same routing engine.
- **`GenericRestWholesalerAdapter`:** Configurable JSON REST client using Laravel `Http::timeout(15)->retry(...)`, automatic rate-limit token bucket via `Redis::throttle("wholesaler_api:{$wholesaler->id}")`, and automatic logging to `mysql2.api_logs`.
- **Per-Partner Custom Adapters:** Add new wholesalers (e.g., `SupplierXAdapter`) by implementing `WholesalerAdapterInterface` and registering the driver key in `config/wholesaler-routing.php` without modifying any core routing logic.

### 4.2 Product Deduplication & Master SKU Engine (`ProductDeduplicationService`)
Processes every ingested `WholesalerCatalogItemData` in 3 deterministic tiers:
1. **Tier 1 — Exact Identifier Match:** Normalize `upc_ean` (strip whitespace/leading zeros per GTIN-13/14) or `mpn`. If found in `master_products`, automatically upsert `wholesaler_products`.
2. **Tier 2 — Existing Bridge / SKU Match:** Check `wholesaler_products` by `(wholesaler_id, wholesaler_sku)` or exact match against `products.sku` in `wholesale_database`.
3. **Tier 3 — Fuzzy Name & Brand Analysis:** When no unique barcode exists, score top candidates sharing `brand_id` (using normalized lowercase token Jaccard similarity + `similar_text` percentage):
   - Score `>= 65%` and `< 95%`: Insert into `product_dedup_reviews` (`PENDING`) with `suggested_master_product_id` and `confidence_score` for admin moderation (Link to Existing vs. Create New Master SKU).
   - Score `< 65%`: Auto-create a new `master_products` record (`MSKU-{BRAND}-{SHORT_HASH}`) or queue based on `config('wholesaler-routing.auto_create_master_sku')`.

### 4.3 Double-Entry Stock Ledger (`StockLedgerService`)
Every stock mutation executes inside a transaction and writes an immutable row to `stock_movements`:
- **`SYNC_IN`:** Reconciles wholesaler feed delta (`new_stock - current_stock`) while preserving in-flight `reserved_stock`.
- **`RESERVED`:** Debits `current_stock` (`-qty`) and increments `reserved_stock` (`+qty`) before calling the wholesaler API.
- **`COMMITTED`:** Clears `reserved_stock` (`-qty`) once wholesaler confirms placement (net stock stays deducted).
- **`RELEASED`:** Credits `current_stock` (`+qty`) and clears `reserved_stock` (`-qty`) on wholesaler API failure, slippage halt, or order cancellation.
- **`AUDIT`:** Manual admin reconciliation logged with `created_by` and mirrored to `RecordActivityLog`.
- After every commit, updates `master_products.total_available_stock = SUM(current_stock)` for active mappings.

### 4.4 Dynamic Reseller Pricing & Slippage Guard (`ResellerPricingService`)
- **Formula:**
  - `PERCENTAGE`: `reseller_price = round(base_wholesale_price * (1 + margin_value / 100), 2)`
  - `FIXED`: `reseller_price = round(base_wholesale_price + margin_value, 2)`
- **Redis Price Lock:** When a reseller fetches `GET /api/v1/products` or `GET /api/v1/products/{sku}/stock`, the service caches `{ base_wholesale_price, reseller_price, locked_at }` in Redis under `reseller:price_lock:{reseller_id}:{master_sku}` for `reseller.price_lock_minutes` (default 10 min).
- **Maximum Cost Slippage Threshold (Edge Case 6.3):**
  - At routing time, compare candidate's live `wholesale_price` against `item.quoted_wholesale_price`:
  - `slippage_pct = ((live_cost - quoted_cost) / quoted_cost) * 100`
  - If `slippage_pct > reseller.max_slippage_percent` (default `2.00%`):
    - Skip this candidate if another valid candidate stays within slippage bounds; otherwise halt the order in `status = REVIEW_REQUIRED` (`error_code = SLIPPAGE_EXCEEDED`), release any stock reservations, log an alert in the Admin Panel, and notify operations.

### 4.5 Smart Order Routing, Pessimistic Locking, Failover & Split Engine (`SmartOrderRoutingService`)

#### Candidate Ranking Logic
Eligible candidates for a `master_product_id` must have `wholesalers.status = 'ACTIVE'`, `wholesaler_products.is_active = 1`, and `wholesaler_products.current_stock > 0`.

1. **Rule 1 — Stock Priority:** Higher `current_stock` ranks first (for single-wholesaler fulfillment, candidates with `current_stock >= needed_qty` are prioritized over partial-stock candidates).
2. **Rule 2 — Cost Priority (Tie-Breaker):** When `current_stock` is equal, lower `wholesale_price` ranks first.
3. **Rule 3 — Wholesaler Health & Priority Weight:** Each wholesaler tracks a rolling failure rate in Redis (`wholesaler:health:{id}:success` / `:fail` over 15 min). If recent failure rate exceeds `config('wholesaler-routing.health_penalty_threshold', 20%)` (or `health_score < 70`), the wholesaler is demoted behind healthy candidates until its circuit recovers.

#### Concurrency-Safe Row Locking (InnoDB `FOR UPDATE`)
```php
DB::transaction(function () use ($masterProductId, $neededQty, $candidateId, $order, $item) {
    $wp = WholesalerProduct::query()
        ->where('id', $candidateId)
        ->where('master_product_id', $masterProductId)
        ->where('is_active', true)
        ->where('current_stock', '>=', $neededQty)
        ->lockForUpdate()
        ->first();

    if (! $wp) {
        throw new InsufficientWholesalerStockException();
    }

    // Reserve stock BEFORE making the external HTTP call (never hold DB locks across HTTP I/O!)
    $this->ledger->reserve($wp, $neededQty, $order->id);
});
```
> **Critical Architecture Rule:** Always acquire `FOR UPDATE`, verify stock & slippage, reserve stock, and **COMMIT the DB transaction before executing the external HTTP call** to the wholesaler API. Holding an InnoDB row lock across a 15-second external HTTP timeout would starve concurrent orders!

#### Automatic Failover Loop
- Order moves to `ROUTING`.
- Iterates ranked candidates (`attempt_number = 1, 2, 3...`):
  1. Reserve stock atomically (`FOR UPDATE` → `RESERVED`).
  2. Call `$adapter->placeOrder(...)` (logged to `mysql2.api_logs`).
  3. **On Success:** Insert `order_routings (SUCCESS)`, commit stock (`COMMITTED`), record health success, update `routed_orders (PLACED)`, dispatch `DispatchResellerWebhookJob`.
  4. **On Failure (Timeout / HTTP 5xx / Out-of-Stock):** Insert `order_routings (FAILED, error_code, response_payload)`, release reservation (`RELEASED`), record health penalty in Redis, immediately advance to next ranked wholesaler.
  5. **All Candidates Exhausted:** Update `routed_orders (FAILED)`, notify reseller via webhook (`order.status_updated` with `status: FAILED`).

#### Split-Order Allocation (`split_allowed: true`)
- Triggered only when **no single wholesaler** has `current_stock >= requested_qty`, `reseller.split_allowed === true`, and `SUM(active current_stock) >= requested_qty`.
- Greedily allocates chunks across ranked wholesalers (`alloc = min(remaining, candidate.current_stock)`), reserving each chunk atomically.
- Places sub-orders sequentially with per-chunk failover.
- If a later sub-order fails with no fallback left: attempts `cancelOrder()` on already-placed sibling wholesalers (if `supports_cancel = true`), releases unplaced stock, and marks the order `PARTIALLY_PLACED` or `FAILED` with full audit visibility in `order_routings`.

---

## 5. REST API & Webhook Specifications

### 5.1 Security & Middleware Stack
- **Reseller Endpoints (`/api/v1/*`):**
  - Middleware: `['api', AuthenticateResellerApi::class, 'throttle:reseller-api', LogApiTraffic::class]`
  - Required Headers: `X-API-KEY`, `X-API-SECRET`, `Accept: application/json`
  - Optional Idempotency Header on `POST /api/v1/orders`: `Idempotency-Key` (backed by unique `(reseller_id, reseller_order_id)`).
- **Internal / Webhook Endpoints (`/internal/v1/*`):**
  - `POST /internal/v1/sync/wholesaler/{id}` — Admin/internal bearer token or `auth` + `can:wholesaler-manage`.
  - `POST /internal/v1/webhooks/wholesaler/{wholesaler_slug}` — Validated via `$adapter->verifyWebhook()` (HMAC signature / shared token) + logged to `mysql2.api_logs`.

### 5.2 Endpoint Reference

| Method | Endpoint | Auth | Response | Purpose |
|---|---|---|---|---|
| `GET` | `/api/v1/products` | Reseller API Key | `200 OK` | Paginated Master SKU catalog filtered by `category`, `search`, `in_stock`, with dynamic `reseller_price` (locks price in Redis) |
| `GET` | `/api/v1/products/{sku}/stock` | Reseller API Key | `200 OK` | Real-time aggregated `total_quantity`, `in_stock`, and `reseller_price` |
| `POST` | `/api/v1/orders` | Reseller API Key | `202 Accepted` | Validates items, stock & idempotency; queues `ProcessOrderRoutingJob` |
| `GET` | `/api/v1/orders/{id}` | Reseller API Key | `200 OK` | Order status, `tracking_number`, `carrier`, split breakdown & timestamps |
| `POST` | `/api/v1/orders/{id}/cancel` | Reseller API Key | `200 OK` / `409` | Cancels `PENDING`/`REVIEW_REQUIRED` order (or forwards cancel if wholesaler supports it) |
| `POST` | `/internal/v1/sync/wholesaler/{id}` | Admin / Internal | `202 Accepted` | Triggers on-demand `SyncWholesalerCatalogJob` |
| `POST` | `/internal/v1/webhooks/wholesaler/{slug}` | HMAC Signature | `200 OK` | Real-time stock/order status ingestion from wholesaler |

### 5.3 Outbound Reseller Webhook (`DispatchResellerWebhookJob`)
- **Events:** `order.status_updated` (`PLACED`, `PARTIALLY_PLACED`, `DISPATCHED`, `DELIVERED`, `FAILED`, `CANCELLED`), `order.review_required`.
- **Signature Header:** `X-Azan-Signature: sha256=<hash_hmac('sha256', $rawJson, $reseller->webhook_secret)>` and `X-Azan-Event: order.status_updated`.
- **Retries:** 5 attempts with exponential backoff `[10s, 30s, 120s, 600s, 1800s]`; every attempt logged to `mysql2.api_logs` (`channel = reseller_webhook`).

---

## 6. Background Queues, Workers, Scheduler & Artisan Commands

### 6.1 Queues & Jobs (`app/Jobs/WholesalerRouting/`)

| Job Class | Queue | Retries / Backoff | Responsibility |
|---|---|---|---|
| `SyncWholesalerCatalogJob` | `wholesaler_sync` | `3` / `[30, 120, 300]` | Pulls catalog/stock via adapter, runs `ProductDeduplicationService` & `StockLedgerService`, updates `last_synced_at` |
| `ProcessWholesalerWebhookJob` | `wholesaler_sync` | `3` / `[10, 30, 60]` | Processes verified inbound stock/tracking webhooks asynchronously |
| `ProcessOrderRoutingJob` | `order_routing` | `3` / `[5, 15, 45]` | Executes `SmartOrderRoutingService::route($orderId)` with locking, failover & split logic |
| `PollWholesalerOrderStatusJob` | `wholesaler_sync` | `2` / `[60, 180]` | Polls tracking/shipment status for placed orders from wholesalers without webhooks |
| `DispatchResellerWebhookJob` | `reseller_webhooks` | `5` / `[10, 30, 120, 600, 1800]` | Delivers HMAC-signed order lifecycle callbacks to reseller `webhook_url` |
| `RecalculateWholesalerHealthJob` | `wholesaler_sync` | `1` | Persists rolling 24h success rate into `wholesalers.health_score` |

### 6.2 Artisan Commands & Cron Schedule (`routes/console.php`, `Asia/Dhaka`)
- `wholesaler:sync {--wholesaler=} {--all}` — Runs every 5 minutes (`withoutOverlapping()`), dispatching `SyncWholesalerCatalogJob` for each active wholesaler whose `sync_interval_minutes` has elapsed.
- `routing:poll-statuses` — Runs every 15 minutes for `PLACED` / `PARTIALLY_PLACED` orders to fetch carrier tracking numbers.
- `routing:recalculate-health` — Runs every 10 minutes to refresh `wholesalers.health_score`.
- `routing:prune-api-logs {--days=30}` — Runs daily at `03:00` to prune old rows from `mysql2.api_logs`.

---

## 7. Admin Panel UI & RBAC Permissions

### 7.1 Spatie Permissions (`group_name = 'wholesaler-routing'`)
Seeded in migration & synced to `SuperAdmin`:
- `wholesaler-list`, `wholesaler-create`, `wholesaler-edit`, `wholesaler-sync`
- `master-catalog-list`, `master-catalog-manage`, `dedup-review-manage`
- `routed-order-list`, `routed-order-manage` (approve slippage-held orders, manual reroute/retry)
- `routing-health-view`, `api-log-list`

### 7.2 Admin Screens (`resources/views/admin/pages/wholesaler-routing/`)
Styled natively with `public/admin/assets/custom/modern-theme.css` (Midnight Slate & Indigo theme) and added as a dedicated **Order Routing** section in `resources/views/admin/partials/sidebar.blade.php`:
1. **Routing & Health Dashboard (`/admin/routing/dashboard`):** Live API success/failure rate, avg latency chart (Highcharts), per-wholesaler health gauges, orders in `ROUTING` / `REVIEW_REQUIRED` / `FAILED`.
2. **Wholesalers Manager (`/admin/routing/wholesalers`):** CRUD, encrypted credentials form, adapter selector, priority score, rate limit, connection test button, manual "Sync Now" trigger.
3. **Master Catalog & Wholesaler Mappings (`/admin/routing/catalog`):** Combined stock view per Master SKU, expandable breakdown of every wholesaler's price & stock, link to existing `products.id`.
4. **Deduplication Review Queue (`/admin/routing/dedup-reviews`):** Side-by-side comparison of incoming unmapped items vs. suggested Master SKU with confidence score (`Link` / `Create New` / `Reject`).
5. **Stock Movements Ledger (`/admin/routing/stock-movements`):** Filterable double-entry ledger (`SYNC_IN`, `RESERVED`, `COMMITTED`, `RELEASED`, `AUDIT`) + manual stock audit modal.
6. **Routed Orders & Attempt Timeline (`/admin/routing/orders`):** Full order lifecycle view showing every `order_routings` attempt (1st fail → 2nd failover success, split allocations, cost vs. reseller margin profit, one-click retry/approve slippage).
7. **Raw API Logs Viewer (`/admin/routing/api-logs`):** Paginated viewer reading from `mysql2.api_logs` with direction/channel/status/correlation filters and formatted JSON request/response inspector.
8. **Reseller API & Margin Settings (integrated into `/admin/people/resellers`):** Generate/rotate `X-API-KEY` & `X-API-SECRET`, configure margin type/value, `split_allowed`, `max_slippage_percent`, webhook URL & test ping.

---

## 8. Exact Codebase File Blueprint

```text
app/
├── Console/Commands/WholesalerRouting/
│   ├── SyncWholesalersCommand.php
│   ├── PollWholesalerStatusesCommand.php
│   ├── RecalculateWholesalerHealthCommand.php
│   └── PruneApiLogsCommand.php
├── Contracts/WholesalerRouting/
│   ├── WholesalerAdapterInterface.php
│   ├── WholesalerRepositoryInterface.php
│   ├── MasterProductRepositoryInterface.php
│   └── RoutedOrderRepositoryInterface.php
├── Data/WholesalerRouting/
│   ├── WholesalerCatalogItemData.php
│   ├── WholesalerOrderPayload.php
│   ├── WholesalerOrderResult.php
│   ├── WholesalerStatusResult.php
│   └── RoutingDecisionData.php
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/
│   │   │   ├── ProductCatalogController.php
│   │   │   ├── ProductStockController.php
│   │   │   ├── OrderController.php
│   │   │   └── InternalWholesalerSyncController.php
│   │   └── WholesalerRouting/
│   │       ├── RoutingDashboardController.php
│   │       ├── WholesalerController.php
│   │       ├── MasterCatalogController.php
│   │       ├── DedupReviewController.php
│   │       ├── StockMovementController.php
│   │       ├── RoutedOrderController.php
│   │       └── ApiLogController.php
│   ├── Middleware/
│   │   ├── AuthenticateResellerApi.php
│   │   └── LogApiTraffic.php
│   ├── Requests/WholesalerRouting/
│   │   ├── StoreWholesalerRequest.php
│   │   ├── CreateResellerOrderRequest.php
│   │   ├── ResolveDedupReviewRequest.php
│   │   └── ManualStockAuditRequest.php
│   └── Resources/WholesalerRouting/
│       ├── ResellerProductResource.php
│       └── RoutedOrderResource.php
├── Jobs/WholesalerRouting/
│   ├── SyncWholesalerCatalogJob.php
│   ├── ProcessWholesalerWebhookJob.php
│   ├── ProcessOrderRoutingJob.php
│   ├── PollWholesalerOrderStatusJob.php
│   ├── DispatchResellerWebhookJob.php
│   └── RecalculateWholesalerHealthJob.php
├── Models/WholesalerRouting/
│   ├── Wholesaler.php
│   ├── MasterProduct.php
│   ├── WholesalerProduct.php
│   ├── ProductDedupReview.php
│   ├── StockMovement.php
│   ├── RoutedOrder.php
│   ├── RoutedOrderItem.php
│   ├── OrderRouting.php
│   └── ApiLog.php                        # $connection = 'mysql2'
├── Providers/
│   └── WholesalerRoutingServiceProvider.php
├── Repositories/WholesalerRouting/
│   ├── WholesalerRepository.php
│   ├── MasterProductRepository.php
│   └── RoutedOrderRepository.php
└── Services/WholesalerRouting/
    ├── Adapters/
    │   ├── WholesalerAdapterManager.php
    │   ├── InternalWarehouseAdapter.php
    │   └── GenericRestWholesalerAdapter.php
    ├── ProductDeduplicationService.php
    ├── StockLedgerService.php
    ├── ResellerPricingService.php
    ├── WholesalerHealthService.php
    └── SmartOrderRoutingService.php

config/
└── wholesaler-routing.php

database/migrations/
├── 2026_11_29_000001_create_wholesaler_routing_tables.php
├── 2026_11_29_000002_add_routing_api_columns_to_resellers_table.php
├── 2026_11_29_000003_create_api_logs_table_on_logs_db.php
└── 2026_11_29_000004_seed_wholesaler_routing_permissions.php

routes/
├── wholesalerRouting.php                 # Admin UI routes (required by web.php)
└── api.php                               # /api/v1/* & /internal/v1/* routes

resources/views/admin/pages/wholesaler-routing/
├── dashboard.blade.php
├── wholesalers/{index,create,edit}.blade.php
├── catalog/index.blade.php
├── dedup-reviews/index.blade.php
├── stock-movements/index.blade.php
├── orders/{index,show}.blade.php
└── api-logs/index.blade.php

tests/
├── Feature/WholesalerRouting/
│   ├── ResellerApiAuthAndCatalogTest.php
│   ├── SmartOrderRoutingFailoverTest.php
│   ├── SplitOrderRoutingTest.php
│   ├── CostSlippageHoldTest.php
│   ├── ConcurrentStockLockingTest.php
│   └── WholesalerWebhookIngestionTest.php
└── Unit/WholesalerRouting/
    ├── ProductDeduplicationTest.php
    ├── ResellerPricingCalculationTest.php
    └── StockLedgerMovementTest.php
```

---

## 9. Edge Cases, Concurrency, Failover & Testing Matrix

| Edge Case | Risk | Engineered Mitigation | Automated Test Verification |
|---|---|---|---|
| **Concurrent Orders (Race Condition)** | Two resellers order last 2 units simultaneously → oversell | `DB::transaction()` + `SELECT ... FOR UPDATE` on `wholesaler_products`; reserve & commit before external HTTP call | `ConcurrentStockLockingTest`: asserts second reservation sees post-debit stock and falls back to Wholesaler #2 |
| **Wholesaler API 5xx / Timeout** | Order stuck or silently lost | Catch timeout/5xx, log `order_routings (FAILED)`, issue `RELEASED` stock movement, penalize Redis health, auto-failover to next candidate | `SmartOrderRoutingFailoverTest`: fakes W1 returning HTTP 500 and asserts W2 receives order with `attempt_number = 2` |
| **All Wholesalers Fail** | Stock remains locked forever | Every failed attempt releases its own `RESERVED` stock; order transitions to `FAILED` + outbound webhook sent | `SmartOrderRoutingFailoverTest`: asserts `reserved_stock = 0`, `status = FAILED`, webhook queued |
| **Price Spike / Slippage Conflict** | Wholesaler raises cost > `+2%` between catalog read & order placement | Compare live `wholesale_price` vs. Redis locked quote; if slippage > `max_slippage_percent`, try cheaper candidate or hold order as `REVIEW_REQUIRED` | `CostSlippageHoldTest`: asserts `+5%` jump halts order into `REVIEW_REQUIRED` without placing |
| **Duplicate Reseller Request** | Network retry submits same order twice | Unique `(reseller_id, reseller_order_id)` constraint; returns existing order payload (`200 OK`) idempotently | `ResellerApiAuthAndCatalogTest`: duplicate `POST /api/v1/orders` creates only 1 row |
| **Partial Split-Order Failure** | Sub-order A succeeds, sub-order B fails | Attempts `cancelOrder()` on A when supported; otherwise flags `PARTIALLY_PLACED` + admin alert + full `order_routings` trace | `SplitOrderRoutingTest`: verifies multi-wholesaler allocation and partial-failure compensation |
| **Stale / Disconnected Wholesaler** | Sync stops, fake stock remains sellable | Admin-configurable `stale_stock_hours` marks un-synced `wholesaler_products` ineligible for routing | `SyncWholesalerCatalogJob` + health check test |
| **Log Bloat on Production DB** | Raw API JSON payloads slow down checkout | `api_logs` stored on dedicated **`mysql2` (`activity_log`)** DB + daily 30-day pruning command | `PruneApiLogsCommand` + dual-SQLite test harness |

---

## 10. Phased Implementation Roadmap

### Phase 1 — Foundation, Schema & Permissions
- Create `config/wholesaler-routing.php` and register `WholesalerRoutingServiceProvider`.
- Run the 4 migrations (`wholesaler_routing_tables`, `resellers` API columns, `mysql2.api_logs`, Spatie permissions).
- Implement all 9 Eloquent models (`HasUuids`, casts, encrypted credentials, `ApiLog` on `mysql2`) and 3 Repositories.
- **Done Criteria:** Migrations run cleanly on `wholesale_database` + `activity_log`, and all model relationships pass unit tests.

### Phase 2 — Adapter Layer, Sync Workers & Deduplication
- Build `WholesalerAdapterInterface`, `WholesalerAdapterManager`, `InternalWarehouseAdapter` (Azan local warehouses), and `GenericRestWholesalerAdapter`.
- Implement `ProductDeduplicationService`, `StockLedgerService`, `SyncWholesalerCatalogJob`, `ProcessWholesalerWebhookJob`, and `wholesaler:sync` scheduler entry.
- **Done Criteria:** Local warehouses and a mocked external wholesaler sync into `master_products` / `wholesaler_products` with accurate `stock_movements` and dedup review items.

### Phase 3 — Smart Order Routing Engine
- Implement `WholesalerHealthService`, `ResellerPricingService` (Redis price locks + slippage check), and `SmartOrderRoutingService` (ranking, `FOR UPDATE` reservation, auto-failover, split-order allocator).
- Build `ProcessOrderRoutingJob`, `PollWholesalerOrderStatusJob`, and `DispatchResellerWebhookJob`.
- **Done Criteria:** All routing, failover, split-order, slippage, and concurrency tests pass.

### Phase 4 — Reseller REST API Gateway & Webhooks
- Implement `AuthenticateResellerApi`, `LogApiTraffic` (writing to `mysql2.api_logs`), per-reseller rate limiting, Form Requests, and API Resources.
- Mount `/api/v1/products`, `/api/v1/products/{sku}/stock`, `/api/v1/orders`, `/api/v1/orders/{id}`, `/internal/v1/sync/wholesaler/{id}`, and `/internal/v1/webhooks/wholesaler/{slug}` in `routes/api.php`.
- **Done Criteria:** Postman/Feature test suite validates end-to-end reseller auth, rate limiting, idempotency, order placement (`202 Accepted`), status lookup, and HMAC-signed webhooks.

### Phase 5 — Admin Panel UI, Monitoring & Production Hardening
- Add `routes/wholesalerRouting.php` and sidebar navigation menu under **Order Routing**.
- Build all 7 Admin Blade modules styled with `modern-theme.css` (Health Dashboard, Wholesalers, Master Catalog, Dedup Review Queue, Stock Ledger, Routed Orders Timeline, Raw API Logs Inspector) + Reseller API key management panel.
- Run full PHPUnit suite (`php artisan test --testsuite=Feature,Unit`) and verify queue workers (`wholesaler_sync`, `order_routing`, `reseller_webhooks`).
