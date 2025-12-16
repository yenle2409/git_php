<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = "orderdetail";

    protected $primaryKey = 'orderdetail_id';
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Products::class,'pro_id','product_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class,'pro_id','pro_id')
            ->where('user_id',auth()->id());
    }
}
