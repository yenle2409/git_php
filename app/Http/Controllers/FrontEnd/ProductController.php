<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Wishlist;
use App\Products;
use App\Gallery;
use App\Category;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Hiển thị trang chi tiết sản phẩm.
     * @param string $slug product_slug
     */
    public function show($slug)
    {
        $product = Products::where('product_slug', $slug)
                          ->with(['reviews', 'category'])
                          ->firstOrFail();
        $images = Gallery::where('pro_id', $product->product_id)->take(4)->get();

        $product->increment('product_view');
        $user = \Auth::user();
        $listWishlist  = [];
        if($user){
            $wishlists = Wishlist::where('user_id', $user->id)->get();
            foreach($wishlists as $wl){
                if(!in_array($wl->pro_id, $listWishlist))$listWishlist [] = $wl->pro_id;
            }
        }
        
        return view('FrontEnd.product_detail', [
            'product' => $product,
            'images' => $images,
            'listWishlist' => $listWishlist
        ]);
    }
    public function quickView($id)
    {
        $product = Products::with('reviews', 'category')->findOrFail($id);
$data = [
            'id' => $product->product_id,
            'name' => $product->product_name,
            'slug' => $product->product_slug,
            'category' => $product->category->category_name ?? 'Uncategorized',
            'desc' => $product->product_desc,
            'price' => number_format($product->product_price),
            'sale_price' => number_format($product->sale_price),
            'sale_percent' => $product->sale_percent,
            'quantity' => $product->product_quantity,
            'stock_text' => $product->product_quantity > 0 ? 'In Stock' : 'Out of Stock',
            'image' => asset('uploads/product/' . $product->product_image),
            'reviews_count' => $product->reviews()->count(),
            'average_rating' => round($product->average_rating),
            'wishlist' => Auth::check() ? $product->wishlistUsers()->where('user_id', Auth::id())->exists() : false,
            'sku' => 'BO1D0MX8SJ', // nếu bạn có dữ liệu SKU thực tế
            'categories' => 'T-Shirts, Tops, Mens', // nếu bạn có dữ liệu thực tế
            'tags' => 'fashion, t-shirts, Men' // nếu bạn có dữ liệu thực tế
        ];

        return response()->json($data);
    }
    public function search(Request $request)
    {
         $user = \Auth::user();
        $listWishlist  = [];
        if($user){
            $wishlists = Wishlist::where('user_id', $user->id)->get();
            foreach($wishlists as $wl){
                if(!in_array($wl->pro_id, $listWishlist))$listWishlist [] = $wl->pro_id;
            }
        }
        $keyword = $request->input('keyword'); 
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $categoryId = $request->input('category_id'); 
        $sort = $request->input('sort', 'latest'); // Mặc định là 'latest'

        $query = Products::query();

        // 1. LỌC THEO TỪ KHÓA
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('product_name', 'like', '%' . $keyword . '%')
                  ->orWhere('product_desc', 'like', '%' . $keyword . '%');
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId); 
        }
        if ($minPrice !== null && is_numeric($minPrice) && $minPrice >= 0) {
            $query->where('product_price', '>=', $minPrice);
        }
        
        if ($maxPrice !== null && is_numeric($maxPrice) && $maxPrice > 0) {
            $query->where('product_price', '<=', $maxPrice);
        }
        
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('product_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('product_price', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(20); 
        
        $categories = Category::all();
        
        $title = $keyword ? 'Kết quả tìm kiếm cho: ' . $keyword : 'Tất cả Sản Phẩm';

        return view('FrontEnd.search_result', compact('products', 'categories', 'listWishlist', 'title', 'keyword'));

    }
}
