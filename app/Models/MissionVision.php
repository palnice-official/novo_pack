<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissionVision extends Model
{
    use HasFactory;
    protected $fillable = [
        'mission_title',
        'mission_description',
        'mission_image',
        'mission_image_alt_tag',
        'vission_title',
        'vission_description',
        'vission_image',
        'vission_image_alt_tag',
        'core_title',
        'core_description',
        'core_image',
        'core_image_alt_tag',
    ];
}
