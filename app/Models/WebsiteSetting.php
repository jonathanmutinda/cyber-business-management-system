<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'business_name',
        'tagline',
        'logo_path',

        'contact_location',
        'contact_phone',
        'whatsapp_number',
        'contact_email',
        'contact_bar_enabled',

        'contact_bg_color',
        'contact_text_color',
        'contact_icon_color',

        'header_bg_color',
        'header_border_color',

        'nav_text_color',
        'nav_hover_color',

        'order_button_text',
        'order_button_bg_color',
        'order_button_text_color',
    ];

    protected function casts(): array
    {
        return [
            'contact_bar_enabled' => 'boolean',
        ];
    }
}
