<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    use HasFactory;
    protected $fillable = [
        'image',
        'image_alt_tag',
        'icon',
        'icon_alt_tag',
        'email',
        'phone',
        'address',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'meta_canonical',
    ];
}
