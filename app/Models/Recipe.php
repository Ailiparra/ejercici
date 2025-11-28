<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'ingredients', 'instructions', 
        'prep_time', 'cook_time', 'type'
    ];

    protected $casts = [
        'ingredients' => 'array',
        'prep_time' => 'integer',
        'cook_time' => 'integer'
    ];
}
