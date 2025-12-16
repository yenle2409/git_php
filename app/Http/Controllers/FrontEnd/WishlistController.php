<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /** Thêm sản phẩm vào wishlist */
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => 'login'
            ], 401);
        }

        $userId = Auth::id();
        $proId  = $request->pro_id;

        $exists = Wishlist::where('user_id', $userId)
            ->where('pro_id', $proId)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'exists'
            ]);
        }

        Wishlist::create([
            'user_id' => $userId,
            'pro_id'  => $proId
        ]);

        return response()->json([
            'status' => 'success',
            'count'  => Wishlist::where('user_id', $userId)->count()
        ]);
    }

    /** Lấy số lượng wishlist */
    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }
        $listWishlist = [];
        $wishlists = Wishlist::where('user_id', Auth::id())->get();
        foreach($wishlists as $wl){
            if(!in_array($wl->pro_id, $listWishlist)) $listWishlist[] = $wl->pro_id;
        }
        return response()->json([
            'count' => count($listWishlist)
        ]);
    }
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route(USER_LOGIN); 
        }

        $userId = Auth::id();

        // Lấy danh sách Wishlist và join với Product
        $wishlists = Wishlist::where('user_id', $userId)
            ->join('product', 'wishlist.pro_id', '=', 'product.product_id')
            ->select('wishlist.*', 'product.*', 'wishlist.wishlist_id') // Chọn wishlist_id để phân biệt
            ->get();

        return view('FrontEnd.wishlist', ['wishlists' => $wishlists]);
    }

    // Hàm Xóa sản phẩm khỏi Wishlist (AJAX POST)
    public function remove(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập'], 401);
        }

        $wishlistId = $request->input('wishlist_id');

        // Xóa mục Wishlist của user hiện tại
        $deleted = Wishlist::where('wishlist_id', $wishlistId)
                           ->where('user_id', Auth::id())
                           ->delete();

        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Đã xoá sản phẩm khỏi Wishlist']);
        }

        return response()->json(['success' => false, 'message' => 'Không tìm thấy mục Wishlist']);
    }
}
