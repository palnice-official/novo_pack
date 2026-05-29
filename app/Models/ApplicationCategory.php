<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_of_application',
        'point1',
        'point2',
        'point3',
        'point4',
        'point5',
        'point6',
        'point7',
    ];
}
