<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'gender',
    ];


    // Một product thuộc về một category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function toSearchableArray()
    {
        $array = $this->toArray();
        $array['category'] = $this->category->name ?? '';
        return $array;
    }
}
