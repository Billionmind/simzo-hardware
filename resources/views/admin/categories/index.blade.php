@extends('layouts.admin')

@section('title', 'Product Categories')
@section('page-title', 'Product Categories')
@section('page-description', 'Create, edit, and remove the category structure used across the storefront.')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="h5 fw-bold mb-1">Category Management</h3>
                <p class="text-secondary mb-0">Keep the website organized with clear plumbing, electrical, and granite groupings.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-admin-primary">Add category</a>
        </div>
        <div class="admin-table-toolbar">
            <p class="admin-toolbar-note mb-0">The storefront has been simplified, so each category should earn its place and clearly represent a real shopping lane.</p>
            <span class="badge-soft badge-soft-success">{{ $categories->total() }} total</span>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Image</th>
                            <th class="ps-4">Name</th>
                            <th>Slug</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="ps-4">
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="admin-thumb">
                                </td>
                                <td class="ps-4">
                                    <div class="admin-row-title">{{ $category->name }}</div>
                                    <div class="admin-row-meta">{{ \Illuminate\Support\Str::limit($category->description, 70) ?: 'No description added' }}</div>
                                </td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td>{{ $category->products_count }}</td>
                                <td>
                                    @if ($category->active)
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Hidden</span>
                                    @endif
                                </td>
                                <td>{{ $category->sort_order }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-admin-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="admin-empty-state">
                                        <div class="admin-empty-state-icon"><i class="fa-solid fa-folder-tree"></i></div>
                                        <h4 class="h5 fw-bold text-dark">No categories yet</h4>
                                        <p class="mb-0">Create your first category to shape the new storefront structure.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
@endsection
