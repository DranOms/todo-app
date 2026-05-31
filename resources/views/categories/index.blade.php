@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3"><i class="bi bi-folder2"></i> Categories</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Category
            </a>
        </div>
    </div>

    <x-alerts />

    @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th><i class="bi bi-tag"></i> Name</th>
                        <th>Description</th>
                        <th class="text-center">Tasks</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $category->name }}</span>
                            </td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $category->tasks_count ?? 0 }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> No categories found. <a href="{{ route('categories.create') }}" class="alert-link">Create one now</a>
        </div>
    @endif
</div>
@endsection
