<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'image',
        'alt_tag',
        'description',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'meta_canonical',
        'long_desc'
    ];
}
