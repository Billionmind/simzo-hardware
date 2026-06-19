@extends('layouts.admin')

@section('title', 'Products & Prices')
@section('page-title', 'Products & Prices')
@section('page-description', 'Manage product content, pricing, featured status, and storefront visibility.')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="h5 fw-bold mb-1">Product Management</h3>
                <p class="text-secondary mb-0">Add, edit, and remove catalog items with full pricing control.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-admin-primary">Add product</a>
        </div>
        <div class="admin-table-toolbar">
            <p class="admin-toolbar-note mb-0">Products now carry more of the storefront experience, so strong titles, images, and featured choices matter even more.</p>
            <span class="badge-soft badge-soft-success">{{ $products->total() }} items</span>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Image</th>
                            <th class="ps-4">Product</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="ps-4">
                                    <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="admin-thumb">
                                </td>
                                <td class="ps-4">
                                    <div class="admin-row-title">{{ $product->name }}</div>
                                    <div class="admin-row-meta">{{ $product->sku ?: 'No SKU assigned' }}</div>
                                </td>
                                <td>{{ $product->category?->name ?: 'Uncategorized' }}</td>
                                <td>{{ $product->brand?->name ?: 'No brand' }}</td>
                                <td>${{ number_format((float) $product->price, 2) }}</td>
                                <td>
                                    @if ($product->is_featured)
                                        <span class="badge-soft badge-soft-success">Featured</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Standard</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($product->active)
                                        <span class="badge-soft badge-soft-success">Live</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Hidden</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-admin-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="admin-empty-state">
                                        <div class="admin-empty-state-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                                        <h4 class="h5 fw-bold text-dark">No products yet</h4>
                                        <p class="mb-0">Add products to bring the streamlined categories to life on the website.</p>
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
        {{ $products->links() }}
    </div>
@endsection
