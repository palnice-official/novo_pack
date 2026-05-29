<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $primaryKey = 'id'; // Replace 'your_actual_primary_key' with the actual primary key column name.

     protected $fillable = [
        'category_name',
        'slug',
        'image',
        'description',
        'alt_tag',
        'icon',
        'icon_alt_tag',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'meta_canonical'
    ];
    
    public function specifications()
    {
        return $this->hasMany(CategorySpecification::class)->orderBy('sort_order');
    }
}
