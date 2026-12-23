<?php

namespace App\Http\Controllers;

use App\Models\HomepageSlide;
use App\Models\Education;
use App\Models\ECitizen;
use App\Models\Government;
use App\Models\TSC;
use App\Models\DesignPrinting;
use App\Models\HomepageServiceCategory;
use App\Models\HomepageContent;
use Illuminate\View\View;
use App\Models\Document;
use App\Models\Product;

class PublicHomepageController extends Controller
{
    public function index(): View
    {
        // =====================================================
        // EXISTING HOMEPAGE SLIDES - UNCHANGED
        // =====================================================

        $slides = HomepageSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        // =====================================================
// PUBLIC DOCUMENT CENTRE
// =====================================================

$documents = Document::where('is_active', true)
    ->orderBy('display_order')
    ->orderBy('id')
    ->get();

        // =====================================================
        // EXISTING HOMEPAGE SERVICE CARDS - UNCHANGED
        // =====================================================

        // eCitizen services (maximum 6)
        $ecitizenServices = ECitizen::latest()
            ->get()
            ->map(function ($service) {
                return (object) [
                    'id' => $service->id,
                    'name' => $service->name,
                    'image' => $service->image,
                    'price' => $service->price,
                    'short_description' => $service->short_description,
                    'homepage_category' => 'gov',
                    'pricing_type' => null,
                    'created_at' => $service->created_at,
                    'url' => route('services.ecitizen.show', $service->id),
                ];
            });

        // Government services (maximum 6)
        $governmentServices = Government::latest()
            ->get()
            ->map(function ($service) {
                return (object) [
                    'id' => $service->id,
                    'name' => $service->name,
                    'image' => $service->image,
                    'price' => $service->price,
                    'short_description' => $service->short_description,
                    'homepage_category' => 'government',
                    'pricing_type' => null,
                    'created_at' => $service->created_at,
                    'url' => route('services.government.show', $service->id),
                ];
            });

        // Education services
        $educationServices = Education::latest()
            ->get()
            ->map(function ($service) {
                return (object) [
                    'id' => $service->id,
                    'name' => $service->name,
                    'image' => $service->image,
                    'price' => $service->price,
                    'short_description' => $service->short_description,
                    'homepage_category' => 'education',
                    'pricing_type' => null,
                    'created_at' => $service->created_at,
                    'url' => route('services.education.show', $service->id),
                ];
            });

        // TSC services (maximum 6)
        $tscServices = TSC::latest()
            ->get()
            ->map(function ($service) {
                return (object) [
                    'id' => $service->id,
                    'name' => $service->name,
                    'image' => $service->image,
                    'price' => $service->price,
                    'short_description' => $service->short_description,
                    'homepage_category' => 'tsc',
                    'pricing_type' => null,
                    'created_at' => $service->created_at,
                    'url' => route('services.tsc.show', $service->id),
                ];
            });

        // Active Design & Printing services (maximum 6)
        $designPrintingServices = DesignPrinting::where('is_active', true)
            ->latest()
            ->get()
            ->map(function ($service) {
                return (object) [
                    'id' => $service->id,
                    'name' => $service->name,
                    'image' => $service->image,
                    'price' => $service->price,
                    'short_description' => $service->description,
                    'homepage_category' => 'print',
                    'pricing_type' => $service->pricing_type,
                    'created_at' => $service->created_at,
                    'url' => route('services.design-printing.show', $service->id),
                ];
            });

        // Combine the five existing categories.
        $homepageServices = $ecitizenServices
            ->concat($governmentServices)
            ->concat($educationServices)
            ->concat($tscServices)
            ->concat($designPrintingServices)
            ->sortByDesc('created_at')
            ->values();


        // =====================================================
        // ADMIN-MANAGED CURATED SERVICE CATEGORIES
        // =====================================================

        $serviceSources = [
            'ecitizen' => [
                'model' => ECitizen::class,
                'route' => 'services.ecitizen.show',
            ],

            'government' => [
                'model' => Government::class,
                'route' => 'services.government.show',
            ],

            'education' => [
                'model' => Education::class,
                'route' => 'services.education.show',
            ],

            'tsc' => [
                'model' => TSC::class,
                'route' => 'services.tsc.show',
            ],
        ];

        $homepageServiceCategories = HomepageServiceCategory::query()
            ->where('is_active', true)
            ->with('items')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Collect selected service IDs for each allowed source.
        $serviceRecords = [];

        foreach ($serviceSources as $type => $source) {

            $selectedIds = $homepageServiceCategories
                ->flatMap(fn ($category) => $category->items)
                ->where('service_type', $type)
                ->pluck('service_id')
                ->unique()
                ->values();

            $serviceRecords[$type] = $selectedIds->isEmpty()
                ? collect()
                : $source['model']::whereIn('id', $selectedIds)
                    ->get()
                    ->keyBy('id');
        }

        // Resolve selected services and their public URLs.
        $homepageServiceCategories = $homepageServiceCategories->map(
            function ($category) use ($serviceRecords, $serviceSources) {

                $services = $category->items
                    ->map(function ($item) use ($serviceRecords, $serviceSources) {

                        $type = $item->service_type;

                        if (!isset($serviceSources[$type])) {
                            return null;
                        }

                        $service = $serviceRecords[$type]->get(
                            $item->service_id
                        );

                        if (!$service) {
                            return null;
                        }

                        return (object) [
                            'id' => $service->id,
                            'name' => $service->name,
                            'url' => route(
                                $serviceSources[$type]['route'],
                                $service->id
                            ),
                            'sort_order' => $item->sort_order,
                        ];
                    })
                    ->filter()
                    ->values();

                $category->setRelation('services', $services);

                return $category;
            }
        );


        // =====================================================
        // ADMIN-MANAGED HOMEPAGE CONTENT
        // =====================================================

        $homepageContentRecords = HomepageContent::where('is_active', true)
            ->get()
            ->keyBy(fn ($item) => $item->section . '.' . $item->content_key);

        $getHomepageContent = function ($section, $key, $default) use ($homepageContentRecords) {
            $record = $homepageContentRecords->get($section . '.' . $key);

            return $record?->content_value ?? $default;
        };


        // =====================================================
        // GENERAL HOMEPAGE CONTENT
        // =====================================================

        $pageTitle = $getHomepageContent(
            'general',
            'page_title',
            'Skillful Computers | Matiliku, Makueni'
        );


        // =====================================================
        // FIND A SERVICE CONTENT
        // =====================================================

        $findServiceContent = [
            'label' => $getHomepageContent(
                'find_service',
                'label',
                'Find a Service'
            ),

            'heading' => $getHomepageContent(
                'find_service',
                'heading',
                'Need something done? Start here.'
            ),

            'description' => $getHomepageContent(
                'find_service',
                'description',
                'Choose a category, explore our available services and find the right solution for your needs.'
            ),
        ];


        // =====================================================
        // FEATURED SERVICE CATEGORIES CONTENT
        // =====================================================

        $featuredCategoriesContent = [
            'label' => $getHomepageContent(
                'featured_categories',
                'label',
                'EXPLORE OUR SERVICE CATEGORIES'
            ),

            'heading' => $getHomepageContent(
                'featured_categories',
                'heading',
                'Featured Service Categories'
            ),

            'description' => $getHomepageContent(
                'featured_categories',
                'description',
                'Explore selected services from our government, education and other online service categories.'
            ),
        ];


        // =====================================================
        // BASIC COMPUTER TRAINING CONTENT
        // =====================================================

        $basicTrainingTopics = $getHomepageContent(
            'basic_training',
            'topics',
            "Computer Basics\nMicrosoft Word\nMicrosoft Excel\nPowerPoint\nInternet & Email\nTyping Skills"
        );

        $trainingButtonLink = trim($getHomepageContent(
            'basic_training',
            'button_link',
            '#contact'
        ));

        // Only allow safe internal links and HTTP/HTTPS destinations.
        if (
            !preg_match('/^#[a-zA-Z0-9_-]+$/', $trainingButtonLink) &&
            !preg_match('/^\/(?!\/)/', $trainingButtonLink) &&
            !preg_match('/^https?:\/\/[^\s]+$/i', $trainingButtonLink)
        ) {
            $trainingButtonLink = '#contact';
        }

        $basicTrainingContent = [
            'label' => $getHomepageContent(
                'basic_training',
                'label',
                'Build Practical Skills'
            ),

            'heading' => $getHomepageContent(
                'basic_training',
                'heading',
                'Basic Computer Training'
            ),

            'description' => $getHomepageContent(
                'basic_training',
                'description',
                'Practical, patient lessons for beginners and anyone who wants to improve everyday computer skills.'
            ),

            'topics' => collect(preg_split('/\r\n|\r|\n/', $basicTrainingTopics))
                ->map(fn ($topic) => trim($topic))
                ->filter()
                ->values(),

            'enquiry_heading' => $getHomepageContent(
                'basic_training',
                'enquiry_heading',
                'Interested in joining?'
            ),

            'enquiry_description' => $getHomepageContent(
                'basic_training',
                'enquiry_description',
                'Contact us to confirm the next intake, class schedule, duration and fees.'
            ),

            'button_label' => $getHomepageContent(
                'basic_training',
                'button_label',
                'Enquire / Register'
            ),

            'button_link' => $trainingButtonLink,
        ];

        // =====================================================
// FEATURED PRODUCTS
// =====================================================

$products = Product::where('is_active', true)
    ->where('stock_quantity', '>', 0)
    ->latest()
    ->take(8)
    ->get();
       // =====================================================
// DOCUMENT CENTRE CONTENT
// =====================================================

$documentCentreContent = [
    'badge' => $getHomepageContent(
        'document_centre',
        'badge',
        'Official Resources & Forms'   
    ),

    'heading' => $getHomepageContent(
        'document_centre',
        'heading',
        'Document Centre'
    ),

    'description' => $getHomepageContent(
        'document_centre',
        'description',
        'Find official forms and useful teacher resources. Open the source document, then request printing from Skillful Computers.'
    ),
];
   // =====================================================
        // ORDER place
        // =============================
    $placeOrderContent = [
    'heading' => $getHomepageContent(
        'place_order',
        'heading',
        'Place your order'
    ),

    'description' => $getHomepageContent(
        'place_order',
        'description',
        'Send your request directly to Skillful Computers. We will contact you to confirm availability, final pricing and delivery.'
    ),

    'security_note' => $getHomepageContent(
        'place_order',
        'security_note',
        'Your inquiry will be submitted securely. Our team will contact you to confirm availability, pricing and delivery.'
    ),

    'steps_heading' => $getHomepageContent(
        'place_order',
        'steps_heading',
        'How ordering works'
    ),

    'steps_description' => $getHomepageContent(
        'place_order',
        'steps_description',
        'Use the form to tell us what you need. Our team will review your request and get in touch to discuss the next steps.'
    ),

    'step_one_title' => $getHomepageContent('place_order', 'step_one_title', 'Choose an item or service'),
    'step_one_description' => $getHomepageContent('place_order', 'step_one_description', 'Select a service or tell us what you would like to order.'),

    'step_two_title' => $getHomepageContent('place_order', 'step_two_title', 'Enter your details'),
    'step_two_description' => $getHomepageContent('place_order', 'step_two_description', 'Include your phone number, quantity, delivery preference and instructions.'),

    'step_three_title' => $getHomepageContent('place_order', 'step_three_title', 'Receive a response'),
    'step_three_description' => $getHomepageContent('place_order', 'step_three_description', 'Our team will contact you to confirm your requirements and discuss pricing.'),
];

        // =====================================================
        // ADMIN-MANAGED WEBSITE FOOTER
        // =====================================================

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

        $footerContent = [

            // Business information
            'brand_name' => $getHomepageContent(
                'footer',
                'brand_name',
                'Skillful Computers & Modernizers'
            ),

            'brand_description' => $getHomepageContent(
                'footer',
                'brand_description',
                'Your One-Stop Digital & Print Solutions Centre — Matiliku Shopping Centre, Makueni County.'
            ),

            // M-PESA details
            'paybill' => $getHomepageContent(
                'footer',
                'paybill',
                '522533'
            ),

            'account_number' => $getHomepageContent(
                'footer',
                'account_number',
                '6022590'
            ),

            // Contact details
            'phone' => $getHomepageContent(
                'footer',
                'phone',
                '0723 331256'
            ),

            'phone_link' => preg_replace(
                '/[^0-9+]/',
                '',
                $getHomepageContent(
                    'footer',
                    'phone_link',
                    '+254723331256'
                )
            ),

            'email' => $getHomepageContent(
                'footer',
                'email',
                'skillfulcomputers@gmail.com'
            ),

            'location' => $getHomepageContent(
                'footer',
                'location',
                'Matiliku Shopping Centre, Makueni County, Kenya.'
            ),

            'whatsapp_number' => preg_replace(
                '/\D/',
                '',
                $getHomepageContent(
                    'footer',
                    'whatsapp_number',
                    '254723331256'
                )
            ),

            // Footer navigation
            'link_one_label' => $getHomepageContent(
                'footer',
                'link_one_label',
                'Featured Services'
            ),

            'link_one_url' => $sanitizeFooterLink(
                $getHomepageContent(
                    'footer',
                    'link_one_url',
                    '#featured-services'
                ),
                '#featured-services'
            ),

            'link_two_label' => $getHomepageContent(
                'footer',
                'link_two_label',
                'Service Categories'
            ),

            'link_two_url' => $sanitizeFooterLink(
                $getHomepageContent(
                    'footer',
                    'link_two_url',
                    '#curated-service-categories'
                ),
                '#curated-service-categories'
            ),

            'link_three_label' => $getHomepageContent(
                'footer',
                'link_three_label',
                'Contact Us'
            ),

            'link_three_url' => $sanitizeFooterLink(
                $getHomepageContent(
                    'footer',
                    'link_three_url',
                    '#contact'
                ),
                '#contact'
            ),

            // Staff portal
            'staff_portal_label' => $getHomepageContent(
                'footer',
                'staff_portal_label',
                'Staff Portal'
            ),

            // Always use the shared staff login page.
            'staff_portal_url' => route('login'),
        ];


        // =====================================================
        // DEFAULT SERVICE HIGHLIGHTS
        // =====================================================

        $defaultServiceHighlights = [
            [
                'title' => 'eCitizen Services',
                'description' => 'Guided portal assistance',
                'icon' => 'how_to_reg',
                'background' => 'bg-[#E8F0FE]',
                'color' => 'text-[#1D4ED8]',
            ],

            [
                'title' => 'Government Services',
                'description' => 'Government service assistance',
                'icon' => 'account_balance',
                'background' => 'bg-[#EEF2FF]',
                'color' => 'text-[#4338CA]',
            ],

            [
                'title' => 'Education Services',
                'description' => 'Education-related assistance',
                'icon' => 'school',
                'background' => 'bg-[#F0FDF4]',
                'color' => 'text-[#15803D]',
            ],

            [
                'title' => 'TSC Services',
                'description' => 'Teachers Service Commission support',
                'icon' => 'workspace_premium',
                'background' => 'bg-[#EFF6FF]',
                'color' => 'text-[#2563EB]',
            ],

            [
                'title' => 'Printing & Design',
                'description' => 'Printing, graphics & branding',
                'icon' => 'print',
                'background' => 'bg-[#FFF1E6]',
                'color' => 'text-[#9A3412]',
            ],
        ];


        // =====================================================
        // ADMIN-MANAGED SERVICE HIGHLIGHTS
        // =====================================================

        $highlightsJson = $getHomepageContent(
            'highlights',
            'items',
            json_encode($defaultServiceHighlights)
        );

        $decodedHighlights = json_decode($highlightsJson, true);

        $serviceHighlights = is_array($decodedHighlights)
            ? collect($decodedHighlights)
                ->filter(fn ($item) => is_array($item))
                ->map(fn ($item) => [
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? '',
                    'icon' => $item['icon'] ?? 'star',
                    'bg' => $item['background'] ?? $item['bg'] ?? 'bg-slate-100',
                    'color' => $item['color'] ?? 'text-slate-600',
                ])
                ->values()
                ->all()
            : collect($defaultServiceHighlights)
                ->map(fn ($item) => [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'icon' => $item['icon'],
                    'bg' => $item['background'],
                    'color' => $item['color'],
                ])
                ->all();


        // =====================================================
        // RETURN HOMEPAGE WITH ALL CONTENT
        // =====================================================
return view('welcome', compact(
    'slides',
    'products',
    'homepageServices',
    'homepageServiceCategories',
    'pageTitle',
    'serviceHighlights',
    'findServiceContent',
    'featuredCategoriesContent',
    'basicTrainingContent',
    'footerContent',
    'documents',
    'documentCentreContent',
    'placeOrderContent'
    
));
    }
}
