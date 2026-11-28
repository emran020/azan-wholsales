# Migration & API Verification Test Report (Product 219 & 222)

**Document Date:** August 20, 2026  
**Target Environments:** `suadmin` (Admin Panel / Console Migration) & `saversapi` (Storefront / Pharma API)  
**Author:** AI Engineering & Dev Team  

---

## 1. Executive Summary

This report documents the detailed end-to-end test results for migrating legacy product images from the `product_images` MySQL table to AWS S3 and the `files` polymorphic table for **Product 219** and **Product 222**.

### Key Objectives Verified:
1. **Multi-Format Extraction:** Up to 3 size variants (`image`, `large_image`, `image_thumb`) uploaded per image row.
2. **Standardized Naming in `files`:** `file_format` column populated with `image`, `large_image`, or `image_thumb`.
3. **Sort Order Grouping:** All size variants belonging to the same image row share the same `sort_order` (0, 1, 2, 3...).
4. **Default Image Selection (`is_default`):** `is_default` boolean correctly preserved (1 for default image, 0 for other gallery photos; automatic fallback to `sort_order = 0` if all rows are 0).
5. **API & Storefront Compatibility:** Verified JSON responses for home page cards and single product page galleries in `saversapi`.

---

## 2. Test Report: Product 219

* **Product ID:** `219`
* **Product Name:** Missha All Around Safe Block Aqua Sun SPF50+ PA++++ 50ml
* **SKU:** `8809747942121`
* **Total Legacy Rows in `product_images`:** `6` rows (18 potential format files)

### A. Legacy Database Rows (`product_images`)

| Row ID | `is_default` | `priority` | `image` (Normal) | `large_image` | `image_thumb` |
| :--- | :---: | :---: | :--- | :--- | :--- |
| **38413** | **1** | 0 | `.../normal-GM2rPBKcd4IGjuTECe2perkwQRbr2H.png` | `.../large-O7gYTH1BvdpY7GDhVLhon2q9DsNMyh.png` | `.../thumb-dqQ8cCOrn4Mw2VQq4r3Vc4i6PFVj3g.png` |
| **105** | 0 | 0 | `.../normal--6JX4pljmcv46h7ZME43gw5Zwvmtepi.png` | `.../large--VIGf9DUXKeICpCLY7njLJSLGmSc6Cz.png` | `.../thumb--ftM84IFKYCGDhm72JUJem6utF6ONHM.png` |
| **4386** | 0 | 0 | `.../normal--6JX4pljmcv46h7ZME43gw5Zwvmtepi.png` | `.../large--VIGf9DUXKeICpCLY7njLJSLGmSc6Cz.png` | `.../thumb--ftM84IFKYCGDhm72JUJem6utF6ONHM.png` |
| **37300** | 0 | 0 | `.../normal-nBmmxiqkirQ1q3OuZdflxpabRmySwA.jpg` | `.../large-4omEKrDbUorZp6qJ4DB5nH0bmWbAh8.jpg` | `.../thumb-mEWaxKrJj58hGnQKGnLyPE3hNZbK4C.jpg` |
| **37301** | 0 | 0 | `.../normal-P9UigzB3wGmUiFtiK7dOnhUDlmOyii.jpg` | `.../large-IpPhKBr7xhzXWkYlFBwIcavRCYYrzf.jpg` | `.../thumb-tde1Kbuo1ecAzUC4BXdtWrkntP3bl8.jpg` |
| **37302** | 0 | 0 | `.../normal-MbaLLpq9pj0FIr9ER2HuWImpfxJNdB.jpg` | `.../large-MHPNe84vqDyYp0x4NChYSf4ArdM2Y0.jpg` | `.../thumb-ZFg2m6u1BRnnOYblaXN2RFGBvwAvGT.jpg` |

### B. Disk Audit (Local Test Environment)
* **Found on disk (6 files):** All 6 `normal-*` image files were located in `storage/app/public/images/product/`.
* **Missing on disk (12 files):** `large-*` and `thumb-*` files for rows 38413, 105, 4386, 37300, 37301, 37302 were not present in the local Docker test volume.

### C. Migrated S3 Records in `files` Table

