<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'category', 'description',
        'price', 'old_price',
        'rating', 'reviews',
        'image', 'is_new', 'is_active',
    ];

    protected $casts = [
        'is_new'    => 'boolean',
        'is_active' => 'boolean',
        'price'     => 'decimal:2',
        'old_price' => 'decimal:2',
    ];
}
