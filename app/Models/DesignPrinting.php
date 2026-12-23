<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignPrinting extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'image',
        'pricing_type',
        'price',
        'minimum_quantity',
        'turnaround_time',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'minimum_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
