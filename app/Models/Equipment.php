<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'category',
        'description',
        'price_per_day',
        'stock',
        'image',
    ];
}
