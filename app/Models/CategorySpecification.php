<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorySpecification extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'description',
        'dimension',
        'specification',
        'packaging',
        'sort_order'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}