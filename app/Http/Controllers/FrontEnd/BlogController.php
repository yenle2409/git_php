<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Blog;
use App\Category;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Hiển thị trang chi tiết sản phẩm.
     * @param string $slug product_slug
     */
    public function index()
    {
        $blogs = Blog::where('status', 1)->orderBy('id', 'desc')->paginate(20);
        

        return view('FrontEnd.blog', [
            'blogs' => $blogs
        ]);
    }
    /**
     * Hiển thị trang chi tiết sản phẩm.
     * @param string $slug product_slug
     */
    public function about()
    {
        return view('FrontEnd.about');
    }
    /**
     * Hiển thị trang chi tiết sản phẩm.
     * @param string $slug product_slug
     */
    public function detail($slug)
    {
        $categories = Category::where('category_status', 1)->get();
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $blogs = Blog::where('id','!=', $blog->id)->where('status', 1)->orderBy('id', 'desc')->take(5)->get();

        return view('FrontEnd.blog_detail', [
            'blog' => $blog,
            'categories' => $categories,
            'blogs' => $blogs
        ]);
    }
}
