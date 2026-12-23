<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display the customer directory.
     */
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        // Customer summary statistics.
        $summary = [
            'total_customers' => Customer::count(),

            'customers_with_email' => Customer::whereNotNull('email')
                ->where('email', '!=', '')
                ->count(),

            'customers_without_email' => Customer::where(function ($query) {
                $query->whereNull('email')
                    ->orWhere('email', '');
            })->count(),
        ];

        // Retrieve and search customers.
        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact(
            'customers',
            'summary',
            'search'
        ));
    }
}
