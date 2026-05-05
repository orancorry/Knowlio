<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {

        $categories = [
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'Coding and software development quizzes',
            ],
            [
                'name' => 'Databases',
                'slug' => 'databases',
                'description' => 'SQL, database design and data modelling quizzes',
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Frontend and backend web development quizzes',
            ],
            [
                'name' => 'Networking',
                'slug' => 'networking',
                'description' => 'Network and infrastructure quizzes',
            ],
            [
                'name' => 'Cyber Security',
                'slug' => 'cyber-security',
                'description' => 'Security and safe computing quizzes',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