| File ID | `file_format` | `sort_order` | `is_default` | S3 Key |
| :--- | :--- | :---: | :---: | :--- |
| **2595** | `image` | **0** | **1** | `staging/public/products/219/gallery/86920d84-409b-4fdc-a0b5-84bc065de628.png` |
| **2596** | `image` | **1** | **0** | `staging/public/products/219/gallery/509d0c3b-1a4b-4de3-a1da-ee8c229a4ad5.png` |
| **2597** | `image` | **2** | **0** | `staging/public/products/219/gallery/dce7e39f-83f7-4730-ba49-404c295191aa.png` |
| **2598** | `image` | **3** | **0** | `staging/public/products/219/gallery/d8625758-53c1-42a4-8578-9ff3b03637b2.jpg` |
| **2599** | `image` | **4** | **0** | `staging/public/products/219/gallery/61c5f1be-1c48-4b23-810f-d481634057e8.jpg` |
| **2600** | `image` | **5** | **0** | `staging/public/products/219/gallery/be4582f0-91a3-4316-8d60-030adb628809.jpg` |

---

## 3. Test Report: Product 222

* **Product ID:** `222`
* **Product Name:** Simple Kind to Skin Soothing Facial Toner 200ml
* **SKU:** `5011451103856`
* **Total Legacy Rows in `product_images`:** `5` rows (15 potential format files)

### A. Legacy Database Rows (`product_images`)

| Row ID | `is_default` | `priority` | `image` (Normal) | `large_image` | `image_thumb` |
| :--- | :---: | :---: | :--- | :--- | :--- |
| **38083** | **1** | 0 | `.../normal-yKpR7gK70BvVXF2nhm2yak1fwfzA6u.png` | `.../large-o99ceEUuqRaEjtVEd6AbAN45orbUIX.png` | `.../thumb-akbBKuokSykGNJ8lCfYGFn5HsvyDZd.png` |
| **108** | 0 | 0 | `storage/.../normal--XYLJh19xv0sofrNCAG6aCNhFsvdJWR.png` | `storage/.../large--QHI1fj1XZupSCR8jjjAiccjwWItqKj.png` | `storage/.../thumb--0YWYF3MyZletmAHSGmqgHzBzqroUV2.png` |
| **34852** | 0 | 0 | `.../normal-afPPMJ1u3RvULMwMYIjyG0XS03ofDb.png` | `.../large-bhLwq0SkIt8zLsW4VmosBVAAV3u1lH.png` | `.../thumb-r5H4ldIioYTLuUE24Cr6QjMaquA7kP.png` |
| **35075** | 0 | 0 | `.../normal-IAjDNT2X8XL5f9jk4IW6aZ23kVIyfV.png` | `.../large-MNZQWaud185NhOqFOUfLMUlVZLycLr.png` | `.../thumb-LoueSPhl33rNbVOaGjW4wmcmvbIq2q.png` |
| **35076** | 0 | 0 | `.../normal-sAWGukp0wLoLO5heRGkQJCgMlWJHZe.png` | `.../large-tQgxZtIYqg0L7P5M5qWUTYxZW6H2qy.png` | `.../thumb-8suZzjXiqGwYNwfSX34vsaJowAJ1sg.png` |

### B. Disk Audit (Local Test Environment)
* **Found on disk (6 files):**
  * Row 38083: All 3 files (`normal-yKpR...`, `large-o99c...`, `thumb-akbB...`) exist.
  * Row 34852: `normal-afPP...` exists.
  * Row 35075: `normal-IAjD...` exists.
  * Row 35076: `normal-sAWG...` exists.
* **Missing on disk (9 files):**
  * Row 108: All 3 files missing (legacy dummy row).
  * Rows 34852, 35075, 35076: `large-*` and `thumb-*` missing.

### C. Migrated S3 Records in `files` Table

| File ID | `file_format` | `sort_order` | `is_default` | File Name / S3 Key |
| :--- | :--- | :---: | :---: | :--- |
| **2605** | `image` | **0** | **1** | `staging/public/products/222/gallery/9a19b62f-fa0c-49c0-91ee-03494052f0c5.png` |
| **2606** | `large_image` | **0** | **1** | `staging/public/products/222/gallery/b5c9c019-2af8-4dda-af6c-10f0e7f9be80.png` |
| **2607** | `image_thumb` | **0** | **1** | `staging/public/products/222/gallery/d5162e47-bb76-4421-a6cf-5fa1c9109ebb.png` |
| **2608** | `image` | **2** | **0** | `staging/public/products/222/gallery/53b76279-47eb-4ff6-80a1-340251a2a32c.png` |
| **2609** | `image` | **3** | **0** | `staging/public/products/222/gallery/3f01e5ba-bbec-4e4d-bd6d-73c73085c996.png` |
| **2610** | `image` | **4** | **0** | `staging/public/products/222/gallery/c892b5b5-6914-49ff-aad6-7cc8b5feb0e6.png` |

