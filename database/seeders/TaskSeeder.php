<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $categories = Category::all();

        $tasks = [
            [
                'title' => 'Complete project documentation',
                'description' => 'Write comprehensive documentation for the task management system',
                'category_id' => $categories->where('name', 'Work')->first()?->id,
                'due_date' => now()->addDays(3),
                'is_completed' => false,
            ],
            [
                'title' => 'Buy groceries',
                'description' => 'Milk, eggs, bread, vegetables, chicken',
                'category_id' => $categories->where('name', 'Personal')->first()?->id,
                'due_date' => now()->addDay(),
                'is_completed' => false,
            ],
            [
                'title' => 'Morning run',
                'description' => '5km run in the park',
                'category_id' => $categories->where('name', 'Health')->first()?->id,
                'due_date' => now()->addHours(6),
                'is_completed' => false,
            ],
            [
                'title' => 'Learn Laravel middleware',
                'description' => 'Study Laravel middleware implementation and create custom middleware',
                'category_id' => $categories->where('name', 'Study')->first()?->id,
                'due_date' => now()->addDays(7),
                'is_completed' => false,
            ],
            [
                'title' => 'Call dentist for appointment',
                'description' => 'Schedule next dental checkup',
                'category_id' => $categories->where('name', 'Personal')->first()?->id,
                'due_date' => now()->addDays(2),
                'is_completed' => true,
            ],
            [
                'title' => 'Code review for team',
                'description' => 'Review pull requests from team members',
                'category_id' => $categories->where('name', 'Work')->first()?->id,
                'due_date' => now()->addHours(2),
                'is_completed' => false,
            ],
        ];

        foreach ($tasks as $task) {
            $task['user_id'] = $user->id;
            Task::create($task);
        }
    }
}
