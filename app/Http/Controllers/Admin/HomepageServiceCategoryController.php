<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageServiceCategory;
use App\Models\HomepageServiceCategoryItem;
use App\Models\ECitizen;
use App\Models\Government;
use App\Models\Education;
use App\Models\TSC;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HomepageServiceCategoryController extends Controller
{
    private function serviceSources(): array
    {
        return [
            'ecitizen' => [
                'label' => 'eCitizen',
                'model' => ECitizen::class,
            ],
            'government' => [
                'label' => 'Government',
                'model' => Government::class,
            ],
            'education' => [
                'label' => 'Education',
                'model' => Education::class,
            ],
            'tsc' => [
                'label' => 'TSC',
                'model' => TSC::class,
            ],
        ];
    }

    public function index()
    {
        $categories = HomepageServiceCategory::with('items')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $availableServices = [];

        foreach ($this->serviceSources() as $type => $source) {
            $availableServices[$type] = $source['model']::query()
                ->orderBy('name')
                ->get(['id', 'name', 'category']);
        }

        return view('admin.website.service-cards', [
            'categories' => $categories,
            'availableServices' => $availableServices,
            'serviceSources' => $this->serviceSources(),
        ]);
    }

    public function update(Request $request, HomepageServiceCategory $category)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],

            'services' => ['nullable', 'array'],
            'services.*.selected' => ['nullable', 'boolean'],
            'services.*.type' => [
                'required',
                'string',
                Rule::in(array_keys($this->serviceSources())),
            ],
            'services.*.id' => ['required', 'integer', 'min:1'],
            'services.*.sort_order' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        // Only save services whose checkboxes were selected.
        $services = collect($validated['services'] ?? [])
            ->filter(fn ($service) => !empty($service['selected']))
            ->values();

        // Verify that every selected service exists.
        foreach ($services as $service) {
            $source = $this->serviceSources()[$service['type']];

            if (!$source['model']::whereKey($service['id'])->exists()) {
                return back()
                    ->withErrors([
                        'services' => 'One or more selected services no longer exist.',
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($request, $category, $validated, $services) {
            $category->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'sort_order' => $validated['sort_order'],
                'is_active' => $request->boolean('is_active'),
            ]);

            // Replace this card's selected services.
            $category->items()->delete();

            foreach ($services as $service) {
                HomepageServiceCategoryItem::create([
                    'homepage_service_category_id' => $category->id,
                    'service_type' => $service['type'],
                    'service_id' => $service['id'],
                    'sort_order' => $service['sort_order'],
                ]);
            }
        });

        return redirect()
            ->route('admin.website.settings.service-cards')
            ->with('success', 'Homepage service card updated successfully.');
    }
}
