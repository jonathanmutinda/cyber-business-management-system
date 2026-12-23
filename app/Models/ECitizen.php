<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ECitizen extends Model
{
    protected $table = 'ecitizen_services';

    protected $fillable = [
    'name',
    'category',
    'short_description',
    'image',
    'price',
];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}