<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSlide extends Model
{
    protected $fillable = [
        'title',
        'highlighted_text',
        'description',
        'image_path',
        'primary_button_text',
        'primary_button_link',
        'secondary_button_text',
        'secondary_button_link',
        'text_alignment',
        'overlay_opacity',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'overlay_opacity' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
