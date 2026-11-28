<?php

namespace App\Models;

use App\Traits\HasS3Upload;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class Product extends Model
{
  use HasFactory, SoftDeletes, HasS3Upload;

  protected $guarded = [];

  /**
   * Legacy 4-size set (normal/large/thumb/thumb2) that product image uploads
   * generated before the S3 file manager. Each variant becomes its own
   * `files` row, tagged via `file_format`.
   */
  private const IMAGE_VARIANTS = [
    'image' => ['width' => 470, 'height' => 470],
    'large_image' => ['width' => null, 'height' => null],
    'image_thumb' => ['width' => 150, 'height' => 150],
    'image_thumb2' => ['width' => 78, 'height' => 78],
  ];

  protected array $uploadFields = [
    'manual' => [
      'multiple' => false,
      'folder' => 'public/products/{id}/manuals',
      'allowed' => ['pdf', 'doc', 'docx'],
      'max_size_kb' => 10240,
      'column' => 'manual',
    ],
    'documents' => [
      'multiple' => true,
      'folder' => 'public/products/{id}/documents',
      'allowed' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
      'max_size_kb' => 20480,
    ],
    'thumbnail' => [
      'multiple' => false,
      'folder' => 'public/products/{id}/thumbnails',
      'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
      'max_size_kb' => 5120,
    ],
    'feature_image' => [
      'multiple' => false,
      'folder' => 'public/products/{id}/thumbnails',
      'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
      'max_size_kb' => 5120,
      'variants' => self::IMAGE_VARIANTS,
      // Whatever is uploaded here is the product's default photo, so its rows
      // carry is_default = 1 and every other file on the product is cleared.
      // Covers all four product types — medicine, combo and group all persist
      // through this same model.
      'is_default' => true,
    ],
    'image' => [
      'multiple' => true,
      'folder' => 'public/products/{id}/gallery',
      'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
      'max_size_kb' => 5120,
      'variants' => self::IMAGE_VARIANTS,
    ],
    'gallery' => [
      'multiple' => true,
      'folder' => 'public/products/{id}/gallery',
      'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'],
      'max_size_kb' => 5120,
    ],
    'video' => [
      'multiple' => false,
      'folder' => 'private/products/{id}/videos',
      'allowed' => ['mp4', 'mov'],
      'max_size_kb' => 51200,
    ],
  ];

  protected $casts = [
    'hide_shop' => 'boolean',
    'hide_pos' => 'boolean',
    'cold_chain' => 'boolean',
    'preorder_enabled' => 'boolean',
    'age_restriction_enabled' => 'boolean',
  ];

  protected static function boot()
  {
    parent::boot();

    // Legacy ProductImage cleanup is disabled for the S3 file manager rollout.
    // HasS3Upload deletes related S3 objects and files table records automatically.
    // static::deleted(function ($product) {
    //   $product->productImages()->where('web_id', 1)->delete();
    // });

    static::deleted(function ($product) {
      $product->productPrices()->delete();
    });
    static::deleted(function ($product) {
      $product->wishlistProduct()->delete();
    });
  }


  public function categories(): BelongsToMany
  {
    return $this->belongsToMany(Category::class);
  }

  public function productCodes(): HasMany
  {
    return $this->hasMany(ProductCode::class);
  }

  public function productImages(): HasMany
  {
    // Legacy relation kept temporarily for existing controllers/views during S3 migration.
    // New uploads should use HasS3Upload methods: attachFiles(), getFiles(), getFileUrl().
    return $this->hasMany(ProductImage::class)->where('web_id', 1);
  }
  public function productImage(): HasOne
  {
    // Legacy relation kept temporarily for existing controllers/views during S3 migration.
    // New uploads should use getFile('thumbnail') or getFiles('image').
    return $this->hasOne(ProductImage::class)->where('web_id', 1);
  }

  /** @var array<int, array{id: int, url: string|null, name: string, legacy: bool}>|null */
  private ?array $resolvedGalleryImages = null;

  /**
   * View-ready gallery images for the admin product forms: the S3 file
   * manager when the product has been migrated, otherwise the legacy
   * `product_images` rows. Without this fallback every product still on the
   * legacy pipeline renders an empty gallery in the edit form, because
   * getFiles('image') only ever reads the `files` table.
   *
   * `legacy` tells the blade which id to post to remove_product_image():
   * `file_id` for an S3 file, plain `id` for a product_images row.
   *
   * @return array<int, array{id: int, url: string|null, name: string, legacy: bool}>
   */
  public function resolveGalleryImages(): array
  {
    // The edit form renders the feature preview and the gallery from the same
    // set, so resolve once per instance instead of re-querying for each block.
    if ($this->resolvedGalleryImages !== null) {
      return $this->resolvedGalleryImages;
    }

    $s3Images = $this->getFiles('image');

    if ($s3Images->isNotEmpty()) {
      return $this->resolvedGalleryImages = $s3Images
        ->map(fn (array $file): array => [
          'id' => (int) $file['id'],
          'url' => $file['url'],
          'name' => (string) $file['name'],
          'legacy' => false,
        ])
        ->values()
        ->all();
    }

    return $this->resolvedGalleryImages = $this->legacyGalleryImages()
      ->map(fn (ProductImage $image): array => [
        'id' => (int) $image->id,
        'url' => self::legacyImageUrl($image->image),
        'name' => basename((string) $image->image),
        'legacy' => true,
      ])
      ->values()
      ->all();
  }

  /**
   * Best-available feature image for the admin preview: the S3 `feature_image`
   * field, then the S3 gallery's default photo, then the legacy default (or
   * first) `product_images` row.
   *
   * @return array{url: string|null, legacy: bool}|null
   */
  public function resolveFeatureImage(): ?array
  {
    if ($feature = $this->getFile('feature_image')) {
      return ['url' => $feature['url'], 'legacy' => false];
    }

    $gallery = $this->resolveGalleryImages();

    return $gallery === [] ? null : ['url' => $gallery[0]['url'], 'legacy' => $gallery[0]['legacy']];
  }

  /**
   * Legacy rows ordered the way the storefront reads them: the default photo
   * first, then by the admin-set priority. Sorts the already-loaded relation
   * in memory when the caller eager loaded it, so list pages that render one
   * thumbnail per row don't turn into an N+1.
   */
  private function legacyGalleryImages()
  {
    if ($this->relationLoaded('productImages')) {
      return $this->productImages
        ->sortBy([
          ['is_default', 'desc'],
          ['priority', 'asc'],
          ['id', 'asc'],
        ])
        ->values();
    }

    return $this->productImages()
      ->orderByRaw('is_default DESC, priority ASC, id ASC')
      ->get();
  }

  /**
   * `product_images` columns hold either an absolute URL or a site-relative
   * path, so only the latter gets the app origin prefixed.
   *
   * The stored paths are inconsistent — some carry a leading slash, some
   * contain doubled slashes ("storage/images//product/x.jpg"), some use
   * backslashes — so normalise the same way MigrateProductDocumentsToS3
   * does before building the URL.
   */
  private static function legacyImageUrl(?string $path): ?string
  {
    $path = trim((string) $path);

    if ($path === '') {
      return null;
    }

    if (filter_var($path, FILTER_VALIDATE_URL) !== false) {
      return $path;
    }

    $path = ltrim((string) preg_replace('#/+#', '/', str_replace('\\', '/', $path)), '/');

    return $path === '' ? null : url($path);
  }

  public function brand(): BelongsTo
  {
    return $this->belongsTo(Brand::class, 'brand_id');
  }

  public function generic(): BelongsTo
  {
    return $this->belongsTo(Generic::class, 'generic_id');
  }

  public function productForm(): BelongsTo
  {
    return $this->belongsTo(ProductForm::class, 'product_form_id');
  }

  public function productPrices(): HasMany
  {
    return $this->hasMany(ProductPrice::class);
  }

  public function productPrice(): HasOne
  {
      return $this->hasOne(ProductPrice::class);
  }

  public function onlineProductPrice(): HasOne
  {
      return $this->hasOne(ProductPrice::class)
          ->where('warehouse_id', 1);
  }

  public function price()
  {
    return $this->hasOne(ProductPrice::class, 'product_id')
      ->whereColumn('product_prices.warehouse_id', 'product_orders.warehouse_id');
  }

  public function productColor(): BelongsTo
  {
    return $this->belongsTo(ProductColor::class, 'product_color_id');
  }

  public function productSize(): BelongsTo
  {
    return $this->belongsTo(ProductSize::class, 'product_size_id');
  }

  public function productRelateds(): HasMany
  {
    return $this->hasMany(RelatedProduct::class, 'product_id');
  }

  public function groupProducts(): HasMany
  {
    return $this->hasMany(GroupProduct::class, 'group_product_id');
  }

  public function comboProducts(): HasMany
  {
    return $this->hasMany(ComboProduct::class, 'combo_product_id');
  }

  public function wishlistProduct(): HasMany
  {
    return $this->hasMany(ProductWishlist::class);
  }

  public function manufactureCountry(): BelongsTo
  {
    return $this->belongsTo(ManufactureCountry::class, 'manufacture_country_id');
  }

  public function productAvailability(): BelongsTo
  {
    return $this->belongsTo(ProductAvailability::class, 'product_availability_id');
  }

  public function productReceiveds(): HasMany
  {
    return $this->hasMany(ProductReceived::class);
  }

  public function product_order_details(): HasMany
  {
    return $this->hasMany(ProductOrderDetails::class);
  }

  public function purchase_item(): HasMany
  {
    return $this->hasMany(PurchaseItem::class);
  }
  public function order_item(): HasMany
  {
    return $this->hasMany(ProductOrderItem::class);
  }
  // For Product Report
  public function prs_item(): HasOne
  {
    return $this->hasOne(PurchaseItem::class);
  }
  public function ord_item(): HasOne
  {
    return $this->hasOne(ProductOrderItem::class);
  }
  public function combo_ord_item(): \Illuminate\Database\Eloquent\Relations\HasOneThrough
  {
      return $this->hasOneThrough(
          ProductOrderItem::class,
          ComboProduct::class,
          'product_id',       // Foreign key on combo_products table
          'product_id',       // Foreign key on product_order_items table
          'id',               // Local key on products table
          'combo_product_id'  // Local key on combo_products table
      );
  }

  public function return_items(): HasMany
  {
    return $this->hasMany(ProductReturnItem::class);
  }

  public function unit(): BelongsTo
  {
    return $this->belongsTo(ProductUnit::class, 'product_unit_id');
  }

  public function scopeWithFilters($query, $keyword)
  {
    return $query->when($keyword, function ($query) use ($keyword) {
      $query->where(function ($q) use ($keyword) {
        $q->where('sku', 'LIKE', "%$keyword%")
          ->orWhere('name', 'LIKE', "%$keyword%");
      });
    });
  }

  public function scopeWithProductFilters($query, $product_id, $brand_id)
  {
    // \Log::info($price);

    return $query->when($product_id, function ($query) use ($product_id) {

      $query->where('id', $product_id);
    })
      ->when($brand_id, function ($query) use ($brand_id) {
        if (is_array($brand_id)) {
          $query->whereIn('brand_id', $brand_id);
        } else {
          $query->where('brand_id', $brand_id);
        }
      });
  }

  public function reviews(): HasMany
  {
    return $this->hasMany(Review::class);
  }

  public function scopeCombo($query)
  {
    return $query->where('product_type', 3);
  }

  public function comboItems()
  {
    return $this->belongsToMany(
      Product::class,
      'combo_products',
      'combo_product_id', // parent combo
      'product_id'        // child product
    )
      ->whereNull('combo_products.deleted_at')
      ->withPivot(['status', 'created_at', 'updated_at']);
  }

  public function prices()
  {
    return $this->hasMany(ProductPrice::class)
      ->where('warehouse_id', 1)
      ->whereNull('deleted_at');
  }

  public function isCombo(): bool
  {
    return $this->product_type === 3;
  }

  public function scopeMedicine($query)
  {
    return $query->where('product_type', 4);
  }

  public function getEditRouteAttribute(): string
  {
    $routeName = match ((int) $this->product_type) {
      2 => 'admin.group-products.edit',
      3 => 'admin.combo-products.edit',
      4 => 'admin.medicine-products.edit',
      default => 'admin.products.edit',
    };

    return route($routeName, $this->id);
  }

  public function getPackLabelAttribute(): ?string
  {
    // An editor-entered label wins. When it is empty, keep generating the label
    // from unit, pack size and form exactly as before.
    $stored = $this->attributes['pack_label'] ?? null;
    if (is_string($stored) && trim($stored) !== '') {
      return trim($stored);
    }

    if (! $this->pack_size) {
      return null;
    }

    $container = $this->unit?->name;
    $form = $this->productForm?->name;

    if (! $container || ! $form) {
      return null;
    }

    return "{$container} of {$this->pack_size} {$form}";
  }

  public function toSearchableArray(): array
  {
    $priceRecord = ProductPrice::where('product_id', $this->id)
      ->where('warehouse_id', 1)
      ->first();

    $warehouseQuantity = ProductPrice::where('product_id', $this->id)
      ->where('warehouse_id', 1)
      ->sum('quantity');

    $today = Carbon::today()->toDateString();
    $price = $priceRecord?->price ?? 0;
    $offerPrice = 0;

    if (
      $priceRecord
      && $priceRecord->offer_price > 0
      && $priceRecord->offer_start_date <= $today
      && $priceRecord->offer_end_date >= $today
    ) {
      $offerPrice = $priceRecord->offer_price;
    }

    $brand = $this->brand;

    return [
      'id' => $this->id,
      'name' => $this->name,
      'slug' => $this->slug,
      'sku' => $this->sku ?? '',
      'brand_id' => $this->brand_id,
      'brand_name' => $brand?->brand_name ?? '',
      'product_type' => $this->product_type,
      'group_display_type' => $this->group_display_type ?? 0,
      'status' => $this->status,
      'status_2' => $this->status_2 ?? 0,
      'short_description' => $this->short_description ?? '',
      'meta_title' => $this->meta_title ?? '',
      'meta_keyword' => $this->meta_keyword ?? '',
      'meta_description' => $this->meta_description ?? '',
      'in_stock' => $warehouseQuantity > 0,
      'warehouse_quantity' => (int) $warehouseQuantity,
      'price' => (float) $price,
      'offer_price' => (float) $offerPrice,
    ];
  }
}
