<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'alt_tag',
        'image1',
        'alt_tag1',
        'owner_name',
        'owner_designation',
        'signature',
        'signature_alt_tag',
    ];
}

        