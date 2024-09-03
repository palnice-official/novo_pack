<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    use HasFactory;
    protected $fillable = [
        'instagram_link',
        'facebook_link',
        'image',
        'alt_tag',
        'phone1',
        'phone2',
        'email1',
        'email2',
        'address',
        'google_link',
        'news_description',
        'location',
        'meta_title',
        'meta_keyword',
        'meta_canonical',
        'meta_description',
    ];
}
