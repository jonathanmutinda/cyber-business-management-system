<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    public function edit()
    {
        $settings = WebsiteSetting::firstOrCreate(
            ['id' => 1],
            []
        );

        return view('admin.website.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = WebsiteSetting::firstOrCreate(
            ['id' => 1],
            []
        );

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'contact_location' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_bar_enabled' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['contact_bar_enabled'] =
            $request->boolean('contact_bar_enabled');

        unset($validated['logo']);

        if ($request->hasFile('logo')) {
            $oldLogo = $settings->logo_path;

            $validated['logo_path'] = $request->file('logo')
                ->store('website', 'public');

            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        $settings->update($validated);

        return redirect()
            ->route('admin.website.settings')
            ->with('success', 'Header settings updated successfully.');
    }
}
