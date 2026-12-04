<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelicula extends Model
{
    protected $fillable = ['title', 'year', 'director', 'synopsis', 'rented', 'poster'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = ['rented' => 'boolean'];
}
