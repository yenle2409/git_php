<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CartDetail extends Model
{
    protected $table = "cart_detail";

    protected $primaryKey = 'id';
    protected $guarded = [];

    public function cate_product()
    {
        return $this->belongsTo('App\Cart','cart_id');
    }
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'product_id');
    }
}
