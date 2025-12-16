<?php

namespace App\Http\Controllers\FrontEnd;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Cart;
use App\CartDetail;
use App\Products;
use App\Order;
use App\OrderDetail;
use App\UsersAddress;
use App\City;
use App\District;
use App\Coupon;

class CheckoutController extends Controller
{
    /* =========================
     | CHECKOUT PAGE
     ========================= */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route(USER_LOGIN)->with('success', 'Bạn cần đăng nhập trước khi thanh toán.');; 
        }
        $cart = Cart::where('cus_id', auth()->id())
                    ->where('status', 1)
                    ->first();

        if (!$cart) {
            return redirect()->route(CART_INDEX);
        }
        $total = 0;
        $items = CartDetail::where('cart_id', $cart->id)
                            ->where('status', 1)
                            ->get();
        foreach ($items as $item) {
            $total += $item->price * $item->qty;
        }

        $subtotal = $items->sum(fn ($i) => $i->price * $i->qty);

        $addresses = UsersAddress::where('user_id', auth()->id())->orderBy('is_default', 'desc')->get();

        $hasSavedAddress = $addresses->isNotEmpty();
        $cities = City::all();
        $districts = District::all();

        return view('FrontEnd.checkout', compact(
            'items',
            'subtotal',
            'addresses',
            'cities',
            'total',
            'districts',
            'hasSavedAddress'
        ));
    }

    /* =========================
     | APPLY COUPON
     ========================= */
    public function applyCoupon(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)
                        ->where('status', 1)
                        ->first();

        if (!$coupon) {
            return response()->json([
                'status' => 'error',
                'message' => 'Coupon không hợp lệ'
            ]);
        }

        $cart = Cart::where('cus_id', auth()->id())->first();
        $items = CartDetail::where('cart_id', $cart->id)->get();
        $subtotal = $items->sum(fn ($i) => $i->price * $i->qty);

        $discount = min($coupon->discount, $subtotal);

        Session::put('coupon', [
            'code' => $coupon->code,
            'discount' => $discount
        ]);

        return response()->json([
            'status' => 'success',
            'discount' => $discount,
            'discount_format' => number_format($discount) . ' đ',
            'total' => $subtotal - $discount,
            'total_format' => number_format($subtotal - $discount) . ' đ'
        ]);
    }

    /* =========================
     | LOAD DISTRICT BY CITY
     ========================= */
    public function getDistrict(Request $request)
    {
        return District::where('matp', $request->matp)->get();
    }

    /* =========================
     | PLACE ORDER (COD / QR)
     ========================= */
    public function placeOrder(Request $request)
    {
        DB::beginTransaction();

        try {
            $cart = Cart::where('cus_id', auth()->id())
                        ->where('status', 1)
                        ->first();

            $items = CartDetail::where('cart_id', $cart->id)
                                ->where('status', 1)
                                ->get();

            if ($items->isEmpty()) {
                return response()->json(['error' => 'Giỏ hàng trống']);
            }

            /* ===== ADDRESS ===== */
            if ($request->address_type === 'old') {
                $address = UsersAddress::findOrFail($request->address_id);
            } else {
                $address = UsersAddress::create([
                    'user_id' => auth()->id(),
                    'receiver_name' => $request->receiver_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'district' => $request->district,
                    'city' => $request->city,
                    'is_default' => $request->save_address ? 1 : 0
                ]);
            }

            /* ===== TOTAL ===== */
            $subtotal = $items->sum(fn ($i) => $i->price * $i->qty);
            $discount = Session::get('coupon.discount', 0);
            $total = max(0, $subtotal - $discount);

            /* ===== CREATE ORDER ===== */
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_code' => time(),
                'address' => $address->address,
                'phone' => $address->phone,
                'email' => auth()->user()->email,
                'discount' => $discount,
                'total_price' => $total,
                'order_status' => 1,
                'order_review' => 0,
                'payment_method' => $request->payment_method,
                'payment_status' => 0
            ]);

            /* ===== ORDER DETAIL ===== */
            foreach ($items as $item) {

                $product = Products::find($item->product_id);
                if (!$product) continue;

                OrderDetail::create([
                    'order_code' => $order->order_code,
                    'pro_id' => $product->product_id,
                    'order_de_price' => $item->price,
                    'order_de_qty' => $item->qty,
                    'order_de_coupon' => Session::get('coupon.code', ''),
                    'order_review' => 0
                ]);

                $product->decrement('product_quantity', $item->qty);
                $product->increment('product_sold', $item->qty);
            }

            /* ===== CLEAR CART ===== */
            CartDetail::where('cart_id', $cart->id)->delete();
            Cart::where('id', $cart->id)->update(['status' => 0]);
            Session::forget('coupon');

            DB::commit();

            /* ===== RESPONSE ===== */
            if ($request->payment_method === 'qr') {
                return response()->json([
                    'qr_url' => route(CHECKOUT_QR, $order->order_code)
                ]);
            }

            return response()->json([
                'success_url' => route(CHECKOUT_SUCCESS, $order->order_code)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    /* =========================
     | QR PAYMENT PAGE
     ========================= */
    public function qr($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        return view('FrontEnd.qr', compact('order'));
    }

    /* =========================
     | CONFIRM QR PAYMENT
     ========================= */
    public function confirmQr($orderCode)
    {
        Order::where('order_code', $orderCode)
            ->update([
                'payment_status' => 1,
                'order_status' => 1
            ]);

        return redirect()->route(CHECKOUT_SUCCESS, $orderCode);
    }

    /* =========================
     | SUCCESS PAGE
     ========================= */
    public function success($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        return view('FrontEnd.checkout_success', compact('order'));
    }
}
