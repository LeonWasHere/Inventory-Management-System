<?php

/**
 * Author: Leon Wasiliew
 * Date: 2025-12-13
 * INET2005
 */


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Product extends Model
{
    use HasFactory;

    // Allows mass assignment for name (seeding/testing)
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'price',
        'quantity',
        'sku',
        'image',
    ];

    // Describes the relationship between Product and Category
    public function category() {
        return $this->belongsTo(Category::class);
    }
}
