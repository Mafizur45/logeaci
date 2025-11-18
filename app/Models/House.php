<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use HasFactory;

      protected $fillable = [
        'title',
        'description',
        'rent',
        'bedrooms',
        'bathrooms',
        'area',
        'city',
        'mobile',
        'image_url',
        'is_furnished',
        'is_available',
    ];
}
