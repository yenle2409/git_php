<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Wishlist;
use App\Products;
use App\Gallery;
use App\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Hiển thị trang chi tiết sản phẩm.
     * @param string $slug product_slug
     */
    public function show($slug)
    {
        $category = Category::where('category_slug', $slug)->firstOrFail();
        $products = Products::where('category_id', $category->category_id)
                          ->with(['reviews'])
                          ->paginate(20);
        $user = \Auth::user();
        $listWishlist  = [];
        if($user){
            $wishlists = Wishlist::where('user_id', $user->id)->get();
            foreach($wishlists as $wl){
                if(!in_array($wl->pro_id, $listWishlist))$listWishlist [] = $wl->pro_id;
            }
        }
        $allCategory = Category::where('category_status',1)->get();

        return view('FrontEnd.category_product', [
            'products' => $products,
            'listWishlist' => $listWishlist,
            'category' => $category,
            'allCategory' => $allCategory
        ]);
    }
}
