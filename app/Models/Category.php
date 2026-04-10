<?php

/**
 * Author: Leon Wasiliew
 * Date: 2025-12-13
 * INET2005
 */


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Allows mass assignment for name (seeding/testing)
    protected $fillable = ['name'];
}
