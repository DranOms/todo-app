<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Work',
                'description' => 'Work-related tasks and projects',
            ],
            [
                'name' => 'Personal',
                'description' => 'Personal projects and goals',
            ],
            [
                'name' => 'Study',
                'description' => 'Educational and learning tasks',
            ],
            [
                'name' => 'Health',
                'description' => 'Health and fitness goals',
            ],
            [
                'name' => 'Others',
                'description' => 'Miscellaneous tasks',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
