<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\QuickCounterController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MpesaCallbackController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Admin\HomepageSlideController;
use App\Models\HomepageSlide;
use App\Http\Controllers\PublicHomepageController;
use App\Http\Controllers\Admin\HomepageServiceCategoryController;
use App\Http\Controllers\Admin\HomepageContentController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\OnlineInquiryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AboutUsController;



Route::get('/', [PublicHomepageController::class, 'index'])
    ->name('home');

Route::get('/about', function () {

    // About page content
    $content = \App\Models\AboutPageContent::first();

    // Load admin-managed homepage content
    $homepageContentRecords = \App\Models\HomepageContent::where('is_active', true)
        ->get()
        ->keyBy(fn ($item) => $item->section . '.' . $item->content_key);

    $getHomepageContent = function ($section, $key, $default) use ($homepageContentRecords) {
        $record = $homepageContentRecords->get($section . '.' . $key);

        return $record?->content_value ?? $default;
    };

    // Validate footer navigation links
    $sanitizeFooterLink = function ($url, $fallback) {
        $url = trim((string) $url);

        if (
            preg_match('/^#[a-zA-Z0-9_-]+$/', $url) ||
            preg_match('/^\/(?!\/)/', $url) ||
            preg_match('/^https?:\/\/[^\s]+$/i', $url)
        ) {
            return $url;
        }

        return $fallback;
    };

    // Admin-managed footer content
    $footerContent = [

        'brand_name' => $getHomepageContent(
            'footer', 'brand_name', 'Skillful Computers & Modernizers'
        ),

        'brand_description' => $getHomepageContent(
            'footer', 'brand_description',
            'Your One-Stop Digital & Print Solutions Centre — Matiliku Shopping Centre, Makueni County.'
        ),

        'paybill' => $getHomepageContent('footer', 'paybill', '522533'),

        'account_number' => $getHomepageContent('footer', 'account_number', '6022590'),

        'phone' => $getHomepageContent('footer', 'phone', '0723 331256'),

        'phone_link' => preg_replace(
            '/[^0-9+]/',
            '',
            $getHomepageContent('footer', 'phone_link', '+254723331256')
        ),

        'email' => $getHomepageContent(
            'footer', 'email', 'skillfulcomputers@gmail.com'
        ),

        'location' => $getHomepageContent(
            'footer', 'location',
            'Matiliku Shopping Centre, Makueni County, Kenya.'
        ),

        'whatsapp_number' => preg_replace(
            '/\D/',
            '',
            $getHomepageContent('footer', 'whatsapp_number', '254723331256')
        ),

        'link_one_label' => $getHomepageContent(
            'footer', 'link_one_label', 'Featured Services'
        ),

        'link_one_url' => $sanitizeFooterLink(
            $getHomepageContent('footer', 'link_one_url', '#featured-services'),
            '#featured-services'
        ),

        'link_two_label' => $getHomepageContent(
            'footer', 'link_two_label', 'Service Categories'
        ),

        'link_two_url' => $sanitizeFooterLink(
            $getHomepageContent('footer', 'link_two_url', '#curated-service-categories'),
            '#curated-service-categories'
        ),

        'link_three_label' => $getHomepageContent(
            'footer', 'link_three_label', 'Contact Us'
        ),

        'link_three_url' => $sanitizeFooterLink(
            $getHomepageContent('footer', 'link_three_url', '#contact'),
            '#contact'
        ),

        'staff_portal_label' => $getHomepageContent(
            'footer', 'staff_portal_label', 'Staff Portal'
        ),

        'staff_portal_url' => route('login'),
    ];

    return view('about', compact('content', 'footerContent'));

})->name('about');


// Public Online Inquiry Submission
Route::post('/online-inquiries', [OnlineInquiryController::class, 'store'])
    ->name('online-inquiries.store');

