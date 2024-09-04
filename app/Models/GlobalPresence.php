<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalPresence extends Model
{
    use HasFactory;

    protected $table = 'Globals';
    protected $fillable = [
        'name',
        'lon',
        'lat'
    ];
}
