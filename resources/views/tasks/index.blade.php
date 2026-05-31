@extends('layouts.app')

@section('title', 'Tasks Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <h1>Task Management Dashboard</h1>
            <p>Manage and organize your tasks efficiently</p>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle"></i> Create New Task
        </a>
    </div>

    <!-- Alerts -->
    <x-alerts />

    <!-- Filter Section -->
    <div class="filter-card">
        <h5><i class="bi bi-funnel"></i> Filter Tasks</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="status" class="form-label"><i class="bi bi-check-circle"></i> Status</label>
                <select class="form-select" id="status" name="status" onchange="applyFilters()">
                    <option value="" {{ $activeFilters['status'] === 'all' ? 'selected' : '' }}>All Tasks</option>
                    <option value="pending" {{ $activeFilters['status'] === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $activeFilters['status'] === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="category" class="form-label"><i class="bi bi-tags"></i> Category</label>
                <select class="form-select" id="category" name="category" onchange="applyFilters()">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $activeFilters['category'] == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="due_date" class="form-label"><i class="bi bi-calendar-event"></i> Due Date</label>
                <input type="date" class="form-control" id="due_date" name="due_date" value="{{ $activeFilters['due_date'] }}" onchange="applyFilters()">
            </div>
        </div>

        <div class="row g-2 mt-2">
            <div class="col-auto">
                <button class="btn btn-primary btn-sm" onclick="applyFilters()"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary btn-sm" onclick="clearFilters()"><i class="bi bi-arrow-clockwise"></i> Reset</button>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-container">
        <div class="stat-card total">
            <div class="stat-icon">
                <i class="bi bi-list-check"></i>
            </div>
            <div class="stat-content">
                <h3>Total Tasks</h3>
                <p class="number">{{ $pendingTasks->count() + $completedTasks->count() }}</p>
            </div>
        </div>

        <div class="stat-card pending">
            <div class="stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-content">
                <h3>Pending Tasks</h3>
                <p class="number">{{ $pendingTasks->count() }}</p>
            </div>
        </div>

        <div class="stat-card completed">
            <div class="stat-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stat-content">
                <h3>Completed Tasks</h3>
                <p class="number">{{ $completedTasks->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Pending Tasks Section -->
    <div class="section-title">
        <i class="bi bi-hourglass-split" style="color: var(--warning); background: var(--warning-light);"></i>
        <h2>Pending Tasks</h2>
    </div>

    @if($pendingTasks->count() > 0)
        <div class="task-grid">
            @foreach($pendingTasks as $task)
                <div class="task-card">
                    <h5 class="task-card-title">{{ $task->title }}</h5>
                    
                    @if($task->description)
                        <p class="task-card-description">{{ Str::limit($task->description, 100) }}</p>
                    @endif

                    <div class="task-card-meta">
                        @if($task->category)
                            <span class="task-badge badge-category"><i class="bi bi-tag"></i> {{ $task->category->name }}</span>
                        @endif
                        <span class="task-badge badge-pending"><i class="bi bi-hourglass"></i> Pending</span>
                    </div>

                    @if($task->due_date)
                        <div class="task-due-date">
                            <i class="bi bi-calendar-event"></i>
                            <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                            <small>({{ $task->due_date->diffForHumans() }})</small>
                        </div>
                    @endif

                    <div class="task-actions">
                        <form action="{{ route('tasks.toggleStatus', $task->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-check-circle"></i> Complete</button>
                        </form>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-primary btn-sm" style="flex: 0.8;"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="flex: 0.8;" onsubmit="return confirm('Delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-check-circle"></i>
            <p><strong>No pending tasks!</strong> Great job!</p>
        </div>
    @endif

    <!-- Completed Tasks Section -->
    <div class="section-title" style="margin-top: 3rem;">
        <i class="bi bi-check-circle-fill" style="color: var(--success); background: var(--success-light);"></i>
        <h2>Completed Tasks</h2>
    </div>

    @if($completedTasks->count() > 0)
        <div class="task-grid">
            @foreach($completedTasks as $task)
                <div class="task-card completed">
                    <h5 class="task-card-title">{{ $task->title }}</h5>
                    
                    @if($task->description)
                        <p class="task-card-description">{{ Str::limit($task->description, 100) }}</p>
                    @endif

                    <div class="task-card-meta">
                        @if($task->category)
                            <span class="task-badge badge-category"><i class="bi bi-tag"></i> {{ $task->category->name }}</span>
                        @endif
                        <span class="task-badge badge-completed"><i class="bi bi-check-circle"></i> Completed</span>
                    </div>

                    @if($task->due_date)
                        <div class="task-due-date">
                            <i class="bi bi-calendar-event"></i>
                            <strong>{{ $task->due_date->format('M d, Y') }}</strong>
                        </div>
                    @endif

                    <div class="task-actions">
                        <form action="{{ route('tasks.toggleStatus', $task->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-arrow-counterclockwise"></i> Undo</button>
                        </form>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-primary btn-sm" style="flex: 0.8;"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="flex: 0.8;" onsubmit="return confirm('Delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>No completed tasks yet. Complete some tasks to see them here!</p>
        </div>
    @endif
</div>

<script>
function applyFilters() {
    const status = document.getElementById('status').value || 'all';
    const category = document.getElementById('category').value;
    const dueDate = document.getElementById('due_date').value;

    let url = new URL(window.location);
    
    if (status && status !== 'all') {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }

    if (category) {
        url.searchParams.set('category', category);
    } else {
        url.searchParams.delete('category');
    }

    if (dueDate) {
        url.searchParams.set('due_date', dueDate);
    } else {
        url.searchParams.delete('due_date');
    }

    window.location = url.toString();
}

function clearFilters() {
    window.location = '{{ route("tasks.index") }}';
}
</script>
@endsection
