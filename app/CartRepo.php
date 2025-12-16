<?php

namespace App;

use App\CartDetail;
use App\Cart;
use App\Products;

class CartRepo
{
    protected function recollectCart(int $cartId): array
    {
        $details = CartDetail::where('cart_id', $cartId)->get();

        $subTotal = 0;

        foreach ($details as $item) {

            $product = Products::where('product_id', $item->product_id)->first();

            if (!$product) {
                $item->delete();
                continue;
            }

            // Giá nguồn
            $price = $product->product_price;

            // Update lại price trong cart_detail
            if ($item->price != $price) {
                $item->price = $price;
                $item->save();
            }

            $subTotal += $item->qty * $price;
        }

        Cart::where('id', $cartId)->update([
            'price_total' => $subTotal,
            'discount_amount' => 0
        ]);

        return [
            'total' => $subTotal
        ];
    }
}
