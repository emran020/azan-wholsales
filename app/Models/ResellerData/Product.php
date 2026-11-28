<?php

namespace App\Models\ResellerData;

use Carbon\Carbon;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
  use HasFactory;
  use SoftDeletes;
  protected $guarded = [];
  protected $casts = [
    'hide_shop' => 'boolean',
    'hide_pos' => 'boolean',
  ];

  public function categories(): belongsToMany
  {
    return $this->belongsToMany(Category::class);
  }

  public function productImages(): HasMany
  {
    return $this->hasMany(ProductImage::class);
  }

  public function brand(): BelongsTo
  {
    return $this->belongsTo(Brand::class, 'brand_id');
  }

  public function productPrices(): HasMany
  {
    return $this->hasMany(ProductPrice::class);
  }

  public function productQuantity(): HasOne
  {
    return $this->hasOne(ProductQuantity::class);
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
    return $this->hasMany(RelatedProduct::class, 'related_product_id');
  }

  public function groupProducts(): HasMany
  {
    return $this->hasMany(GroupProduct::class, 'group_product_id');
  }
  public function groupProduct(): HasOne
  {
    return $this->hasOne(GroupProduct::class, 'product_id');
  }

  public function wishlistProducts(): HasMany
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

  // public function scopeWithFilters($query, $name, $brand_id, $category_id)
  // {
  //   // \Log::info($name);

  //   return $query->when($name, function ($query) use ($name) {
  //     $query->where('name', 'like', '%' . $name . '%');
  //   })
  //     ->when($brand_id, function ($query) use ($brand_id) {
  //       $query->where('brand_id', $brand_id);
  //     })
  //     ->when($category_id, function ($query) use ($category_id) {
  //       $query->with(array('categories' => function ($query) use ($category_id) {
  //         $query->where('category_id', $category_id);
  //       }))
  //         ->whereHas('categories', function ($query) use ($category_id) {
  //           $query->where('category_id', $category_id);
  //         });
  //     });
  //     // ->when($min_price, function ($query) use ($min_price) {
  //     //   $query->with(['productPrices' => function($query) use ($min_price){
  //     //     $query->where('warehouse_id', 1)->where('price', '>=', $min_price)->get();
  //     //   }]);
  //     // })
  //     // ->when($max_price, function ($query) use ($max_price) {
  //     //   $query->with(['productPrices' => function($query) use ($max_price){
  //     //     $query->where('warehouse_id', 1)->where('price', '<=', $max_price)->get();
  //     //   }]);
  //     // });
  // }

  public function scopeWithFilters($query, $keyword, $brand_id, $category_id, $min_price, $max_price)
  {
    return $query->when($keyword, function ($query) use ($keyword) {
      $query->where('sku', 'LIKE', "%$keyword%")
        ->orWhere('name', 'LIKE', "%$keyword%");
    })->when($min_price, function ($query) use ($min_price, $max_price) {
      $query->whereHas('productPrices', function ($query) use ($min_price, $max_price) {
        $query->where('offer_price_2', '>', 0)
          ->whereDate('offer_start_date_2', '<=', Carbon::today()->toDateString())
          ->whereDate('offer_end_date_2', '>=', Carbon::today()->toDateString())
          ->where('offer_price_2', '>=', $min_price)
          ->where('offer_price_2', '<=', $max_price);
      })->orWhereHas('productPrices', function ($query) use ($min_price,$max_price) {
        $query->where('price_2', '>=', $min_price)
                ->where('price_2', '<=', $max_price);
      });
    })->when($brand_id, function ($query) use ($brand_id) {
      $query->where('brand_id', $brand_id);
    })->when($category_id, function ($query) use ($category_id) {
      $query->whereHas('categoryProducts', function ($query) use ($category_id) {
        $query->where('categories.id', $category_id);
      });
    });
  }

  public function scopeWithPriceFilters($query, $min_price, $max_price)
  {
    // \Log::info($min_price);
    // return ($min_price);

    return $query->when($min_price, function ($query) use ($min_price) {
      $produc_ids = ProductPrice::where('warehouse_id', 1)->where('price_2', '>=', $min_price)->pluck('product_id')->toArray();
      $query->whereIn('id', $produc_ids);
    })
      ->when($max_price, function ($query) use ($max_price) {
        $produc_ids = ProductPrice::where('warehouse_id', 1)->where('price_2', '>=', $max_price)->pluck('product_id')->toArray();
        $query->whereIn('id', $produc_ids);
      });
  }
}
