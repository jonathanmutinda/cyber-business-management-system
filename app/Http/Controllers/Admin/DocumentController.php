<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    /**
     * Display all documents.
     */
    public function index()
    {
        $documents = Document::orderBy('display_order')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.website.documents.index', compact('documents'));
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        return view('admin.website.documents.create');
    }

    /**
     * Store a new document.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:255'],
            'source_name' => ['nullable', 'string', 'max:255'],
            'source_url' => ['required', 'url', 'max:2048'],
            'view_button_label' => ['required', 'string', 'max:255'],
            'print_button_label' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'display_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Document::create($validated);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document added successfully.');
    }

    /**
     * Show the edit form.
     */
    public function edit(Document $document)
    {
        return view('admin.website.documents.edit', compact('document'));
    }

    /**
     * Update an existing document.
     */
    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:255'],
            'source_name' => ['nullable', 'string', 'max:255'],
            'source_url' => ['required', 'url', 'max:2048'],
            'view_button_label' => ['required', 'string', 'max:255'],
            'print_button_label' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'display_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $document->update($validated);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document updated successfully.');
    }

    /**
     * Delete a document.
     */
    public function destroy(Document $document)
    {
        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document deleted successfully.');
    }

    /**
     * Toggle document visibility.
     */
    public function toggleStatus(Document $document)
    {
        $document->update([
            'is_active' => ! $document->is_active,
        ]);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document status updated successfully.');
    }
}
