<?php

namespace Database\Seeders;

use App\Models\HomepageServiceCategory;
use Illuminate\Database\Seeder;

class HomepageServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'title' => 'Government Services',
                'description' => 'Access essential government services and online applications conveniently.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Education Services',
                'description' => 'Explore educational services, applications and academic support.',
                'sort_order' => 2,
            ],
            [
                'title' => 'TSC Services',
                'description' => 'Access Teachers Service Commission services and teacher-related applications.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Other Online Services',
                'description' => 'Discover additional online services available through Skillful Computers.',
                'sort_order' => 4,
            ],
        ];

        foreach ($categories as $category) {
            HomepageServiceCategory::firstOrCreate(
                ['title' => $category['title']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