// Safaricom Daraja M-PESA Callback
Route::post('/mpesa/callback', [MpesaCallbackController::class, 'handle'])
    ->name('mpesa.callback');
    
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isCustomerRepresentative()) {
        return redirect()->route('representative.dashboard');
    }

    abort(403, 'Unauthorized access.');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('role:admin')
    ->name('admin.dashboard');

   Route::get('/representative/dashboard', [DashboardController::class, 'index'])
    ->middleware('role:customer_representative')
    ->name('representative.dashboard');

    
   // Online Inquiries Management
  Route::resource('online-inquiries', OnlineInquiryController::class)
    ->only([
        'index',
        'show',
        'edit',
        'update',
        'destroy',
    ]);


// Quick Counter / POS
Route::get('/quick-counter', [QuickCounterController::class, 'index'])
    ->name('pos.index');
Route::get('/transactions', [TransactionController::class, 'index'])
    ->name('transactions.index');
// Customers
Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');


// Process POS Order
Route::post('/quick-counter/orders', [OrderController::class, 'store'])
    ->name('pos.orders.store');
    
    // Products
Route::resource('products', ProductController::class)
   ->only([
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ]);

    Route::resource('categories', CategoryController::class)
    ->only([
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ]);
});

// Design & Printing Services
// Design & Printing Services
Route::resource('services/design-printing', ServiceController::class)
    ->only([
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ])
    ->names('services.design-printing');
  Route::get('/services/education', [ServiceController::class, 'educationIndex'])
    ->name('services.education.index');
   Route::resource('services/education', ServiceController::class)
    ->only([
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ])
    ->names('services.education');
    // eCitizen Services
Route::get('/services/ecitizen', [ServiceController::class, 'ecitizenIndex'])
    ->name('services.ecitizen.index');

Route::resource('services/ecitizen', ServiceController::class)
    ->only([
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ])
    ->names('services.ecitizen');


// Government Services
Route::get('/services/government', [ServiceController::class, 'governmentIndex'])
    ->name('services.government.index');

Route::resource('services/government', ServiceController::class)
    ->only([
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ])
    ->names('services.government');


// TSC Services
Route::get('/services/tsc', [ServiceController::class, 'tscIndex'])
    ->name('services.tsc.index');

Route::resource('services/tsc', ServiceController::class)
    ->only([
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
    ])
    ->names('services.tsc');

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

    Route::resource('roles', UserManagementController::class)
        ->except([
            'show',
        ]);
});
// Admin Profile
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // System Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
    ->name('audit-logs.index');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

       Route::get('/website/settings', [WebsiteSettingController::class, 'edit'])
    ->name('website.settings');

Route::patch('/website/settings', [WebsiteSettingController::class, 'update'])
    ->name('website.settings.update');
// Homepage Service Cards Management
Route::get('/website/settings/service-cards', [HomepageServiceCategoryController::class, 'index'])
    ->name('website.settings.service-cards');
    Route::get('/about-us', [AboutUsController::class, 'edit'])
    ->name('about-us.edit');

Route::put('/about-us', [AboutUsController::class, 'update'])
    ->name('about-us.update');

Route::put('/website/settings/service-cards/{category}', [HomepageServiceCategoryController::class, 'update'])
    ->name('website.settings.service-cards.update');
    // Homepage Content Management
Route::get('/website/homepage-content', [HomepageContentController::class, 'index'])
    ->name('website.homepage-content');

Route::put('/website/homepage-content', [HomepageContentController::class, 'update'])
    ->name('website.homepage-content.update');
// Document Centre Management
Route::resource('documents', DocumentController::class)
    ->except(['show']);

Route::patch('/documents/{document}/toggle-status', [DocumentController::class, 'toggleStatus'])
    ->name('documents.toggle-status');
    // Homepage Slider Management
Route::resource('homepage-slides', HomepageSlideController::class)
    ->except(['show']);

Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
    });

require __DIR__.'/auth.php';
