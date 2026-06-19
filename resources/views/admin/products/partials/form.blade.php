<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="row g-4 admin-form-grid">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    <div class="form-text">Lead with the clearest sellable name because cards and filters now do more of the work.</div>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption->id }}" @selected(old('category_id', $product->category_id) == $categoryOption->id)>{{ $categoryOption->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Slug</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $product->slug) }}" placeholder="auto-generated if left blank">
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">SKU</label>
                    <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}">
                    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Price</label>
                    <input type="number" step="0.01" min="0" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                    <div class="form-text">Use the public-facing price you want shoppers to compare quickly.</div>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Short description</label>
                    <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror" style="min-height: 110px;">{{ old('short_description', $product->short_description) }}</textarea>
                    <div class="form-text">Best for quick benefit-driven copy on cards and previews.</div>
                    @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Full description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product image</label>
                    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">Clean cutout or well-lit product images will look strongest in the refreshed storefront.</div>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($product->image_path)
                        <div class="mt-3 admin-media-preview">
                            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}">
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sort order</label>
                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $product->sort_order ?? 0) }}" required>
                    @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check form-switch mt-4 admin-switch-card w-100">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                        <label class="form-check-label fw-semibold" for="is_featured">Feature this product</label>
                        <div class="form-text mt-2">Featured products get stronger visual emphasis across the storefront.</div>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check form-switch mt-4 admin-switch-card w-100">
                        <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" value="1" @checked(old('active', $product->active))>
                        <label class="form-check-label fw-semibold" for="active">Show this product on the website</label>
                        <div class="form-text mt-2">Switch this off if the product should remain in admin but not appear publicly.</div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-admin-primary">{{ $submitLabel }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-admin-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
