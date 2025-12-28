<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price_points',
        'stock',
        'image_url',
    ];

    protected static function booted()
    {
        static::deleted(function ($product) {
            if ($product->image_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image_url);
            }
        });
    }
}
