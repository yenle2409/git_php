<?php

namespace App\Http\Controllers\BackEnd;

use File;
use Session;
use Storage;
use App\Gallery;
use App\Category;
use App\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (request()->ajax()) {
            return datatables()->of(Blog::orderBy('id','desc')->get())
                ->addColumn('action', function($data){
                    $button = '<button type="button" data-id="'.$data->id.'"  class="btn btn-xs btn-outline btn-primary editBlog"><i class="fa fa-edit"></i></button>';
                    $button .= '&nbsp;&nbsp;';
                    $button .= '<button type="button" name="delete" id="'.$data->id.'" data-id="'.$data->id.'" class="btn btn-xs  btn-outline btn-danger delete"><i class="fa fa-trash"></i></button>';
                    $button .= '&nbsp;&nbsp;';
               
                    return $button;
                })
                ->rawColumns(['action','title','description','status','image'])
                ->make(true);
        }
        $categorys = Category::where('category_status',1)->orderBy('category_id','desc')->get();
        return view('BackEnd.Blog.list',compact('categorys'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->ajax()){
            $admin = Auth::guard('admin')->user();
            $validator = Validator::make($request->all(),[
                'image'=>'required',
                'title'=>'required',
                'description'=>'required',
                'slug'=>'required',
                'status'=>'required',
                'content'=>'required'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status'=>400,
                    'errors'=>$validator->messages(),
                ]);
            }else{
                if($request->title){
                    $blog = new Blog();
                    $blog->title = $request->title;
                    $blog->description = $request->description;
                    $blog->content = $request->content;
                    $blog->slug = $request->slug;
                    $blog->admin_id = $admin->id;
                    $blog->status = $request->status;
                    $blog->updated_at = $request->product_date_sale ." ". now()->format('H:i:s');
                    $blog->view = 0;

                    if ($request->file('image')) {
                        $image = $request->file('image');
                        $name = time().'_'.$image->getClientOriginalName();
                        Storage::disk('public')->put($name,File::get($image));
                        $image->move(public_path('uploads/blog'),$name);
                        $blog->image = $name;
                    }else{
                        $blog->image = 'default.jpg';
                    }
                    $blog->save();

                    return response()->json([
                        'status'=>200,
                        'message'=>'Thêm Blog thành công'
                    ]);
                }else{
                    return response()->json([
                        'status'=>404,
                        'message'=>'Thêm Blog thất bại!'
                    ]);
                }
            }

        }
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (request()->ajax()) {
            $blog = Blog::findOrFail($id);
            if ($blog) {
                $date = Carbon::parse($blog->updated_at)->format('Y/m/d');
                return response()->json([
                    'status'=>200,
                    'blog'=>$blog,
                    'date'=>$date,
                ]);
            }else{
                return response()->json([
                    'status'=>404,
                    'message'=>'Blog Not Found',
                ]);
            }
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if($request->ajax()){
            $admin = Auth::guard('admin')->user();
            $validator = Validator::make($request->all(),[
                'image'=>'required',
                'title'=>'required',
                'description'=>'required',
                'slug'=>'required',
                'status'=>'required',
                'content'=>'required'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status'=>400,
                    'errors'=>$validator->messages(),
                ]);
            }else{
                if($request->title){
                    $blog = Blog::findOrFail($id);
                    $blog->title = $request->title;
                    $blog->description = $request->description;
                    $blog->content = $request->content;
                    $blog->slug = $request->slug;
                    $blog->status = $request->status;
                    $blog->updated_at = $request->product_date_sale ." ". now()->format('H:i:s');
                    $blog->view = 0;
                    if ($request->file('image')) {
                        if ($blog->image == 'default.jpg') {
                            $image = $request->file('image');
                            $name = time().'_'.$image->getClientOriginalName();
                            Storage::disk('public')->put($name,File::get($image));
                            $blog->image = $name;

                        }else{
                            if (file_exists(public_path('uploads/blog/') . $blog->image)) {
                                unlink(public_path('uploads/blog/') . $blog->image);
                            }
                            $image = $request['image'];
                            $name = time().'_'.$image->getClientOriginalName();
                            Storage::disk('public')->put($name,File::get($image));
                            $image->move(public_path('uploads/blog'),$name);
                            $blog->image = $name;
                        }
                    }
                    $blog->save();

                    return response()->json([
                        'status'=>200,
                        'message'=>'Caập nhật Blog thành công'
                    ]);
                }else{
                    return response()->json([
                        'status'=>404,
                        'message'=>'Caập nhật Blog thất bại!'
                    ]);
                }
            }

        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog) {
            if ($blog->image == 'default.jpg') {
                $product->delete();
            }else{
                if(file_exists(public_path('uploads/product/') . $blog->image)){
                    unlink(public_path('uploads/product/') . $blog->image);
                }
                $blog->delete();
            }
            return response()->json([
                'status'=>200,
                'message'=>'Xóa Blog thành công',
            ]);
        }else{
            return response()->json([
                'status'=>404,
                'message'=>'Xóa Blog thất bại',
            ]);
        }
    }
}
