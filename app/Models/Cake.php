<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cake extends Model
{
    /** @use HasFactory<\Database\Factories\CakeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
        'image_path',
    ];
}
