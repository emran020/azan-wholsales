# Legacy Image/Document Migration to S3

Two migration paths, depending on the source:

1. **Products** (`product_images` table, multi-row-per-product) — use `products:migrate-documents-to-s3`.
2. **Every other model** (single column per row: `Brand::logo`, `Category::cover_photo`, etc.) — use the generic `files:migrate-column-to-s3` command.

Both write into the same `files` table (via `HasS3Upload` on each model) and are safe to dry-run first.

---

## Background

The old system stored images/documents as local files referenced by a plain string column (or, for products specifically, rows in `product_images`). The new system uploads to S3 and tracks each file as a row in the polymorphic `files` table.

Every migrated model now exposes the **same accessor API it always had** — e.g. `$brand->logo` still returns a plain string — it's just a live signed S3 URL once migrated, or the untouched legacy value until then. No caller (admin blade, azanapi/eurapi/saversapi) needs to change.

---

## Prerequisites

| Requirement | Detail |
|---|---|
| Docker running | `eurasia_up-suadmin-1` container must be up |
| AWS credentials | Set in `.env` — `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET` |
| Legacy files present | The old `storage/app/public/...` folders from the production server, copied into the container the same way as Step 2 below |
| S3 access | Verify with `php artisan tinker` → `Storage::disk('s3')->exists('staging/')` |

---

## Part 1 — Products (`product_images` table + `manual` column)

### Step 1 — Extract the Backup

```bash
unzip backup.zip -d /tmp/backup/
# or
tar -xzf backup.tar.gz -C /tmp/backup/
```

Locate the image folder inside the extracted backup:

```bash
find /tmp/backup -type d -name "product" | grep images
```

Expected path (one of these):
```
/tmp/backup/storage/app/public/images/product/
/tmp/backup/public/storage/images/product/
```

### Step 2 — Copy Images into the Docker Container

```bash
docker exec eurasia_up-suadmin-1 mkdir -p /var/www/html/storage/app/public/images/product

docker cp /tmp/backup/storage/app/public/images/product/. \
    eurasia_up-suadmin-1:/var/www/html/storage/app/public/images/product/
```

Verify:
```bash
docker exec eurasia_up-suadmin-1 find /var/www/html/storage/app/public/images/product -type f | wc -l
```

### Step 3 — Dry Run

```bash
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 \
    --source=images --dry-run --limit=50
```

| Line prefix | Meaning |
|---|---|
| `READY  product=X  /path/to/file.jpg` | File found locally, ready to upload |
| `MISSING  product=X  storage/images/...` | File not found on disk — backup copy incomplete |
| `SKIP  product=X` | Already migrated, will be skipped |
| `MISSING-PRODUCT  product_id=X` | Product was deleted, image row is orphaned |

### Step 4 — Run the Migration

```bash
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 \
    --source=images --force
```

Each image lands at `staging/public/products/{product_id}/gallery/{uuid}.jpg`, tagged `entity_field=image`, `file_format=image` (the "normal" size — see **Image Variants** below).

### Step 5 — Verify

```bash
docker exec eurasia_up-suadmin-1 php artisan tinker --execute="
echo 'Files table image records: ' . App\Models\File::where('entity_field','image')->count();
"
```

Re-run the dry run — everything should now say `SKIP`.

### Manual/Document column (`products.manual`)

```bash
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 --dry-run
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 --force
```

### Partial / Retry Options

```bash
# Single product only
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 \
    --source=images --force --product-id=140

# Re-migrate (delete existing files records and re-upload)
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 \
    --source=images --force --replace --product-id=140

# Delete local files after successful S3 upload
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 \
    --source=images --force --delete-local
```

---

## Part 2 — Every Other Model (generic command)

Command: `files:migrate-column-to-s3`. Reuses each model's own `HasS3Upload` pipeline (so resize/variants happen exactly like a real upload would), instead of duplicating upload logic per model.

