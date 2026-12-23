<?php

namespace App\Http\Controllers;

use App\Models\DesignPrinting;
use App\Models\Education;
use App\Models\ECitizen;
use App\Models\Government;
use App\Models\TSC;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | IMAGE HELPERS
    |--------------------------------------------------------------------------
    */

    private function storeServiceImage(Request $request, array &$validated, string $folder): void
    {
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store($folder, 'public');
        }
    }

    private function replaceServiceImage(
        Request $request,
        array &$validated,
        $service,
        string $folder
    ): void {
        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }

            $validated['image'] = $request->file('image')
                ->store($folder, 'public');
        }
    }

    private function deleteServiceImage($service): void
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DESIGN & PRINTING INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $query = DesignPrinting::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $totalServices = DesignPrinting::count();
        $activeServices = DesignPrinting::where('is_active', true)->count();
        $inactiveServices = DesignPrinting::where('is_active', false)->count();

        $services = $query->latest()->paginate(12)->withQueryString();

        return view('services.design-printing.index', compact(
            'services',
            'totalServices',
            'activeServices',
            'inactiveServices'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EDUCATION INDEX
    |--------------------------------------------------------------------------
    */

    public function educationIndex(Request $request): View
    {
        $query = Education::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $totalServices = Education::count();
        $totalCategories = Education::distinct('category')->count('category');
        $averagePrice = Education::avg('price') ?? 0;

        $services = $query->latest()->paginate(12)->withQueryString();

        return view('services.education.index', compact(
            'services',
            'totalServices',
            'totalCategories',
            'averagePrice'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ECITIZEN INDEX
    |--------------------------------------------------------------------------
    */

    public function ecitizenIndex(Request $request): View
    {
        $query = ECitizen::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $totalServices = ECitizen::count();
        $totalCategories = ECitizen::distinct('category')->count('category');
        $averagePrice = ECitizen::avg('price') ?? 0;

        $services = $query->latest()->paginate(12)->withQueryString();

        return view('services.ecitizen.index', compact(
            'services',
            'totalServices',
            'totalCategories',
            'averagePrice'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | GOVERNMENT INDEX
    |--------------------------------------------------------------------------
    */

    public function governmentIndex(Request $request): View
    {
        $query = Government::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $totalServices = Government::count();
        $totalCategories = Government::distinct('category')->count('category');
        $averagePrice = Government::avg('price') ?? 0;

        $services = $query->latest()->paginate(12)->withQueryString();

        return view('services.government.index', compact(
            'services',
            'totalServices',
            'totalCategories',
            'averagePrice'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | TSC INDEX
    |--------------------------------------------------------------------------
    */

    public function tscIndex(Request $request): View
    {
        $query = TSC::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $totalServices = TSC::count();
        $totalCategories = TSC::distinct('category')->count('category');
        $averagePrice = TSC::avg('price') ?? 0;

        $services = $query->latest()->paginate(12)->withQueryString();

        return view('services.tsc.index', compact(
            'services',
            'totalServices',
            'totalCategories',
            'averagePrice'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE SERVICE
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if (request()->routeIs('services.education.*')) {
            return view('services.education.create');
        }

        if (request()->routeIs('services.ecitizen.*')) {
            return view('services.ecitizen.create');
        }

        if (request()->routeIs('services.government.*')) {
            return view('services.government.create');
        }

        if (request()->routeIs('services.tsc.*')) {
            return view('services.tsc.create');
        }

        return view('services.design-printing.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE SERVICE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        // eCitizen Services
        if ($request->routeIs('services.ecitizen.*')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->storeServiceImage($request, $validated, 'services/ecitizen');

            ECitizen::create($validated);

            return redirect()
                ->route('services.ecitizen.index')
                ->with('success', 'eCitizen service created successfully.');
        }

        // Government Services
        if ($request->routeIs('services.government.*')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->storeServiceImage($request, $validated, 'services/government');

            Government::create($validated);

            return redirect()
                ->route('services.government.index')
                ->with('success', 'Government service created successfully.');
        }

        // TSC Services
        if ($request->routeIs('services.tsc.*')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->storeServiceImage($request, $validated, 'services/tsc');

            TSC::create($validated);

            return redirect()
                ->route('services.tsc.index')
                ->with('success', 'TSC service created successfully.');
        }

        // Education Services
        if ($request->routeIs('services.education.*')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->storeServiceImage($request, $validated, 'services/education');

            Education::create($validated);

            return redirect()
                ->route('services.education.index')
                ->with('success', 'Education service created successfully.');
        }

        // Design & Printing Services
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                'in:Graphic Design,Digital Printing,Photocopying & Scanning,Binding & Finishing,Large Format Printing,Custom Printing',
            ],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'pricing_type' => [
                'required',
                'in:fixed,per_page,per_copy,per_unit,per_sqm,quotation',
            ],
            'price' => [
                'nullable',
                'numeric',
                'min:0',
                'required_unless:pricing_type,quotation',
            ],
            'minimum_quantity' => ['required', 'integer', 'min:1'],
            'turnaround_time' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (DesignPrinting::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('design-printing', 'public');
        }

        $validated['slug'] = $slug;
        $validated['is_active'] = $request->boolean('is_active');

        DesignPrinting::create($validated);

        return redirect()
            ->route('services.design-printing.index')
            ->with('success', 'Design & Printing service created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW SERVICE
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, string $service): View
    {
        if ($request->routeIs('services.education.*')) {
            $education = Education::findOrFail($service);

            return view('services.education.show', [
                'service' => $education,
            ]);
        }

        if ($request->routeIs('services.ecitizen.*')) {
            $ecitizen = ECitizen::findOrFail($service);

            return view('services.ecitizen.show', [
                'service' => $ecitizen,
            ]);
        }

        if ($request->routeIs('services.government.*')) {
            $government = Government::findOrFail($service);

            return view('services.government.show', [
                'service' => $government,
            ]);
        }

        if ($request->routeIs('services.tsc.*')) {
            $tsc = TSC::findOrFail($service);

            return view('services.tsc.show', [
                'service' => $tsc,
            ]);
        }

        $designPrinting = DesignPrinting::findOrFail($service);

        return view('services.design-printing.show', [
            'service' => $designPrinting,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT SERVICE
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request, string $service): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if ($request->routeIs('services.education.*')) {
            $education = Education::findOrFail($service);

            return view('services.education.edit', [
                'service' => $education,
            ]);
        }

        if ($request->routeIs('services.ecitizen.*')) {
            $ecitizen = ECitizen::findOrFail($service);

            return view('services.ecitizen.edit', [
                'service' => $ecitizen,
            ]);
        }

        if ($request->routeIs('services.government.*')) {
            $government = Government::findOrFail($service);

            return view('services.government.edit', [
                'service' => $government,
            ]);
        }

        if ($request->routeIs('services.tsc.*')) {
            $tsc = TSC::findOrFail($service);

            return view('services.tsc.edit', [
                'service' => $tsc,
            ]);
        }

        $designPrinting = DesignPrinting::findOrFail($service);

        return view('services.design-printing.edit', [
            'service' => $designPrinting,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SERVICE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $service)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        // Education
        if ($request->routeIs('services.education.*')) {
            $education = Education::findOrFail($service);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->replaceServiceImage(
                $request,
                $validated,
                $education,
                'services/education'
            );

            $education->update($validated);

            return redirect()
                ->route('services.education.show', $education->id)
                ->with('success', 'Education service updated successfully.');
        }

        // eCitizen
        if ($request->routeIs('services.ecitizen.*')) {
            $ecitizen = ECitizen::findOrFail($service);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->replaceServiceImage(
                $request,
                $validated,
                $ecitizen,
                'services/ecitizen'
            );

            $ecitizen->update($validated);

            return redirect()
                ->route('services.ecitizen.show', $ecitizen->id)
                ->with('success', 'eCitizen service updated successfully.');
        }

        // Government
        if ($request->routeIs('services.government.*')) {
            $government = Government::findOrFail($service);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->replaceServiceImage(
                $request,
                $validated,
                $government,
                'services/government'
            );

            $government->update($validated);

            return redirect()
                ->route('services.government.show', $government->id)
                ->with('success', 'Government service updated successfully.');
        }

        // TSC
        if ($request->routeIs('services.tsc.*')) {
            $tsc = TSC::findOrFail($service);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'short_description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'price' => ['required', 'numeric', 'min:0'],
            ]);

            $this->replaceServiceImage(
                $request,
                $validated,
                $tsc,
                'services/tsc'
            );

            $tsc->update($validated);

            return redirect()
                ->route('services.tsc.show', $tsc->id)
                ->with('success', 'TSC service updated successfully.');
        }

        // Design & Printing
        $designPrinting = DesignPrinting::findOrFail($service);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                'in:Graphic Design,Digital Printing,Photocopying & Scanning,Binding & Finishing,Large Format Printing,Custom Printing',
            ],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'pricing_type' => [
                'required',
                'in:fixed,per_page,per_copy,per_unit,per_sqm,quotation',
            ],
            'price' => [
                'nullable',
                'numeric',
                'min:0',
                'required_unless:pricing_type,quotation',
            ],
            'minimum_quantity' => ['required', 'integer', 'min:1'],
            'turnaround_time' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($validated['name'] !== $designPrinting->name) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;

            while (
                DesignPrinting::where('slug', $slug)
                    ->where('id', '!=', $designPrinting->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $validated['slug'] = $slug;
        }

        if ($request->hasFile('image')) {
            if ($designPrinting->image) {
                Storage::disk('public')->delete($designPrinting->image);
            }

            $validated['image'] = $request->file('image')
                ->store('design-printing', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $designPrinting->update($validated);

        return redirect()
            ->route('services.design-printing.show', $designPrinting->id)
            ->with('success', 'Design & Printing service updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE SERVICE
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, string $service)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        // Education
        if ($request->routeIs('services.education.*')) {
            $education = Education::findOrFail($service);

            $this->deleteServiceImage($education);

            $education->delete();

            return redirect()
                ->route('services.education.index')
                ->with('success', 'Education service deleted successfully.');
        }

        // eCitizen
        if ($request->routeIs('services.ecitizen.*')) {
            $ecitizen = ECitizen::findOrFail($service);

            $this->deleteServiceImage($ecitizen);

            $ecitizen->delete();

            return redirect()
                ->route('services.ecitizen.index')
                ->with('success', 'eCitizen service deleted successfully.');
        }

        // Government
        if ($request->routeIs('services.government.*')) {
            $government = Government::findOrFail($service);

            $this->deleteServiceImage($government);

            $government->delete();

            return redirect()
                ->route('services.government.index')
                ->with('success', 'Government service deleted successfully.');
        }

        // TSC
        if ($request->routeIs('services.tsc.*')) {
            $tsc = TSC::findOrFail($service);

            $this->deleteServiceImage($tsc);

            $tsc->delete();

            return redirect()
                ->route('services.tsc.index')
                ->with('success', 'TSC service deleted successfully.');
        }

        // Design & Printing
        $designPrinting = DesignPrinting::findOrFail($service);

        $this->deleteServiceImage($designPrinting);

        $designPrinting->delete();

        return redirect()
            ->route('services.design-printing.index')
            ->with('success', 'Design & Printing service deleted successfully.');
    }
}
