@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Content Management Dashboard')
@section('page-description', 'A clearer admin workspace for managing hardware categories, products, and pricing.')

@section('content')
    <div class="admin-hero-card mb-4">
        <div class="row g-4 align-items-end admin-hero-grid">
            <div class="col-xl-8">
                <p class="text-uppercase small fw-bold mb-2 text-info-emphasis">SIMZO control center</p>
                <h3 class="display-6 fw-bold mb-3">The admin portal now matches the simplified storefront.</h3>
                <p class="mb-0 text-white-50">Use this space to keep the reduced category structure sharp, push the right featured products, and update pricing without the clutter of the old catalog layout.</p>
            </div>
            <div class="col-xl-4">
                <div class="row g-3 admin-metrics-grid">
                    <div class="col-6">
                        <div class="admin-mini-stat">
                            <div class="small text-uppercase fw-bold text-white-50">Categories</div>
                            <div class="fs-2 fw-bold">{{ $categoryCount }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="admin-mini-stat">
                            <div class="small text-uppercase fw-bold text-white-50">Products</div>
                            <div class="fs-2 fw-bold">{{ $productCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="stat-icon"><i class="fa-solid fa-folder-tree"></i></div>
                <p class="text-secondary text-uppercase small fw-bold mb-2">Categories</p>
                <p class="stat-value">{{ $categoryCount }}</p>
                <p class="text-secondary mb-0">Organize product lines for cleaner storefront browsing.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="stat-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <p class="text-secondary text-uppercase small fw-bold mb-2">Products</p>
                <p class="stat-value">{{ $productCount }}</p>
                <p class="text-secondary mb-0">Total catalog items currently managed on the website.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                <p class="text-secondary text-uppercase small fw-bold mb-2">Featured Lines</p>
                <p class="stat-value">{{ $featuredCount }}</p>
                <p class="text-secondary mb-0">Promoted products pushed more heavily in sales content.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="stat-icon"><i class="fa-solid fa-dollar-sign"></i></div>
                <p class="text-secondary text-uppercase small fw-bold mb-2">Average Price</p>
                <p class="stat-value">${{ number_format($averagePrice, 2) }}</p>
                <p class="text-secondary mb-0">Useful for tracking premium catalog positioning.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="admin-card h-100">
                <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h3 class="h5 fw-bold mb-1">Catalog management</h3>
                        <p class="text-secondary mb-0">Keep categories and product pricing current for the sales team.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-admin-secondary">Add category</a>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-admin-primary">Add product</a>
                    </div>
                </div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded-4 p-4 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <p class="text-uppercase text-secondary small fw-bold mb-2">Category control</p>
                                        <h4 class="h5 fw-bold mb-2">Manage website category structure</h4>
                                    </div>
                                    <span class="badge-soft badge-soft-success">{{ $categoryCount }} total</span>
                                </div>
                                <p class="text-secondary">Create and update category lanes that drive product discovery and quote intent.</p>
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-admin-secondary mt-2">Open categories</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded-4 p-4 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <p class="text-uppercase text-secondary small fw-bold mb-2">Product control</p>
                                        <h4 class="h5 fw-bold mb-2">Manage pricing and product content</h4>
                                    </div>
                                    <span class="badge-soft badge-soft-success">{{ $productCount }} total</span>
                                </div>
                                <p class="text-secondary">Update SKUs, descriptions, pricing, featured flags, and visibility from one table.</p>
                                <a href="{{ route('admin.products.index') }}" class="btn btn-admin-primary mt-2">Open products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="admin-card h-100">
                <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h3 class="h5 fw-bold mb-1">Recent orders</h3>
                        <p class="text-secondary mb-0">New placed orders should be easy to spot and review.</p>
                    </div>
                    @if ($recentQuotations->isNotEmpty())
                        <a href="{{ route('admin.orders.show', $recentQuotations->first()) }}" class="btn btn-sm btn-admin-secondary">Open latest order</a>
                    @else
                        <span class="btn btn-sm btn-admin-secondary disabled">No orders yet</span>
                    @endif
                </div>
                <div class="admin-card-body">
                    @forelse ($recentQuotations as $quotation)
                        <div class="rounded-4 border p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="text-uppercase text-secondary small fw-bold mb-1">Order {{ $quotation->order_number ?: 'Pending' }}</div>
                                    <div class="fw-semibold">{{ $quotation->customer_name }}</div>
                                    <div class="text-secondary small">{{ $quotation->company ?: 'Direct customer' }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">${{ number_format((float) $quotation->total, 2) }}</div>
                                    <div class="text-secondary small">{{ $quotation->created_at->diffForHumans() }}</div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <span class="badge-soft badge-soft-success">{{ str($quotation->payment_method)->replace('_', ' ')->title() }}</span>
                                <span class="badge-soft {{ in_array($quotation->payment_status, ['paid'], true) ? 'badge-soft-success' : (in_array($quotation->payment_status, ['failed'], true) ? 'badge-soft-danger' : 'badge-soft-warning') }}">
                                    {{ str($quotation->payment_status)->replace('_', ' ')->title() }}
                                </span>
                                <span class="badge-soft badge-soft-muted">{{ ucfirst((string) $quotation->fulfillment_method) }}</span>
                            </div>

                            <div class="mt-3 small text-secondary">
                                <div>Reference: <strong>{{ $quotation->order_reference ?: $quotation->payment_reference ?: 'Not assigned' }}</strong></div>
                                @if ($quotation->proof_of_payment)
                                    <div class="mt-1">
                                        Proof:
                                        <a href="{{ Storage::disk('public')->url($quotation->proof_of_payment) }}" target="_blank" class="fw-semibold">View upload</a>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('admin.orders.show', $quotation) }}" class="btn btn-sm btn-admin-primary">View order</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">No orders yet. New placed orders will appear here automatically.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="h5 fw-bold mb-1">Recently added products</h3>
            <p class="text-secondary mb-0">A quick view of what is currently live in the catalog.</p>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentProducts as $product)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="text-secondary small">{{ $product->sku ?: 'No SKU assigned' }}</div>
                                </td>
                                <td>{{ $product->category?->name ?: 'Uncategorized' }}</td>
                                <td>${{ number_format((float) $product->price, 2) }}</td>
                                <td>
                                    @if ($product->active)
                                        <span class="badge-soft badge-soft-success">Live</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Hidden</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-admin-secondary">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-5">No products available yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