```bash
docker exec eurasia_up-suadmin-1 php artisan files:migrate-column-to-s3 \
    --model="App\Models\Brand" --column=logo --field=logo \
    --dry-run
```

| Option | Meaning |
|---|---|
| `--model=` | Fully-qualified model class |
| `--column=` | Legacy column holding the local path |
| `--field=` | `files.entity_field` to tag rows with (defaults to `--column` — only override when the upload field name differs from the column name, see Homeoffer below) |
| `--id=X --id=Y` | Only migrate specific record IDs |
| `--limit=N` | Cap how many records to scan |
| `--dry-run` | Preview only, no writes (default unless `--force` is passed) |
| `--force` | Required to actually upload |
| `--delete-local` | Delete the local file after a successful upload |

### Checklist — run each of these (dry-run first, then `--force`)

| # | Model | Column | Command flags |
|---|---|---|---|
| 1 | Brand | `logo` | `--model="App\Models\Brand" --column=logo --field=logo` |
| 2 | Brand | `banner` | `--model="App\Models\Brand" --column=banner --field=banner` |
| 3 | Category | `cover_photo` | `--model="App\Models\Category" --column=cover_photo --field=cover_photo` |
| 4 | Category | `banner_photo` | `--model="App\Models\Category" --column=banner_photo --field=banner_photo` |
| 5 | Category | `special_category_image` | `--model="App\Models\Category" --column=special_category_image --field=special_category_image` |
| 6 | ProductColor | `color_image` | `--model="App\Models\ProductColor" --column=color_image --field=color_image` |
| 7 | Slider | `photo` | `--model="App\Models\Slider" --column=photo --field=photo` |
| 8 | Blog | `image` | `--model="App\Models\Blog" --column=image --field=image` |
| 9 | Warehouse | `photo` | `--model="App\Models\Warehouse" --column=photo --field=photo` |
| 10 | SocialEvent | `image` | `--model="App\Models\SocialEvent" --column=image --field=image` |
| 11 | Page | `image` | `--model="App\Models\Page" --column=image --field=image` |
| 12 | SliderCategory | `image` | `--model="App\Models\SliderCategory" --column=image --field=image` |
| 13 | PromoCategory | `image` | `--model="App\Models\PromoCategory" --column=image --field=image` |
| 14 | Homeoffer | `banner_image` | `--model="App\Models\Homeoffer" --column=banner_image --field=image` ⚠️ field is `image`, not `banner_image` — the upload `<input>` is named `image` |
| 15 | PromoAd | `image` | `--model="App\Models\PromoAd" --column=image --field=image` |
| 16 | PromoAd | `title_image` | `--model="App\Models\PromoAd" --column=title_image --field=title_image` |
| 17 | SiteSettingDetails | `image` | `--model="App\Models\SiteSettingDetails" --column=image --field=image` |
| 18 | SiteSettingDetails | `icon` | `--model="App\Models\SiteSettingDetails" --column=icon --field=icon` |

Full sequence for one row (repeat per row above, swapping `--model`/`--column`/`--field`):

```bash
# 1. Dry run
docker exec eurasia_up-suadmin-1 php artisan files:migrate-column-to-s3 \
    --model="App\Models\Brand" --column=logo --field=logo --dry-run

# 2. Run for real
docker exec eurasia_up-suadmin-1 php artisan files:migrate-column-to-s3 \
    --model="App\Models\Brand" --column=logo --field=logo --force

# 3. Verify
docker exec eurasia_up-suadmin-1 php artisan tinker --execute="
echo App\Models\File::where('entity_type','App\Models\Brand')->where('entity_field','logo')->count().' Brand logos migrated';
"
```

### Image Variants (resize) per field

Some fields generate multiple sizes (matching the exact legacy resize dimensions), tagged via `file_format`. The default accessor (e.g. `$brand->logo`) always returns the size in **bold**.

