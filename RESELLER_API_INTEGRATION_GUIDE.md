# satronga.com — Reseller API Integration Guide (v1)

**Platform:** satronga.com Multi-Wholesaler Product Aggregation & Smart Order Routing API  
**API Version:** `v1`  
**Protocol:** REST / JSON over HTTPS  
**Default Currency:** `BDT`  
**Last Updated:** 2026-11-29

---

## Table of Contents

1. [Overview & Architecture](#1-overview--architecture)
2. [Base URLs & Environments](#2-base-urls--environments)
3. [Onboarding & API Credentials](#3-onboarding--api-credentials)
4. [Authentication](#4-authentication)
5. [Rate Limiting & Throttling](#5-rate-limiting--throttling)
6. [Pricing, Margin, Price Lock & Slippage Protection](#6-pricing-margin-price-lock--slippage-protection)
7. [API Endpoints Reference](#7-api-endpoints-reference)
   - [7.1 List Master Catalog Products (`GET /products`)](#71-list-master-catalog-products)
   - [7.2 Check Real-Time SKU Stock & Price (`GET /products/{sku}/stock`)](#72-check-real-time-sku-stock--price)
   - [7.3 Create Routed Order (`POST /orders`)](#73-create-routed-order)
   - [7.4 Get Order Status & Tracking (`GET /orders/{id}`)](#74-get-order-status--tracking)
8. [Idempotency](#8-idempotency)
9. [Order Lifecycle & Smart Routing Behavior](#9-order-lifecycle--smart-routing-behavior)
10. [Webhooks & HMAC Signature Verification](#10-webhooks--hmac-signature-verification)
11. [Code Examples (PHP, Node.js, Python)](#11-code-examples-php-nodejs-python)
12. [Error Handling & HTTP Status Codes](#12-error-handling--http-status-codes)
13. [Go-Live Integration Checklist](#13-go-live-integration-checklist)

---

## 1. Overview & Architecture

The **satronga.com Reseller API (v1)** provides a single unified REST interface to browse aggregated inventory across multiple wholesalers, retrieve real-time stock with reseller-specific pricing, submit orders with automatic supplier routing and failover, and receive asynchronous fulfillment/tracking updates via signed webhooks.

```mermaid
sequenceDiagram
    participant R as Reseller System
    participant API as satronga.com API (/api/v1)
    participant Q as Smart Routing Engine
    participant W as Best Wholesaler(s)

    R->>API: GET /products or GET /products/{sku}/stock
    API-->>R: Aggregated stock + locked reseller price
    R->>API: POST /orders (reseller_order_id + items + shipping)
    API-->>R: 202 Accepted (order_id, status: PROCESSING)
    API->>Q: Enqueue ProcessOrderRoutingJob
    Q->>W: Reserve stock & place order (with automatic failover)
    W-->>Q: Supplier confirmation + tracking number
    Q->>R: POST Reseller Webhook (X-Satronga-Signature)
    R->>API: GET /orders/{id} (optional polling fallback)
    API-->>R: 200 OK (status: PLACED / DISPATCHED / tracking)
```

---

## 2. Base URLs & Environments

| Environment | Base URL |
|---|---|
| **Production** | `https://satronga.com/api/v1` |
| **Local / Staging (Laragon)** | `http://localhost/azan-wholsales/public/api/v1` |

All requests and responses use **UTF-8 JSON**. Always include:

```http
Accept: application/json
Content-Type: application/json
```

---

## 3. Onboarding & API Credentials

Reseller credentials are provisioned by a satronga.com administrator in the admin panel under **Smart Order Routing → Reseller API Keys** (`/admin/routing/reseller-api`).

### Provisioned Credentials

| Credential | Prefix Format | Storage | Purpose |
|---|---|---|---|
| **API Key** | `str_live_<32 chars>` | Stored in DB | Sent in `X-API-KEY` request header |
| **API Secret** | `str_sec_<40 chars>` | Bcrypt-hashed (`api_secret_hash`) — shown **once** | Sent in `X-API-SECRET` request header |
| **Webhook Secret** | `str_wh_<32 chars>` | Stored per reseller | Used to verify `X-Satronga-Signature` on incoming webhooks |

> **Security Notice:** The plaintext `API Secret` is displayed only once at generation time. Store it immediately in a secrets manager or `.env` file. If lost, ask an administrator to regenerate credentials (which immediately invalidates the previous pair).

### Configurable Account Settings

Administrators can configure the following routing parameters per reseller account:

| Setting | Type / Range | Default | Description |
|---|---|---|---|
| `api_status` | `ACTIVE` \| `BLOCKED` | `ACTIVE` | Enables or immediately suspends API access |
| `margin_type` | `PERCENTAGE` \| `FIXED` | `PERCENTAGE` | How your reseller price is calculated from wholesale base cost |
| `margin_value` | `0` – `999999` | Account setting | Markup percentage (e.g., `10` = +10%) or fixed BDT amount |
| `price_lock_minutes` | `1` – `1440` min | `10` min | How long a quoted SKU price remains locked in cache |
| `max_slippage_percent` | `0` – `100` % | `2.00` % | Max allowed wholesale cost increase before holding order for review |
| `split_allowed` | `true` \| `false` | `false` | Allows fulfilling a single order across multiple wholesalers if no single supplier has full stock |
| `rate_limit_per_min` | `10` – `5000` req/min | `120` req/min | Per-reseller API request quota |
| `webhook_url` | Valid HTTPS URL | `null` | Endpoint that receives order status & tracking push notifications |
| `allowed_category_ids` | `int[]` \| `null` | `null` (all) | Optional category whitelist restricting which SKUs the reseller can view/order |

---

## 4. Authentication

Every request to `/api/v1/*` must authenticate using two custom HTTP headers:

```http
X-API-KEY: str_live_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
X-API-SECRET: str_sec_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
Accept: application/json
```

### Authentication Failure Responses

- **Missing headers (`401 Unauthorized`):**
```json
{
  "success": false,
  "message": "Missing X-API-KEY or X-API-SECRET headers."
}
```

- **Invalid key/secret or suspended account (`401 Unauthorized`):**
```json
{
  "success": false,
  "message": "Invalid or suspended reseller API credentials."
}
```

### Best Practices
- Never expose `X-API-KEY` or `X-API-SECRET` in frontend browser code or mobile app bundles. Always proxy requests through your backend server.
- Always call the API over **HTTPS** in production.
- Every inbound API call and outbound webhook is recorded in the platform's audit trail (`api_logs`) with latency and status metadata.

---

## 5. Rate Limiting & Throttling

API traffic is rate-limited per authenticated reseller account via the `reseller-api` limiter:

- **Default quota:** `120 requests / minute` (configurable per reseller between `10` and `5000 req/min`).
- Standard rate-limit headers are returned on responses:
  - `X-RateLimit-Limit`: Your maximum requests per minute.
  - `X-RateLimit-Remaining`: Remaining requests in the current window.
  - `Retry-After`: Seconds to wait before retrying (included on `429` responses).

When you exceed your quota, the API returns **`429 Too Many Requests`**:

```json
{
  "message": "Too Many Attempts."
}
```

**Recommended Client Strategy:**
- Cache catalog responses (`GET /products`) locally and sync periodically (e.g., every 10–15 minutes).
- Use `GET /products/{sku}/stock` selectively at checkout/cart validation rather than polling in tight loops.
- Implement exponential backoff honoring the `Retry-After` header whenever `429` is received.

---

## 6. Pricing, Margin, Price Lock & Slippage Protection

### Reseller Price Calculation

Each product in the Master Catalog has an aggregated wholesale `base_price`. Your `reseller_price` is computed dynamically:

- **`PERCENTAGE` margin:**
  `reseller_price = round(base_price * (1 + margin_value / 100), 2)`
  *Example:* Base cost `500.00 BDT` with `10%` margin → **`550.00 BDT`**.
- **`FIXED` margin:**
  `reseller_price = round(base_price + margin_value, 2)`
  *Example:* Base cost `500.00 BDT` with `40 BDT` fixed margin → **`540.00 BDT`**.

### Price Lock Window

Whenever you call `GET /products` or `GET /products/{sku}/stock`, the quoted wholesale and reseller prices are cached under your account for your configured `price_lock_minutes` window (default **10 minutes**). If you place an order via `POST /orders` within that window, the locked price is honored automatically.

### Slippage Protection

During asynchronous routing, if a supplier's live wholesale cost has increased above your `max_slippage_percent` threshold (default **2.00%**) compared to the quoted wholesale price:
- The engine skips that supplier and tries the next eligible wholesaler.
- If no supplier meets the threshold, the order is **not** placed at a loss; instead, it transitions to **`REVIEW_REQUIRED`** so an operator can review or approve it.

---

## 7. API Endpoints Reference

### 7.1 List Master Catalog Products

Retrieves a paginated list of active Master Catalog products ordered by highest available stock, including your account-specific `reseller_price`.

- **Endpoint:** `GET /api/v1/products`
- **Auth:** Required (`X-API-KEY`, `X-API-SECRET`)

#### Query Parameters

| Parameter | Type | Required | Default | Description |
|---|---|---|---|---|
| `page` | integer | No | `1` | Page number for pagination |
| `limit` | integer | No | `20` | Items per page (`1` to `100`) |
| `search` | string | No | `""` | Partial match against `master_sku`, `title`, or `upc_ean` |
| `category` | integer | No | `null` | Filter by `category_id` |
| `in_stock` | boolean | No | `false` | Pass `1` or `true` to return only SKUs with `available_stock > 0` |

> If your account has `allowed_category_ids` configured, results are automatically restricted to those categories.

#### Example Request

```bash
curl -X GET "https://satronga.com/api/v1/products?page=1&limit=20&in_stock=1&search=serum" \
  -H "Accept: application/json" \
  -H "X-API-KEY: str_live_your_api_key_here" \
  -H "X-API-SECRET: str_sec_your_api_secret_here"
```

#### Success Response (`200 OK`)

```json
{
  "success": true,
  "site": "satronga.com",
  "data": [
    {
      "master_sku": "MST-000142",
      "title": "Vitamin C Brightening Serum 30ml",
      "upc_ean": "8901234567890",
      "category_id": 14,
      "available_stock": 85,
      "reseller_price": 462.00,
      "currency": "BDT"
    },
    {
      "master_sku": "MST-000208",
      "title": "Hyaluronic Hydrating Serum 50ml",
      "upc_ean": "8901234567891",
      "category_id": 14,
      "available_stock": 40,
      "reseller_price": 594.00,
      "currency": "BDT"
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 20,
    "total": 2,
    "last_page": 1
  }
}
```

---

### 7.2 Check Real-Time SKU Stock & Price

Checks current aggregated stock across all healthy active wholesalers for a single `master_sku` and refreshes your price lock quote.

- **Endpoint:** `GET /api/v1/products/{sku}/stock`
- **Auth:** Required (`X-API-KEY`, `X-API-SECRET`)

#### Path Parameters

| Parameter | Type | Required | Description |
|---|---|---|---|
| `sku` | string | Yes | The `master_sku` identifier (e.g., `MST-000142`) |

#### Example Request

```bash
curl -X GET "https://satronga.com/api/v1/products/MST-000142/stock" \
  -H "Accept: application/json" \
  -H "X-API-KEY: str_live_your_api_key_here" \
  -H "X-API-SECRET: str_sec_your_api_secret_here"
```

#### Success Response (`200 OK`)

```json
{
  "success": true,
  "master_sku": "MST-000142",
  "in_stock": true,
  "total_quantity": 85,
  "reseller_price": 462.00,
  "currency": "BDT"
}
```

#### Error Responses

- **SKU not found or inactive (`404 Not Found`):**
```json
{
  "success": false,
  "message": "Product SKU not found."
}
```

- **SKU outside reseller's allowed categories (`403 Forbidden`):**
```json
{
  "success": false,
  "message": "This SKU is outside your allowed categories."
}
```

---

### 7.3 Create Routed Order

Submits a new order for asynchronous smart routing. The platform validates SKU availability and permissions synchronously, locks prices, creates the order record, and dispatches `ProcessOrderRoutingJob` to reserve inventory and place the order with the optimal wholesaler(s).

- **Endpoint:** `POST /api/v1/orders`
- **Auth:** Required (`X-API-KEY`, `X-API-SECRET`)

#### Request Body Schema

| Field | Type | Required | Constraints | Description |
|---|---|---|---|---|
| `reseller_order_id` | string | **Yes** | max 100 chars | Your unique order reference (also acts as the **idempotency key**) |
| `items` | array | **Yes** | min 1 item | Line items to fulfill |
| `items[].master_sku` | string | **Yes** | max 64 chars | Valid active `master_sku` |
| `items[].quantity` | integer | **Yes** | min `1` | Requested quantity |
| `shipping_address` | object | **Yes** | — | End-customer delivery details |
| `shipping_address.name` | string | **Yes** | max 150 chars | Recipient full name |
| `shipping_address.street` | string | **Yes** | max 255 chars | Street / house / road address |
| `shipping_address.city` | string | **Yes** | max 100 chars | City or district |
| `shipping_address.zip` | string | No | max 30 chars | Postal / ZIP code (nullable) |
| `shipping_address.phone` | string | **Yes** | max 30 chars | Recipient contact phone number |

#### Example Request

```bash
curl -X POST "https://satronga.com/api/v1/orders" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "X-API-KEY: str_live_your_api_key_here" \
  -H "X-API-SECRET: str_sec_your_api_secret_here" \
  -d '{
    "reseller_order_id": "SHOP-2026-000981",
    "items": [
      {
        "master_sku": "MST-000142",
        "quantity": 3
      },
      {
        "master_sku": "MST-000208",
        "quantity": 1
      }
    ],
    "shipping_address": {
      "name": "Tanvir Ahmed",
      "street": "House 14, Road 7, Dhanmondi",
      "city": "Dhaka",
      "zip": "1209",
      "phone": "01711000000"
    }
  }'
```

#### Success Response — New Order Accepted (`202 Accepted`)

```json
{
  "success": true,
  "order_id": "9d8a4b2c-1f5e-4c71-b81d-7e3a9012f6c4",
  "status": "PROCESSING",
  "total_amount": 1980.00,
  "currency": "BDT",
  "message": "Order accepted and is being routed to the optimal supplier."
}
```

#### Success Response — Duplicate / Idempotent Replay (`200 OK`)

If `reseller_order_id` was already submitted by your account:

```json
{
  "success": true,
  "order_id": "9d8a4b2c-1f5e-4c71-b81d-7e3a9012f6c4",
  "status": "PLACED",
  "message": "Duplicate request matched existing order (idempotent response)."
}
```

#### Error Responses

- **Validation Error (`422 Unprocessable Entity`):**
```json
{
  "message": "The items.0.quantity field must be at least 1.",
  "errors": {
    "items.0.quantity": [
      "The items.0.quantity field must be at least 1."
    ]
  }
}
```

- **Unknown or Inactive SKU (`422 Unprocessable Entity`):**
```json
{
  "success": false,
  "message": "Master SKU [MST-INVALID] not found or inactive."
}
```

- **Category Not Permitted (`403 Forbidden`):**
```json
{
  "success": false,
  "message": "Master SKU [MST-000142] is not permitted for your account."
}
```

- **Insufficient Aggregated Stock (`409 Conflict`):**
```json
{
  "success": false,
  "message": "Insufficient aggregated stock for SKU [MST-000142] (available: 2)."
}
```

---

### 7.4 Get Order Status & Tracking

Retrieves the latest status, line-item fulfillment counts, split-order indicator, carrier/tracking details, and any failure reason for an order belonging to your account.

- **Endpoint:** `GET /api/v1/orders/{id}`
- **Auth:** Required (`X-API-KEY`, `X-API-SECRET`)

#### Path Parameters

| Parameter | Type | Required | Description |
|---|---|---|---|
| `id` | UUID string | Yes | The `order_id` returned by `POST /api/v1/orders` |

#### Example Request

```bash
curl -X GET "https://satronga.com/api/v1/orders/9d8a4b2c-1f5e-4c71-b81d-7e3a9012f6c4" \
  -H "Accept: application/json" \
  -H "X-API-KEY: str_live_your_api_key_here" \
  -H "X-API-SECRET: str_sec_your_api_secret_here"
```

#### Success Response (`200 OK`)

```json
{
  "success": true,
  "order_id": "9d8a4b2c-1f5e-4c71-b81d-7e3a9012f6c4",
  "reseller_order_id": "SHOP-2026-000981",
  "status": "PLACED",
  "is_split": false,
  "total_amount": 1980.00,
  "currency": "BDT",
  "tracking_number": "TRK-STR-8849201",
  "carrier": "RedX",
  "failure_reason": null,
  "items": [
    {
      "master_sku": "MST-000142",
      "quantity": 3,
      "fulfilled_quantity": 3,
      "unit_reseller_price": 462.00,
      "line_total": 1386.00
    },
    {
      "master_sku": "MST-000208",
      "quantity": 1,
      "fulfilled_quantity": 1,
      "unit_reseller_price": 594.00,
      "line_total": 594.00
    }
  ],
  "created_at": "2026-11-29T03:50:12+06:00"
}
```

#### Error Response (`404 Not Found`)

Returned if the order does not exist or belongs to another reseller account:

```json
{
  "success": false,
  "message": "Order not found."
}
```

---

## 8. Idempotency

`POST /api/v1/orders` is **strictly idempotent** per `(reseller_id, reseller_order_id)`:

1. Always generate a stable, unique `reseller_order_id` on your side **before** sending `POST /api/v1/orders` (e.g., your storefront order number `SHOP-2026-000981`).
2. If a network timeout or `5xx` error occurs, safely retry with the **exact same `reseller_order_id`**.
3. If the initial request already succeeded, satronga.com will **not** create a duplicate order and will return `200 OK` containing the original `order_id` and current `status`.

---

## 9. Order Lifecycle & Smart Routing Behavior

### Order Status Reference

| Status | Meaning | Next Action for Reseller |
|---|---|---|
| `PENDING` | Order created in database, waiting in routing queue | Wait for webhook or poll `GET /orders/{id}` |
| `ROUTING` | Routing worker is actively reserving stock and calling wholesaler(s) | Wait for webhook or poll |
| `PLACED` | All requested quantities successfully placed with wholesaler(s) | Confirm fulfillment to customer; store `tracking_number` if present |
| `PARTIALLY_PLACED` | Some units fulfilled (`fulfilled_quantity < quantity`), typically when `split_allowed = true` | Inspect per-item `fulfilled_quantity` and `failure_reason` |
| `REVIEW_REQUIRED` | Held because live wholesale cost exceeded `max_slippage_percent` | Await manual review/re-routing by satronga.com operations |
| `DISPATCHED` | Shipment handed to courier; `tracking_number` & `carrier` populated | Notify end customer with tracking details |
| `DELIVERED` | Delivery completed | Mark order completed |
| `FAILED` | All eligible wholesalers failed or lacked stock at routing time | Inspect `failure_reason`; notify customer or cancel |
| `CANCELLED` | Order cancelled | Refund/void on reseller side |

```mermaid
stateDiagram-v2
    [*] --> PENDING: POST /api/v1/orders (202)
    PENDING --> ROUTING: Worker dequeues job
    ROUTING --> PLACED: All items fulfilled
    ROUTING --> PARTIALLY_PLACED: Partial split fulfillment
    ROUTING --> REVIEW_REQUIRED: Cost slippage > max_slippage_percent
    ROUTING --> FAILED: All suppliers failed / OOS
    REVIEW_REQUIRED --> PLACED: Operator approves & re-routes
    REVIEW_REQUIRED --> CANCELLED: Operator cancels
    PLACED --> DISPATCHED: Courier pickup
    PARTIALLY_PLACED --> DISPATCHED: Courier pickup
    DISPATCHED --> DELIVERED: Customer receives parcel
```

### How Smart Order Routing Selects Suppliers

For every line item, the engine automatically:
1. Filters active, recently synced wholesalers (`stale_stock_hours` default 24h) and deprioritizes penalized/unhealthy suppliers.
2. Ranks eligible candidates by:
   - **Rule 1:** Highest available `current_stock` first.
   - **Rule 2:** Lowest `wholesale_price` as tie-breaker.
   - **Rule 3:** Highest `priority_score + health_score`.
3. Acquires a pessimistic database row lock (`SELECT ... FOR UPDATE`) to reserve stock before calling the external wholesaler API.
4. **Automatic Failover:** If the top supplier fails or times out, stock is released back to the ledger, the supplier's health score is updated, and the engine immediately falls over to the next candidate.
5. **Split Fulfillment (Optional):** If no single supplier has the full quantity and your account has `split_allowed = true`, the engine splits quantities across multiple wholesalers and sets `is_split: true`.

---

## 10. Webhooks & HMAC Signature Verification

When `webhook_url` is configured on your reseller account, satronga.com sends an asynchronous HTTP `POST` request whenever an order completes routing or its status changes.

### Outbound Webhook Headers

```http
Content-Type: application/json
X-Satronga-Event: order.status_updated
X-Satronga-Signature: sha256=8f4e2a9c1b...64-char-hex-digest
```

> `X-Satronga-Signature` is included whenever `webhook_secret` is configured on your account (always generated by default with `str_wh_...`).

### Webhook Payload Example

```json
{
  "event": "order.status_updated",
  "site": "satronga.com",
  "order_id": "9d8a4b2c-1f5e-4c71-b81d-7e3a9012f6c4",
  "reseller_order_id": "SHOP-2026-000981",
  "status": "PLACED",
  "tracking_number": "TRK-STR-8849201",
  "carrier": "RedX",
  "is_split": false,
  "updated_at": "2026-11-29T03:50:18+06:00"
}
```

### Delivery & Retry Policy

- **HTTP Timeout:** `15 seconds` per attempt.
- **Success Criteria:** Any `2xx` HTTP response (`200`–`299`). Return `200 OK` quickly and process heavy business logic asynchronously in your own queue.
- **Retry Schedule:** Up to **5 attempts** with exponential backoff delays:
  - Attempt 1: Immediate
  - Attempt 2: +10 seconds
  - Attempt 3: +30 seconds
  - Attempt 4: +2 minutes (`120s`)
  - Attempt 5: +10 minutes (`600s`) / final backoff `1800s`
- **Idempotent Handling:** Your webhook handler should handle duplicate deliveries gracefully using `(order_id, status, updated_at)`.

### Verifying `X-Satronga-Signature`

Always verify the signature against the **raw request body bytes** (before JSON parsing) using a constant-time comparison function.

#### PHP (Laravel Controller)

```php
<?php

use Illuminate\Http\Request;

public function handleSatrongaWebhook(Request $request)
{
    $secret = config('services.satronga.webhook_secret'); // str_wh_...
    $signature = (string) $request->header('X-Satronga-Signature', '');
    $rawBody = $request->getContent();

    $expected = 'sha256=' . hash_hmac('sha256', $rawBody, $secret);

    if (! hash_equals($expected, $signature)) {
        return response()->json(['error' => 'Invalid signature'], 401);
    }

    $payload = $request->json()->all();
    // Process: $payload['reseller_order_id'], $payload['status'], $payload['tracking_number']

    return response()->json(['received' => true], 200);
}
```

#### Node.js (Express)

```javascript
const crypto = require('crypto');
const express = require('express');
const app = express();

// Use express.raw() on the webhook route to preserve exact body bytes
app.post('/webhooks/satronga', express.raw({ type: 'application/json' }), (req, res) => {
  const secret = process.env.SATRONGA_WEBHOOK_SECRET; // str_wh_...
  const signature = req.header('X-Satronga-Signature') || '';
  const expected = 'sha256=' + crypto.createHmac('sha256', secret).update(req.body).digest('hex');

  const sigBuf = Buffer.from(signature);
  const expBuf = Buffer.from(expected);

  if (sigBuf.length !== expBuf.length || !crypto.timingSafeEqual(sigBuf, expBuf)) {
    return res.status(401).json({ error: 'Invalid signature' });
  }

  const event = JSON.parse(req.body.toString('utf8'));
  console.log('Satronga webhook:', event.reseller_order_id, event.status, event.tracking_number);

  return res.status(200).json({ received: true });
});
```

#### Python (FastAPI)

```python
import hmac
import hashlib
import os
from fastapi import FastAPI, Request, HTTPException

app = FastAPI()

@app.post("/webhooks/satronga")
async def satronga_webhook(request: Request):
    secret = os.environ["SATRONGA_WEBHOOK_SECRET"].encode("utf-8")
    signature = request.headers.get("X-Satronga-Signature", "")
    raw_body = await request.body()

    expected = "sha256=" + hmac.new(secret, raw_body, hashlib.sha256).hexdigest()
    if not hmac.compare_digest(expected, signature):
        raise HTTPException(status_code=401, detail="Invalid signature")

    payload = await request.json()
    # Handle payload["reseller_order_id"], payload["status"], payload["tracking_number"]
    return {"received": True}
```

---

## 11. Code Examples (PHP, Node.js, Python)

### PHP (Laravel `Http` Client)

```php
<?php

use Illuminate\Support\Facades\Http;

class SatrongaResellerClient
{
    private string $baseUrl;
    private array $headers;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.satronga.base_url'), '/'); // https://satronga.com/api/v1
        $this->headers = [
            'Accept'       => 'application/json',
            'X-API-KEY'    => config('services.satronga.api_key'),
            'X-API-SECRET' => config('services.satronga.api_secret'),
        ];
    }

    public function listProducts(int $page = 1, int $limit = 50, bool $inStock = true): array
    {
        return Http::withHeaders($this->headers)
            ->timeout(15)
            ->get("{$this->baseUrl}/products", [
                'page'     => $page,
                'limit'    => $limit,
                'in_stock' => $inStock ? 1 : 0,
            ])
            ->throw()
            ->json();
    }

    public function checkStock(string $masterSku): array
    {
        return Http::withHeaders($this->headers)
            ->timeout(15)
            ->get("{$this->baseUrl}/products/{$masterSku}/stock")
            ->throw()
            ->json();
    }

    public function createOrder(string $resellerOrderId, array $items, array $shippingAddress): array
    {
        return Http::withHeaders($this->headers)
            ->timeout(15)
            ->post("{$this->baseUrl}/orders", [
                'reseller_order_id' => $resellerOrderId,
                'items'             => $items,
                'shipping_address'  => $shippingAddress,
            ])
            ->throw()
            ->json();
    }

    public function getOrder(string $orderId): array
    {
        return Http::withHeaders($this->headers)
            ->timeout(15)
            ->get("{$this->baseUrl}/orders/{$orderId}")
            ->throw()
            ->json();
    }
}
```

### Node.js (`fetch` — Node 18+)

```javascript
const BASE_URL = process.env.SATRONGA_BASE_URL || 'https://satronga.com/api/v1';
const HEADERS = {
  'Accept': 'application/json',
  'Content-Type': 'application/json',
  'X-API-KEY': process.env.SATRONGA_API_KEY,
  'X-API-SECRET': process.env.SATRONGA_API_SECRET,
};

async function satrongaRequest(path, options = {}) {
  const res = await fetch(`${BASE_URL}${path}`, {
    ...options,
    headers: { ...HEADERS, ...(options.headers || {}) },
  });
  const body = await res.json();
  if (!res.ok) {
    throw new Error(`Satronga API HTTP ${res.status}: ${body.message || JSON.stringify(body)}`);
  }
  return body;
}

// 1. Check live stock & lock price
const stock = await satrongaRequest('/products/MST-000142/stock');

// 2. Place order
const created = await satrongaRequest('/orders', {
  method: 'POST',
  body: JSON.stringify({
    reseller_order_id: 'SHOP-2026-000981',
    items: [{ master_sku: 'MST-000142', quantity: 2 }],
    shipping_address: {
      name: 'Tanvir Ahmed',
      street: 'House 14, Road 7, Dhanmondi',
      city: 'Dhaka',
      zip: '1209',
      phone: '01711000000',
    },
  }),
});

// 3. Query order status
const order = await satrongaRequest(`/orders/${created.order_id}`);
console.log(order);
```

### Python (`requests`)

```python
import os
import requests

BASE_URL = os.environ.get("SATRONGA_BASE_URL", "https://satronga.com/api/v1")
SESSION = requests.Session()
SESSION.headers.update({
    "Accept": "application/json",
    "Content-Type": "application/json",
    "X-API-KEY": os.environ["SATRONGA_API_KEY"],
    "X-API-SECRET": os.environ["SATRONGA_API_SECRET"],
})

# 1. Fetch catalog page
catalog = SESSION.get(f"{BASE_URL}/products", params={"page": 1, "limit": 50, "in_stock": 1}, timeout=15)
catalog.raise_for_status()
print(catalog.json()["data"])

# 2. Submit order
order_resp = SESSION.post(
    f"{BASE_URL}/orders",
    json={
        "reseller_order_id": "SHOP-2026-000981",
        "items": [{"master_sku": "MST-000142", "quantity": 2}],
        "shipping_address": {
            "name": "Tanvir Ahmed",
            "street": "House 14, Road 7, Dhanmondi",
            "city": "Dhaka",
            "zip": "1209",
            "phone": "01711000000",
        },
    },
    timeout=15,
)
order_resp.raise_for_status()
order_id = order_resp.json()["order_id"]

# 3. Poll order status
status_resp = SESSION.get(f"{BASE_URL}/orders/{order_id}", timeout=15)
status_resp.raise_for_status()
print(status_resp.json())
```

---

## 12. Error Handling & HTTP Status Codes

| HTTP Status | Meaning | Common Causes & Resolution |
|---|---|---|
| `200 OK` | Request succeeded (or idempotent replay on `POST /orders`) | Parse JSON body normally |
| `202 Accepted` | Order accepted and queued for asynchronous smart routing | Store `order_id` and await webhook or poll `GET /orders/{id}` |
| `401 Unauthorized` | Authentication failed | Check `X-API-KEY`, `X-API-SECRET`, and verify `api_status` is `ACTIVE` |
| `403 Forbidden` | Category access restricted | Requested SKU is outside your account's `allowed_category_ids` |
| `404 Not Found` | Resource missing | Invalid `master_sku` or `order_id` does not belong to your account |
| `409 Conflict` | Insufficient stock | Requested quantity exceeds live aggregated `total_available_stock` |
| `422 Unprocessable Entity` | Validation error or inactive SKU | Inspect `errors` or `message` and fix payload fields |
| `429 Too Many Requests` | Rate limit exceeded | Back off using `Retry-After` header; reduce polling frequency |
| `500` / `502` / `503` | Temporary server/network error | Retry safely using the same `reseller_order_id` (idempotent) |

---

## 13. Go-Live Integration Checklist

- [ ] Obtained `X-API-KEY`, `X-API-SECRET`, and `webhook_secret` from satronga.com admin and stored them in server-side environment secrets.
- [ ] Confirmed `GET /api/v1/products` returns `200 OK` with expected personalized `reseller_price` values.
- [ ] Confirmed `GET /api/v1/products/{sku}/stock` is called prior to checkout to verify live stock and lock pricing.
- [ ] Implemented unique, deterministic `reseller_order_id` generation and verified duplicate retry returns `200 OK` without creating duplicate orders.
- [ ] Exposed an HTTPS `webhook_url`, registered it in satronga.com admin, and verified `X-Satronga-Signature` HMAC-SHA256 validation against the raw request body.
- [ ] Handled all terminal and intermediate order statuses (`PLACED`, `PARTIALLY_PLACED`, `REVIEW_REQUIRED`, `DISPATCHED`, `DELIVERED`, `FAILED`, `CANCELLED`).
- [ ] Implemented `429` retry-backoff handling and fallback polling via `GET /api/v1/orders/{id}` in case a webhook endpoint is temporarily unreachable.
- [ ] Verified order traffic and webhook deliveries appear cleanly in **Smart Order Routing → API Logs** (`/admin/routing/api-logs`).
