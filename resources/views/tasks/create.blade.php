@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <!-- Card Header -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h1 class="h4 mb-0">
                        <i class="bi bi-plus-circle"></i> Create New Task
                    </h1>
                </div>

                <div class="card-body p-4">
                    <!-- Flash Alerts Component -->
                    <x-alerts />

                    <!-- Form -->
                    <form action="{{ route('tasks.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Title Field -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="bi bi-type"></i> Task Title
                                <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                id="title" 
                                name="title" 
                                placeholder="Enter task title (e.g., Complete project proposal)"
                                value="{{ old('title') }}"
                                required
                                maxlength="255"
                            >
                            <small class="form-text text-muted d-block mt-1">
                                <i class="bi bi-info-circle"></i> Minimum 3 characters, maximum 255 characters
                            </small>
                            @error('title')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Description Field -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">
                                <i class="bi bi-file-text"></i> Description
                                <span class="text-muted">(Optional)</span>
                            </label>
                            <textarea 
                                class="form-control @error('description') is-invalid @enderror" 
                                id="description" 
                                name="description" 
                                rows="5" 
                                placeholder="Add detailed description for your task..."
                                maxlength="1000"
                            >{{ old('description') }}</textarea>
                            <small class="form-text text-muted d-block mt-1">
                                <i class="bi bi-info-circle"></i> Maximum 1000 characters
                            </small>
                            @error('description')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Category Field -->
                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold">
                                <i class="bi bi-tag"></i> Category
                                <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-select form-select-lg @error('category_id') is-invalid @enderror" 
                                id="category_id" 
                                name="category_id"
                                required
                            >
                                <option value="" selected disabled>-- Select a category --</option>
                                @forelse($categories as $category)
                                    <option 
                                        value="{{ $category->id }}" 
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @empty
                                    <option disabled>No categories available</option>
                                @endforelse
                            </select>
                            <small class="form-text text-muted d-block mt-1">
                                <i class="bi bi-info-circle"></i> Choose a category to organize your task
                            </small>
                            @error('category_id')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Due Date Field -->
                        <div class="mb-4">
                            <label for="due_date" class="form-label fw-bold">
                                <i class="bi bi-calendar-event"></i> Due Date
                                <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control form-control-lg @error('due_date') is-invalid @enderror" 
                                id="due_date" 
                                name="due_date"
                                value="{{ old('due_date') }}"
                                required
                                min="{{ now()->toDateString() }}"
                            >
                            <small class="form-text text-muted d-block mt-1">
                                <i class="bi bi-info-circle"></i> Must be today or a future date
                            </small>
                            @error('due_date')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="d-grid gap-2 d-sm-flex">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> Create Task
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Card Footer -->
                <div class="card-footer bg-light border-top">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i>
                        <strong>Required fields</strong> are marked with <span class="text-danger">*</span>
                    </small>
                </div>
            </div>

            <!-- Help Section -->
            <div class="alert alert-info mt-4 border-0 shadow-sm">
                <div class="d-flex align-items-start">
                    <i class="bi bi-lightbulb me-3 mt-1" style="font-size: 1.25rem;"></i>
                    <div>
                        <strong>Tips:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Be descriptive with your task title</li>
                            <li>Use categories to organize your tasks</li>
                            <li>Set realistic due dates</li>
                            <li>Add details in the description for clarity</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control, .form-select {
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545;
    }

    .form-control.is-invalid:focus, .form-select.is-invalid:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25rem;
    }

    .form-label {
        margin-bottom: 0.5rem;
        color: #212529;
    }

    .card {
        border-radius: 0.5rem;
    }

    .card-header {
        border-radius: 0.5rem 0.5rem 0 0;
    }
</style>
@endsection
