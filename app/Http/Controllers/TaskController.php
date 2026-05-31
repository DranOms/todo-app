<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Http\Requests\StoreTaskRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display tasks with filtering
     */
    public function index(Request $request): View
    {
        // Get filter parameters from query string
        $status = $request->query('status', 'all'); // all, pending, completed
        $categoryId = $request->query('category');
        $dueDate = $request->query('due_date');
        
        // Build base query
        $query = Task::with('category');
        
        // Apply status filter
        if ($status === 'pending') {
            $query->where('is_completed', false);
        } elseif ($status === 'completed') {
            $query->where('is_completed', true);
        }
        
        // Apply category filter
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        // Apply due date filter
        if ($dueDate) {
            $query->whereDate('due_date', $dueDate);
        }
        
        // Get all filtered tasks
        $tasks = $query->orderBy('is_completed', 'asc')
            ->orderBy('due_date', 'asc')
            ->get();
        
        // Separate into pending and completed for display
        $pendingTasks = $tasks->where('is_completed', false);
        $completedTasks = $tasks->where('is_completed', true);
        
        // Get all categories for filter dropdown
        $categories = Category::all();
        
        // Get active filters for view
        $activeFilters = [
            'status' => $status,
            'category' => $categoryId,
            'due_date' => $dueDate,
        ];

        return view('tasks.index', compact('pendingTasks', 'completedTasks', 'categories', 'activeFilters'));
    }

    /**
     * Show create task form
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a newly created task
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        // Validation happens automatically in StoreTaskRequest
        $validated = $request->validated();

        // Get first user (or create a default one)
        $user = \App\Models\User::first() ?? \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@todo-app.com',
            'password' => bcrypt('password'),
        ]);

        // Assign user
        $validated['user_id'] = $user->id;
        $validated['is_completed'] = false;

        // Create task using Eloquent ORM
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    /**
     * Show edit task form
     */
    public function edit(Task $task): View
    {
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the task
     */
    public function update(Task $task, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|min:3',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|integer|exists:categories,id',
            'due_date' => 'required|date|after_or_equal:today',
        ], [
            'title.required' => 'Title is required',
            'title.min' => 'Title must be at least 3 characters',
            'title.max' => 'Title cannot exceed 255 characters',
            'category_id.required' => 'Category is required',
            'category_id.exists' => 'Selected category does not exist',
            'due_date.required' => 'Due date is required',
            'due_date.date' => 'Due date must be a valid date',
            'due_date.after_or_equal' => 'Due date must be today or later',
        ]);

        $task->update($validated);
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    /**
     * Toggle task between pending and completed
     */
    public function toggleStatus(Task $task): RedirectResponse
    {
        // Toggle between pending (false) and completed (true)
        $newStatus = !$task->is_completed;
        $task->update(['is_completed' => $newStatus]);
        
        $statusMessage = $newStatus ? 'Task marked as completed' : 'Task marked as pending';

        return redirect()->back()->with('success', $statusMessage);
    }

    /**
     * Permanently delete task
     */
    public function destroy(Task $task): RedirectResponse
    {
        // Permanently delete the task using Eloquent ORM
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }
}
