<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest technology news, gadgets, and innovations',
            ],
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'Coding tutorials, languages, and development practices',
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Frontend and backend web development technologies',
            ],
            [
                'name' => 'Mobile Development',
                'slug' => 'mobile-development',
                'description' => 'iOS and Android mobile app development',
            ],
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'description' => 'Machine learning, AI, and data analysis',
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
                'description' => 'Deployment, infrastructure, and automation',
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'UI/UX design and user experience principles',
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Entrepreneurship, marketing, and business strategy',
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Travel, food, and personal development',
            ],
            [
                'name' => 'Health & Fitness',
                'slug' => 'health-fitness',
                'description' => 'Wellness, exercise, and healthy living',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $this->command->info('✅ Categories seeded successfully!');
    }
}
