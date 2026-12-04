<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price', 'stock', 'is_active'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = ['is_active' => 'boolean'];
}
