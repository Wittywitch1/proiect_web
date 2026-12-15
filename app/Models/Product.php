<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'name',
        'category',
        'price',
        'quantity',
        'image_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];


public static function categories()
{
    return static::select('category')
        ->selectRaw('MIN(image_url) as image_url')
        ->groupBy('category')
        ->orderBy('category')
        ->get();
}

}