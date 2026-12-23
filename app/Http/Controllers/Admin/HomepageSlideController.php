<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageSlideController extends Controller
{

     
public function publicHomepage()
{
    $slides = HomepageSlide::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('welcome', compact('slides'));
}

    public function index()
    {
        $slides = HomepageSlide::orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.homepage-slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.homepage-slides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'highlighted_text' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'primary_button_text' => ['nullable', 'string', 'max:100'],
            'primary_button_link' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:100'],
            'secondary_button_link' => ['nullable', 'string', 'max:255'],
            'text_alignment' => ['required', 'in:left,center,right'],
            'overlay_opacity' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['image_path'] = $request->file('image')
            ->store('homepage-slides', 'public');

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        HomepageSlide::create($validated);

        return redirect()
            ->route('admin.homepage-slides.index')
            ->with('success', 'Homepage slide created successfully.');
    }

    public function edit(HomepageSlide $homepageSlide)
    {
        return view('admin.homepage-slides.edit', compact('homepageSlide'));
    }

    public function update(Request $request, HomepageSlide $homepageSlide)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'highlighted_text' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'primary_button_text' => ['nullable', 'string', 'max:100'],
            'primary_button_link' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:100'],
            'secondary_button_link' => ['nullable', 'string', 'max:255'],
            'text_alignment' => ['required', 'in:left,center,right'],
            'overlay_opacity' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($homepageSlide->image_path);

            $validated['image_path'] = $request->file('image')
                ->store('homepage-slides', 'public');
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        $homepageSlide->update($validated);

        return redirect()
            ->route('admin.homepage-slides.index')
            ->with('success', 'Homepage slide updated successfully.');
    }

    public function destroy(HomepageSlide $homepageSlide)
    {
        Storage::disk('public')->delete($homepageSlide->image_path);

        $homepageSlide->delete();

        return redirect()
            ->route('admin.homepage-slides.index')
            ->with('success', 'Homepage slide deleted successfully.');
    }
}

