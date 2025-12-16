<?php

namespace App\Http\Controllers\FrontEnd\Auth;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Cart;
use App\CartDetail;
use App\Products;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:user')->except('logout');
    }

    /**
     * Get login form
     */
    public function showFormAdminLogin()
    {
        return view('Frontend.login');
    }

    /**
     * Post login form
     * @param string $email
     * @param string $password
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'Email hoặc mật khẩu không đúng'
            ]);
        }

        $user = Auth::user();

        // CHƯA ACTIVE
        if ($user->status != STATUS_ACTIVE) {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Tài khoản chưa được kích hoạt. Vui lòng kiểm tra email.'
            ]);
        }
        $this->mergeCart($user->id);
        return redirect('/')->with('success', 'Đăng nhập thành công');
    }

    protected function mergeCart(int $cusId): void
    {
        $sessionCartId = Session::get('cart_id');
        
        $userCart = Cart::where('cus_id', $cusId)->where('status', 1)->first();

        $guestCart = null;
        if ($sessionCartId) {
            $guestCart = Cart::where('id', $sessionCartId)
                             ->whereNull('cus_id')
                             ->where('status', 1)
                             ->first();
        }

        if ($guestCart) {
            
            DB::beginTransaction();
            try {
                if ($userCart) {                    
                    $guestCartDetails = CartDetail::where('cart_id', $guestCart->id)->get();
                    foreach ($guestCartDetails as $guestItem) {
                        
                        $existingItem = CartDetail::where('cart_id', $userCart->id)
                                                  ->where('product_id', $guestItem->product_id)
                                                  ->first();

                        if ($existingItem) {
                            $existingItem->qty = $existingItem->qty + $guestItem->qty;
                            $existingItem->save();
                            $guestItem->delete(); 
                            
                        } else {
                            $guestItem->cart_id = $userCart->id;
                            $guestItem->save();
                        }
                    }

                    $this->recollectCart($userCart->id);
                    $guestCart->status = 0; 
                    $guestCart->save(); 
                    
                    Session::put('cart_id', $userCart->id);


                } else {                    
                    $guestCart->cus_id = $cusId;
                    $guestCart->save();
                    
                    $this->recollectCart($guestCart->id);
                    
                    Session::put('cart_id', $guestCart->id);
                }

                DB::commit();
                Session::forget('session_cart_id'); // Đảm bảo session cũ được dọn dẹp

            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error("Cart Merge Failed for customer $cusId: " . $e->getMessage());
            }

        } else {
            // KỊCH BẢN C: Không có Guest Cart (hoặc Guest Cart không hoạt động)

            if (!$userCart) {
                $newCart = Cart::create([
                    'cus_id' => $cusId,
                    'price_total' => 0,
                    'discount_amount' => 0,
                    'status' => 1,
                ]);
                Session::put('cart_id', $newCart->id);

            } else {
                $this->recollectCart($userCart->id); // Đảm bảo giỏ hàng User được cập nhật giá mới nhất
                Session::put('cart_id', $userCart->id);
            }
        }
    }
    
    /**
     * Kiểm tra và thu thập lại (recollect) giỏ hàng.
     * Cập nhật giá sản phẩm mới nhất, loại bỏ sản phẩm không tồn tại, tính lại tổng tiền.
     *
     * @param int $cartId ID của giỏ hàng cần thu thập lại.
     * @return array ['total' => tổng tiền]
     */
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

            $price = (int)$product->product_price;

            if ((int)$item->price != $price) {
                $item->price = $price;
                $item->save();
            }

            $subTotal += (int)$item->qty * $price;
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
