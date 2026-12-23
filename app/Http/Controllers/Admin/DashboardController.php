<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\DesignPrinting;
use App\Models\ECitizen;
use App\Models\Education;
use App\Models\Government;
use App\Models\OnlineInquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\TSC;

class DashboardController extends Controller
{
    public function index()
    {
        // Business summary
        $totalProducts = Product::count();

        $totalServices =
            DesignPrinting::count()
            + ECitizen::count()
            + Education::count()
            + Government::count()
            + TSC::count();

        $totalCustomers = Customer::count();

        $totalInquiries = OnlineInquiry::count();

        // Orders with an outstanding balance
        $pendingOrders = Order::where('balance_due', '>', 0)->count();

        // Products at or below their low-stock thresholds
        $lowStockProducts = Product::whereColumn(
            'stock_quantity',
            '<=',
            'low_stock_threshold'
        )->count();

        // Recent system activity: Admin only
        $recentAuditLogs = collect();

        if (auth()->user()->isAdmin()) {
            $recentAuditLogs = AuditLog::with('user')
                ->latest('created_at')
                ->take(5)
                ->get();
        }

        // Recent online inquiries
        $recentInquiries = OnlineInquiry::latest('created_at')
            ->take(5)
            ->get();

        return view('dashboards.admin.index', compact(
            'totalProducts',
            'totalServices',
            'totalCustomers',
            'totalInquiries',
            'pendingOrders',
            'lowStockProducts',
            'recentAuditLogs',
            'recentInquiries'
        ));
    }
}
