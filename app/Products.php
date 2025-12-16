<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = "product";

    protected $primaryKey = 'product_id';
    protected $guarded = [];

    // Quan hệ với category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Quan hệ với reviews
    public function reviews()
    {
        return $this->hasMany(Review::class, 'pro_id', 'product_id');
    }

    // Quan hệ với wishlist
    public function wishlistUsers()
    {
        return $this->belongsToMany(User::class, 'wishlist', 'pro_id', 'user_id');
    }

    // Giá bán sau khi giảm
    public function getSalePriceAttribute()
    {
        return $this->product_price_sale ? $this->product_price_sale + $this->product_price: $this->product_price;
    }

    // Điểm đánh giá trung bình
    public function getAverageRatingAttribute()
    {
        return $this->rate;
    }


}
