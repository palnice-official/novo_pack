<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capabilities extends Model
{

    use HasFactory;
    
    protected $table = 'Capabilities';
    protected $fillable = [

        'cap_title',
        'cap_img',
        'cap_img_alt',
        'cap_desc',
        'cap_point_title',
        'cap_point1',
        'cap_point2',
       'cap_point3'

    ];

}
