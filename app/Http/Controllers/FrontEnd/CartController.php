<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Cart;
use App\CartDetail;
use App\Products;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cartId = Session::get('cart_id');
        $items = [];
        $total = 0;
        $cart = Cart::find($cartId);
    
        if ($cartId && $cart && $cart->status == 1) {
            $items = DB::table('cart_detail')
                ->join('product', 'cart_detail.product_id', '=', 'product.product_id')
                ->where('cart_detail.cart_id', $cartId)
                ->select(
                    'cart_detail.id',
                    'cart_detail.qty',
                    'cart_detail.price',
                    'product.product_name',
                    'product.product_image'
                )
                ->get();

            $total = $items->sum(fn($i) => $i->qty * $i->price);
        }

        return view('FrontEnd.cart', compact('items', 'total'));
    }

    public function updateQty(Request $request)
    {
        $detail = CartDetail::findOrFail($request->id);
        $detail->qty = max(1, (int)$request->qty);
        $detail->save();

        $this->recollectCart($detail->cart_id);

        return response()->json(['success' => "Cập nhật giỏ hàng thành công."]);
    }

    public function removeItem(Request $request)
    {
        $detail = CartDetail::findOrFail($request->id);
        $cartId = $detail->cart_id;
        $detail->delete();

        $this->recollectCart($cartId);

        return response()->json(['success' => "Xoá sản phẩm trong giỏ hàng thành công."]);
    }

    public function clear()
    {
        $cartId = Session::get('cart_id');

        CartDetail::where('cart_id', $cartId)->delete();
        Cart::where('id', $cartId)->update(['price_total' => 0]);

        return response()->json(['success' => 'Xoá cart thành công']);
    }

    public function add(Request $request)
    {
        $product = Products::where('product_id', $request->product_id)->firstOrFail();
        $qty = $request->qty ?? 1;
        // Lấy cart_id trong session
        $cartId = Session::get('cart_id');

        $cart = null;
        if($cartId){
            $cart = Cart::find($cartId);
        }
        if(!$cart || $cart->status !=1){
                $cart = Cart::create([
                'cus_id' => auth()->id(),
                'price_total' => 0,
                'discount_amount' => 0,
                'status' => 1
            ]);
            Session::put('cart_id', $cart->id);
        }

        // Check sản phẩm đã có trong cart chưa
        $detail = CartDetail::where('cart_id', $cart->id)
            ->where('product_id', $product->product_id)
            ->first();

        if ($detail) {
            $detail->qty += $qty;
            $detail->save();
        } else {
            CartDetail::create([
                'cart_id' => $cart->id,
                'product_id' => $product->product_id,
                'product_name' => $product->product_name,
                'qty' => 1,
                'price' => $product->product_price,
                'status' => 1
            ]);
        }

        $this->recollectCart($cart->id);

        return response()->json([
            'success' => true
        ]);
    }

    // Mini cart trên menu
   public function miniCart()
    {
        $cartId = Session::get('cart_id');
        $cart = Cart::find($cartId);
        if (!$cartId || !$cart || $cart->status != 1) {
            return response()->json([
                'items' => [],
                'total' => 0,
                'count' => 0
            ]);
        }

        $items = \DB::table('cart_detail')
            ->join('product', 'cart_detail.product_id', '=', 'product.product_id')
            ->where('cart_detail.cart_id', $cartId)
            ->select(
                'cart_detail.qty',
                'cart_detail.price',
                'product.product_name',
                'product.product_image'
            )
            ->get();

        return response()->json([
            'items' => $items,
            'count' => $items->sum('qty'),
            'total' => $items->sum(fn($i) => $i->qty * $i->price)
        ]);
    }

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
