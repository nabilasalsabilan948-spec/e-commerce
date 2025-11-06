<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cookie;

class CartManagement
{
    public static function getCartItemsFromCookie()
    {
        $cart = Cookie::get('cart_items');
        return $cart ? json_decode($cart, true) : [];
    }

    public static function storeCartItemsToCookie($cart_items)
    {
        Cookie::queue('cart_items', json_encode($cart_items), 60 * 24 * 7);
    }

    public static function clearCart()
    {
        Cookie::queue(Cookie::forget('cart_items'));
    }

    public static function calculateGrandTotal($cart_items)
    {
        $total = 0;

        foreach ($cart_items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    public static function removeCartItem($product_id)
    {
        $cart_items = self::getCartItemsFromCookie();

        $updated_cart = array_filter($cart_items, function ($item) use ($product_id) {
            return $item['id'] != $product_id;
        });

        self::storeCartItemsToCookie($updated_cart);

        return $updated_cart;
    }
}
