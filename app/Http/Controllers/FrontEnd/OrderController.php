<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Order;
use App\OrderDetail;
use App\Products;
use App\Review;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id',auth()->id())
            ->with(['details.product','details.review'])
            ->orderByDesc('order_id')
            ->paginate(5);

        return view('FrontEnd.account_order',compact('orders'));
    }

    public function cancel($code)
    {
        Order::where('order_code',$code)
            ->where('user_id',auth()->id())
            ->update(['order_status'=>4]);

        return response()->json(['success'=>true]);
    }

    public function review(Request $request,$code)
    {
        if(!$request->review_desc){
            return response()->json(['success'=>false]);

        }
        $request->validate([
            'pro_id'=>'required',
            'rating'=>'required|integer|min:1|max:5',
            'review_desc'=>'nullable|string'
        ]);

        Review::create([
            'user_id'=>auth()->id(),
            'pro_id'=>$request->pro_id,
            'review_rating'=>$request->rating,
            'review_desc'=>$request->review_desc
        ]);
        // 2. TÍNH LẠI RATE TRUNG BÌNH
        $avgRate = Review::where('pro_id', $request->pro_id)
            ->avg('review_rating');

        // 3. UPDATE PRODUCT RATE
        Products::where('product_id', $request->pro_id)
            ->update([
                'rate' => round($avgRate, 1)
            ]);

        OrderDetail::where('order_code',$code)
            ->where('pro_id',$request->pro_id)
            ->update(['order_review'=>$request->rating]);

        return response()->json(['success'=>true,'rating'=> $request->rating, 'comment'=> $request->review_desc]);
    }
}
