<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'description', 'category_id', 'category', 'price',
        'subscription_price', 'shipping_charge', 'weight',
        'format', 'pdf_path', 'cover_image', 'sales_count', 'is_free',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}