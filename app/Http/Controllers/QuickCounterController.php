<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\DesignPrinting;
use App\Models\Education;
use App\Models\ECitizen;
use App\Models\Government;
use App\Models\TSC;

class QuickCounterController extends Controller
{
    /**
     * Display the Quick Counter / POS page.
     */
    public function index()
    {
        $products = Product::query()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $designPrintings = DesignPrinting::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $educationServices = Education::query()
            ->orderBy('name')
            ->get();

        $ecitizenServices = ECitizen::query()
            ->orderBy('name')
            ->get();

        $governmentServices = Government::query()
            ->orderBy('name')
            ->get();

        $tscServices = TSC::query()
            ->orderBy('name')
            ->get();

        return view('pos.index', compact(
            'products',
            'designPrintings',
            'educationServices',
            'ecitizenServices',
            'governmentServices',
            'tscServices'
        ));
    }
}
