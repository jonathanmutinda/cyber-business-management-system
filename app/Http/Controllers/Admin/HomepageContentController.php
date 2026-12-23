<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomepageContentController extends Controller
{
    /**
     * Homepage content sections available for management.
     */
    private function contentDefinitions(): array
    {
        return [
            'highlights' => [
                'label' => 'Animated Service Highlights',
                'fields' => [
                    'items' => [
                        'label' => 'Service Highlight Items (JSON)',
                        'default' => json_encode([
                            [
                                'title' => 'eCitizen Services',
                                'description' => 'Guided portal assistance',
                                'icon' => 'account_balance',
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
                        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                        'type' => 'textarea',
                    ],
                ],
            ],

            'find_service' => [
                'label' => 'Find a Service Introduction',
                'fields' => [
                    'label' => [
                        'label' => 'Section Label',
                        'default' => 'Find a Service',
                        'type' => 'text',
                    ],
                    'heading' => [
                        'label' => 'Section Heading',
                        'default' => 'Need something done? Start here.',
                        'type' => 'text',
                    ],
                    'description' => [
                        'label' => 'Section Description',
                        'default' => 'Choose a category, explore our available services and find the right solution for your needs.',
                        'type' => 'textarea',
                    ],
                ],
            ],

            'featured_categories' => [
                'label' => 'Featured Service Categories Introduction',
                'fields' => [
                    'label' => [
                        'label' => 'Section Label',
                        'default' => 'EXPLORE OUR SERVICE CATEGORIES',
                        'type' => 'text',
                    ],
                    'heading' => [
                        'label' => 'Section Heading',
                        'default' => 'Featured Service Categories',
                        'type' => 'text',
                    ],
                    'description' => [
                        'label' => 'Section Description',
                        'default' => 'Explore selected services from our government, education and other online service categories.',
                        'type' => 'textarea',
                    ],
                ],
            ],

            'basic_training' => [
                'label' => 'Basic Computer Training Banner',
                'fields' => [
                    'label' => [
                        'label' => 'Small Section Label',
                        'default' => 'Build Practical Skills',
                        'type' => 'text',
                    ],
                    'heading' => [
                        'label' => 'Main Heading',
                        'default' => 'Basic Computer Training',
                        'type' => 'text',
                    ],
                    'description' => [
                        'label' => 'Banner Description',
                        'default' => 'Practical, patient lessons for beginners and anyone who wants to improve everyday computer skills.',
                        'type' => 'textarea',
                    ],
                    'topics' => [
                        'label' => 'Course Topics (One topic per line)',
                        'default' => "Computer Basics\nMicrosoft Word\nMicrosoft Excel\nPowerPoint\nInternet & Email\nTyping Skills",
                        'type' => 'textarea',
                    ],
                    'enquiry_heading' => [
                        'label' => 'Enquiry Card Heading',
                        'default' => 'Interested in joining?',
                        'type' => 'text',
                    ],
                    'enquiry_description' => [
                        'label' => 'Enquiry Card Description',
                        'default' => 'Contact us to confirm the next intake, class schedule, duration and fees.',
                        'type' => 'textarea',
                    ],
                    'button_label' => [
                        'label' => 'Button Text',
                        'default' => 'Enquire / Register',
                        'type' => 'text',
                    ],
                    'button_link' => [
                        'label' => 'Button Destination',
                        'default' => '#contact',
                        'type' => 'text',
                    ],
                ],
            ],
            /*
|--------------------------------------------------------------------------
| Document Centre Content
|--------------------------------------------------------------------------
*/

'document_centre' => [
    'label' => 'Document Centre Introduction',
    'fields' => [
        'badge' => [
            'label' => 'Section Badge',
            'default' => 'Official Resources & Forms',
            'type' => 'text',
        ],

        'heading' => [
            'label' => 'Section Heading',
            'default' => 'Document Centre',
            'type' => 'text',
        ],

        'description' => [
            'label' => 'Section Description',
            'default' => 'Find official forms and useful teacher resources. Open the source document, then request printing from Skillful Computers.',
            'type' => 'textarea',
        ],
    ],
],

/*
            |--------------------------------------------------------------------------
            | Inquiry
            |--------------------------------------------------------------------------
            */
           
/*
|--------------------------------------------------------------------------
| Place Your Order / Online Inquiry Content
|--------------------------------------------------------------------------
*/
'place_order' => [
    'label' => 'Place Your Order Introduction',
    'fields' => [
        'heading' => [
            'label' => 'Section Heading',
            'default' => 'Place your order',
            'type' => 'text',
        ],

        'description' => [
            'label' => 'Section Description',
            'default' => 'Send your request directly to Skillful Computers. We will contact you to confirm availability, final pricing and delivery.',
            'type' => 'textarea',
        ],

        'security_note' => [
            'label' => 'Inquiry Security Message',
            'default' => 'Your inquiry will be submitted securely. Our team will contact you to confirm availability, pricing and delivery.',
            'type' => 'textarea',
        ],

        'steps_heading' => [
            'label' => 'How Ordering Works Heading',
            'default' => 'How ordering works',
            'type' => 'text',
        ],

        'steps_description' => [
            'label' => 'How Ordering Works Introduction',
            'default' => 'Use the form to tell us what you need. Our team will review your request and get in touch to discuss the next steps.',
            'type' => 'textarea',
        ],

        'step_one_title' => [
            'label' => 'Step 1 Heading',
            'default' => 'Choose an item or service',
            'type' => 'text',
        ],

        'step_one_description' => [
            'label' => 'Step 1 Description',
            'default' => 'Select a service or tell us what you would like to order.',
            'type' => 'textarea',
        ],

        'step_two_title' => [
            'label' => 'Step 2 Heading',
            'default' => 'Enter your details',
            'type' => 'text',
        ],

        'step_two_description' => [
            'label' => 'Step 2 Description',
            'default' => 'Include your phone number, quantity, delivery preference and instructions.',
            'type' => 'textarea',
        ],

        'step_three_title' => [
            'label' => 'Step 3 Heading',
            'default' => 'Receive a response',
            'type' => 'text',
        ],

        'step_three_description' => [
            'label' => 'Step 3 Description',
            'default' => 'Our team will contact you to confirm your requirements and discuss pricing.',
            'type' => 'textarea',
        ],
    ],
],

            /*
            |--------------------------------------------------------------------------
            | Footer Content
            |--------------------------------------------------------------------------
            */

            'footer' => [
                'label' => 'Website Footer',
                'fields' => [

                    // Brand information
                    'brand_name' => [
                        'label' => 'Business Name',
                        'default' => 'Skillful Computers & Modernizers',
                        'type' => 'text',
                    ],
                    'brand_description' => [
                        'label' => 'Business Description',
                        'default' => 'Your One-Stop Digital & Print Solutions Centre — Matiliku Shopping Centre, Makueni County.',
                        'type' => 'textarea',
                    ],

                    // M-PESA payment details
                    'paybill' => [
                        'label' => 'M-PESA Paybill Number',
                        'default' => '522533',
                        'type' => 'text',
                    ],
                    'account_number' => [
                        'label' => 'M-PESA Account Number',
                        'default' => '6022590',
                        'type' => 'text',
                    ],

                    // Contact information
                    'phone' => [
                        'label' => 'Display Phone Number',
                        'default' => '0723 331256',
                        'type' => 'text',
                    ],
                    'phone_link' => [
                        'label' => 'Phone Link (International Format)',
                        'default' => '+254723331256',
                        'type' => 'text',
                    ],
                    'email' => [
                        'label' => 'Email Address',
                        'default' => 'skillfulcomputers@gmail.com',
                        'type' => 'text',
                    ],
                    'location' => [
                        'label' => 'Business Location',
                        'default' => 'Matiliku Shopping Centre, Makueni County, Kenya.',
                        'type' => 'text',
                    ],
                    'whatsapp_number' => [
                        'label' => 'WhatsApp Number (International Format)',
                        'default' => '254723331256',
                        'type' => 'text',
                    ],

                    // Footer navigation
                    'link_one_label' => [
                        'label' => 'First Footer Link Label',
                        'default' => 'Featured Services',
                        'type' => 'text',
                    ],
                    'link_one_url' => [
                        'label' => 'First Footer Link Destination',
                        'default' => '#featured-services',
                        'type' => 'text',
                    ],
                    'link_two_label' => [
                        'label' => 'Second Footer Link Label',
                        'default' => 'Service Categories',
                        'type' => 'text',
                    ],
                    'link_two_url' => [
                        'label' => 'Second Footer Link Destination',
                        'default' => '#curated-service-categories',
                        'type' => 'text',
                    ],
                    'link_three_label' => [
                        'label' => 'Third Footer Link Label',
                        'default' => 'Contact Us',
                        'type' => 'text',
                    ],
                    'link_three_url' => [
                        'label' => 'Third Footer Link Destination',
                        'default' => '#contact',
                        'type' => 'text',
                    ],

                    // Staff portal
                    'staff_portal_label' => [
                        'label' => 'Staff Portal Link Text',
                        'default' => 'Staff Portal',
                        'type' => 'text',
                    ],
                ],
            ],

            'general' => [
                'label' => 'General Homepage Text',
                'fields' => [
                    'page_title' => [
                        'label' => 'Browser Page Title',
                        'default' => 'Skillful Computers | Matiliku, Makueni',
                        'type' => 'text',
                    ],
                ],
            ],
        ];
    }

    /**
     * Display the homepage content management page.
     */
    public function index()
    {
        $definitions = $this->contentDefinitions();

        foreach ($definitions as $section => $data) {
            foreach ($data['fields'] as $key => $field) {
                HomepageContent::firstOrCreate(
                    [
                        'section' => $section,
                        'content_key' => $key,
                    ],
                    [
                        'label' => $field['label'],
                        'content_value' => $field['default'],
                        'content_type' => $field['type'],
                        'sort_order' => 0,
                        'is_active' => true,
                    ]
                );
            }
        }

        $contents = HomepageContent::all()
            ->keyBy(fn ($item) => $item->section . '.' . $item->content_key);

        return view('admin.website.homepage-content', compact(
            'definitions',
            'contents'
        ));
    }

    /**
     * Save homepage content.
     */
    public function update(Request $request)
    {
        $definitions = $this->contentDefinitions();

        $rules = [];

        foreach ($definitions as $section => $data) {
            foreach ($data['fields'] as $key => $field) {
                $rules["content.{$section}.{$key}"] = [
                    'nullable',
                    'string',
                    'max:10000',
                ];
            }
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $definitions) {
            foreach ($definitions as $section => $data) {
                foreach ($data['fields'] as $key => $field) {
                    $value = data_get(
                        $validated,
                        "content.{$section}.{$key}",
                        ''
                    );

                    HomepageContent::updateOrCreate(
                        [
                            'section' => $section,
                            'content_key' => $key,
                        ],
                        [
                            'label' => $field['label'],
                            'content_value' => $value,
                            'content_type' => $field['type'],
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('admin.website.homepage-content')
            ->with('success', 'Homepage content updated successfully.');
    }
}