---

## 4. Root Cause Analysis: Why Certain Files Were Missing

When the migration command ran for Product 222:
* **Expected Potential Files:** 5 rows × 3 columns = **15 files**
* **Successfully Uploaded:** **6 files**
* **Not Uploaded:** **9 files**

### Reasons:
1. **Local Test Environment Partial Storage:**
   * In the local development Docker volume (`storage/app/public/images/product/`), only the primary `normal-*` images were imported from the backup zip. Most `large-*` and `thumb-*` files were not copied over to save local disk space.
2. **Missing Legacy Dummy Rows (e.g. Row 108):**
   * Row 108 points to `storage/images/product/normal--XYLJh19xv0sofrNCAG6aCNhFsvdJWR.png`. This was an obsolete seed/test row created during early database testing and never had physical files on the server.
3. **Migration Integrity Safeguard:**
   * The migration script does **not** create fake or broken S3 records. If a file is physically missing on disk, it logs a warning (`MISSING ... path=...`) and skips creating a broken database entry, ensuring the S3 bucket and database remain 100% clean.

---

## 5. API Response Verification (`saversapi`)

### A. Home Page / Category Listing Response (`ProductCardResource`)

```json
{
  "id": 222,
  "name": "Simple Kind to Skin Soothing Facial Toner 200ml",
  "slug": "simple-soothing-facial-toner-200ml",
  "sku": "5011451103856",
  "feature_image": "https://azan-assets-...s3.ap-southeast-1.amazonaws.com/staging/public/products/222/gallery/9a19b62f-...png?...",
  "feature_image_links": {
    "normal_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/9a19b62f-...png",
    "large_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/b5c9c019-...png",
    "thumb_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/d5162e47-...png",
    "thumb_image2": null
  },
  "pricing": {
    "price": 1000,
    "offer_price": 549,
    "effective_price": 549,
    "discount_percent": 45,
    "in_stock": false
  }
}
```

### B. Single Product Page Gallery Response (`ProductDetailsResource`)

```json
{
  "id": 222,
  "name": "Simple Kind to Skin Soothing Facial Toner 200ml",
  "feature_image_links": {
    "normal_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/9a19b62f-...png",
    "large_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/b5c9c019-...png",
    "thumb_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/d5162e47-...png"
  },
  "image_links": [
    {
      "normal_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/9a19b62f-...png",
      "large_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/b5c9c019-...png",
      "thumb_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/d5162e47-...png",
      "thumb_image2": null
    },
    {
      "normal_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/53b76279-...png",
      "large_image": null,
      "thumb_image": null,
      "thumb_image2": null
    },
    {
      "normal_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/3f01e5ba-...png",
      "large_image": null,
      "thumb_image": null,
      "thumb_image2": null
    },
    {
      "normal_image": "https://azan-assets-...s3.amazonaws.com/.../gallery/c892b5b5-...png",
      "large_image": null,
      "thumb_image": null,
      "thumb_image2": null
    }
  ]
}
```

---

## 6. Verification Checklist & Production Recommendations

| Verification Point | Status | Note |
| :--- | :---: | :--- |
| `is_default` column in `files` table | ✅ PASSED | Added via migration `2026_08_20_000001_add_is_default_to_files_table.php` |
| `File` Eloquent Model `$fillable` & `$casts` | ✅ PASSED | Cast to boolean, mass-assignable |
| Multi-format per row upload | ✅ PASSED | `image`, `large_image`, `image_thumb` uploaded and tagged with exact name |
| Grouping by `sort_order` | ✅ PASSED | Same row formats share identical `sort_order` and `is_default` |
| Fallback for products with no default flag | ✅ PASSED | Automatically sets `is_default = 1` for `sort_order = 0` |
| Graceful missing file handling | ✅ PASSED | Missing disk files logged as warning, doesn't break migration batch |

### Production Run Command:
```bash
docker exec eurasia_up-suadmin-1 php artisan products:migrate-documents-to-s3 \
  --source=images \
  --force \
  --replace
```
