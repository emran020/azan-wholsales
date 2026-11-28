<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CartService
{
    protected $cartKey = 'cart_purchase_list';

    public function getCart()
    {
        return Session::get($this->cartKey, []);
    }

    public function add(array $product)
    {
        $cart = $this->getCart();
        $cart[$product['product_id']] = $product;
        Session::put($this->cartKey, $cart);
    }

    public function remove($productId)
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        Session::put($this->cartKey, $cart);
    }

    public function clear()
    {
        Session::forget($this->cartKey);
        Session::forget('purchase_warehouse_supplier');
    }

    public function total()
    {
        return collect($this->getCart())
            ->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });
    }
}

