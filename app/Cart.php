<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = "cart";

    protected $primaryKey = 'id';
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(CartDetail::class, 'cart_id', 'id');
    }

}
