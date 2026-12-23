<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageContent extends Model
{
    protected $fillable = [
        'why_choose_us_heading',
       'why_choose_us_description',
       'why_choose_us_items',

       'core_values_heading',
       'core_values_items',

      'what_we_do_heading',
     'what_we_do_description',
      'what_we_do_items',
        'hero_heading',
        'hero_subheading',
        'hero_image',

        'about_heading',
        'about_description',
        'about_image',

        'story_heading',
        'story_description',

        'mission',
        'vision',

        'cta_heading',
        'cta_description',
        'cta_button_text',
        'cta_button_url',

        'show_hero',
        'show_about',
        'show_story',
        'show_mission_vision',
        'show_cta',
    ];

    protected function casts(): array
    {
        return [
            'why_choose_us_items' => 'array',
            'core_values_items' => 'array',
            'what_we_do_items' => 'array',
            'show_hero' => 'boolean',
            'show_about' => 'boolean',
            'show_story' => 'boolean',
            'show_mission_vision' => 'boolean',
            'show_cta' => 'boolean',
        ];
    }
}
