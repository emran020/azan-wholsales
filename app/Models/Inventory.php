<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    
	public function inventory_list(){
		return DB::table('products')
		->select('products.*','product_prices.quantity','warehouses.name as warehouse_name'.'brands.brand_name as brand')
		->join('product_prices','product_prices.product_id','=','products.id')
		->join('warehouses','warehouses.id','=','product_prices.warehouse_id')
		->join('brands','brands.id','=','products.brand_id')
		->where(['something' => 'something', 'otherThing' => 'otherThing'])
		->get()->paginate(20);
	}
}
