<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function edit()
    {
        $content = AboutPageContent::firstOrCreate([]);

        return view('admin.about-us.edit', compact('content'));
    }

    public function update(Request $request)
    {
        $content = AboutPageContent::firstOrCreate([]);

        $validated = $request->validate([
            // Who We Are
            'about_heading' => 'nullable|string|max:255',
            'about_description' => 'nullable|string',

            // Why Choose Us
            'why_choose_us_heading' => 'nullable|string|max:255',
            'why_choose_us_description' => 'nullable|string',
            'why_choose_us_items' => 'nullable|array',
            'why_choose_us_items.*.title' => 'nullable|string|max:255',
            'why_choose_us_items.*.description' => 'nullable|string',

            // Mission and Vision
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',

            // Core Values
            'core_values_heading' => 'nullable|string|max:255',
            'core_values_items' => 'nullable|array',
            'core_values_items.*.title' => 'nullable|string|max:255',
            'core_values_items.*.description' => 'nullable|string',

            // What We Do
            'what_we_do_heading' => 'nullable|string|max:255',
            'what_we_do_description' => 'nullable|string',
            'what_we_do_items' => 'nullable|array',
            'what_we_do_items.*.title' => 'nullable|string|max:255',
            'what_we_do_items.*.description' => 'nullable|string',

            // Images
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'about_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // Call to Action
            'cta_heading' => 'nullable|string|max:255',
            'cta_description' => 'nullable|string',
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_url' => 'nullable|string|max:255',
        ]);

        // Handle image uploads separately.
        unset($validated['hero_image'], $validated['about_image']);

        if ($request->hasFile('hero_image')) {
            if ($content->hero_image) {
                Storage::disk('public')->delete($content->hero_image);
            }

            $validated['hero_image'] = $request->file('hero_image')
                ->store('about-us', 'public');
        }

        if ($request->hasFile('about_image')) {
            if ($content->about_image) {
                Storage::disk('public')->delete($content->about_image);
            }

            $validated['about_image'] = $request->file('about_image')
                ->store('about-us', 'public');
        }

        // Save section visibility settings.
        $validated['show_hero'] = $request->boolean('show_hero');
        $validated['show_about'] = $request->boolean('show_about');
        $validated['show_story'] = $request->boolean('show_story');
        $validated['show_mission_vision'] = $request->boolean('show_mission_vision');
        $validated['show_cta'] = $request->boolean('show_cta');

        $content->update($validated);

        return redirect()
            ->route('admin.about-us.edit')
            ->with('success', 'About Us content updated successfully.');
    }
}