| Model.Column | Sizes (width×height) |
|---|---|
| Brand.logo | **200×95** |
| Brand.banner | **1550×400** |
| Category.cover_photo | **360×400** |
| Category.banner_photo | **1550×400** |
| Category.special_category_image | **banner** 1550×400, tile 152×150 (both kept — no live consumer to break, see note below) |
| ProductColor.color_image | **40×40** |
| Slider.photo | unresized (original) |
| Blog.image | **380×214** |
| Warehouse.photo | **200×95** |
| SocialEvent.image | **290×290** |
| Page.image | **380×214** |
| SliderCategory.image | **1960×800** (store() and update() historically disagreed — 1960×800 vs 960×400 — kept the larger) |
| PromoCategory.image | **960×400** |
| Homeoffer.image (column `banner_image`) | **500×400** |
| PromoAd.image | **760×400** for record IDs 1–2, **500×300** for every other ID (per-instance override, matches legacy behavior exactly) |
| PromoAd.title_image | **200×200** |
| SiteSettingDetails.image / .icon | unresized (original) |

---

## Deliberately NOT migrated (no active upload code — nothing to migrate)

These DB columns exist but have zero admin UI writing to them today. Migrating them would have nothing to read from a real upload flow, so they're left alone:

- `categories.special_category_image_2`, `product_colors.color_image_2`, `sliders.photo_mobile`, `slider_categories.app_image`, `homeoffers.banner_thumb` — column exists, never populated
- `campaign_offers`, `campaign_offer_banners`, `campaign_promos` — no admin UI anywhere
- `pop_ups`, `frontend_why_choose_us`, `special_offers` — no controller at all
- `resellers.avatar`/`.logo`, `reseller_stores.logo`, `reseller_store_images`, `reseller_landing_settings.site_logo` — no upload path found
- `system_settings.logo`/`.logo2` — `SystemSettingController::update()` never touches them

If any of these get an admin UI in the future, add `HasS3Upload` + `uploadFields` to the model the same way as the models above, then add a row to the checklist and run the same 3-step sequence.

---

## Troubleshooting

### All images show as MISSING
The backup was not copied correctly. Re-check the copy step and verify the file count on disk matches expectations.

### S3 upload fails (credentials / bucket error)
```bash
docker exec eurasia_up-suadmin-1 php artisan tinker --execute="
echo Storage::disk('s3')->exists('staging/') ? 'S3 OK' : 'S3 FAIL';
"
```

Check `.env` has correct values:
```
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_BUCKET=azan-assets-173744235638-ap-southeast-1-an
AWS_DEFAULT_REGION=ap-southeast-1
FILE_MANAGER_DISK=s3
FILE_MANAGER_BASE_PATH=staging/
FILE_MANAGER_VISIBILITY=private
```

After editing `.env` inside the container, clear config cache:
```bash
docker exec eurasia_up-suadmin-1 php artisan config:clear
```

If `saversapi` (or any other read-only app) needs to generate signed URLs too, it needs the **same** `AWS_*` values in its own `.env` plus the `league/flysystem-aws-s3-v3` composer package — it doesn't inherit either from `suadmin`.

### 502 Bad Gateway after container restart
```bash
docker restart eurasia_up-nginx-1
```

### A migrated field shows `null` instead of a URL
Almost always one of: the legacy column was already empty before migration, the local file wasn't found (check the `MISSING` lines), or the field's variant format tag doesn't match what `getFileUrl()` defaults to — check the model's `uploadFields['variants']` keys against `FileManagerService::defaultFormat()`.

---

## Quick Reference — Run Everything

```bash
# Products (see Part 1 for backup copy step first)
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 --source=images --dry-run
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 --source=images --force
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 --dry-run
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 --force

# Everything else (repeat per row in the Part 2 checklist table)
docker exec eurasia_up-suadmin-1 php artisan files:migrate-column-to-s3 --model="App\Models\Brand" --column=logo --field=logo --dry-run
docker exec eurasia_up-suadmin-1 php artisan files:migrate-column-to-s3 --model="App\Models\Brand" --column=logo --field=logo --force
# ...repeat for all 18 rows in the checklist
```
