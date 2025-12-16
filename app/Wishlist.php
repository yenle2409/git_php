<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Products;
use App\User;

class Wishlist extends Model
{
    protected $table = "wishlist";

    protected $primaryKey = 'wishlist_id';
    protected $guarded = [];
    public function product()
    {
        return $this->belongsTo(Products::class, 'pro_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
