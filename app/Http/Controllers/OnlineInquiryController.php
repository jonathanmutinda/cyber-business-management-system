<?php

namespace App\Http\Controllers;

use App\Models\OnlineInquiry;
use App\Models\Product;
use Illuminate\Http\Request;

class OnlineInquiryController extends Controller
{
    /**
     * Display all online inquiries with customer search.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $inquiries = OnlineInquiry::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.online-inquiries.index', compact(
            'inquiries',
            'search'
        ));
    }

    /**
     * Display a single inquiry.
     */
    public function show(OnlineInquiry $onlineInquiry)
    {
        return view('admin.online-inquiries.show', compact(
            'onlineInquiry'
        ));
    }

    /**
     * Display the inquiry edit form.
     */
    public function edit(OnlineInquiry $onlineInquiry)
    {
        return view('admin.online-inquiries.edit', compact(
            'onlineInquiry'
        ));
    }

    /**
     * Update an inquiry.
     */
    public function update(Request $request, OnlineInquiry $onlineInquiry)
    {
        $categoryRules = $onlineInquiry->product_id
    ? ['required', 'string', 'max:255']
    : ['required', 'in:Printing,Graphic Design,Binding & Lamination,Stationery,General Inquiry'];
    
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'regex:/^(?=(?:.*\p{L}){4})[\p{L}\s]+$/u',
            ],

            'phone_number' => [
                'required',
                'regex:/^(07|01)[0-9]{8}$/',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'category' => $categoryRules,

            'item_service' => [
                'required',
                'string',
                'max:255',
            ],

            'quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'delivery_method' => [
                'nullable',
                'in:Pickup at Matiliku Shop,Local Town Delivery,Courier Delivery',
            ],

            'required_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'order_details' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $onlineInquiry->update($validated);

        return redirect()
            ->route('online-inquiries.show', $onlineInquiry)
            ->with('success', 'Inquiry updated successfully.');
    }

    /**
     * Delete an inquiry (Admin only).
     */
    public function destroy(OnlineInquiry $onlineInquiry)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $onlineInquiry->delete();

        return redirect()
            ->route('online-inquiries.index')
            ->with('success', 'Inquiry deleted successfully.');
    }

    /**
     * Store a new public inquiry or product order.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | PRODUCT CHECKOUT
        |--------------------------------------------------------------------------
        */

        if ($request->filled('product_id')) {

            $validated = $request->validate([
                'product_id' => [
                    'required',
                    'integer',
                    'exists:products,id',
                ],

                'full_name' => [
                    'required',
                    'string',
                    'regex:/^(?=(?:.*\p{L}){4})[\p{L}\s]+$/u',
                ],

                'phone_number' => [
                    'required',
                    'regex:/^(07|01)[0-9]{8}$/',
                ],

                'quantity' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'order_details' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ]);

            // Retrieve the actual product and category from the database.
            $product = Product::with('category')
                ->whereKey($validated['product_id'])
                ->where('is_active', true)
                ->where('stock_quantity', '>', 0)
                ->firstOrFail();

            // Save the product order in the existing inquiries table.
            OnlineInquiry::create([
                'product_id' => $product->id,
                'full_name' => $validated['full_name'],
                'phone_number' => $validated['phone_number'],
                'category' => $product->category?->name ?? 'Uncategorized',
                'item_service' => $product->name,
                'quantity' => $validated['quantity'],
                'order_details' => $validated['order_details'] ?? null,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Your product order has been submitted successfully. Our team will contact you shortly.');
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL ONLINE SERVICE INQUIRY
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'regex:/^(?=(?:.*\p{L}){4})[\p{L}\s]+$/u',
            ],

            'phone_number' => [
                'required',
                'regex:/^(07|01)[0-9]{8}$/',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'category' => [
                     'required',
                     'in:Printing,Graphic Design,Binding & Lamination,Stationery,General Inquiry',
                        ],

            'item_service' => [
                'required',
                'string',
                'max:255',
            ],

            'quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'delivery_method' => [
                'nullable',
                'in:Pickup at Matiliku Shop,Local Town Delivery,Courier Delivery',
            ],

            'required_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'order_details' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $validated['quantity'] = $validated['quantity'] ?? 1;

        OnlineInquiry::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Your inquiry has been submitted successfully. Our team will contact you shortly.');
    }
}
