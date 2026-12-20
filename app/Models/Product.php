<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public const LOW_STOCK = 5;

    public const CATEGORIES = [
        'Apparel',
        'Drinkware',
        'Bags',
        'Accessories',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'price',
        'stock',
        'description',
    ];
}