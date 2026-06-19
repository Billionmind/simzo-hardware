<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="h5 fw-bold mb-1">Category Details</h3>
        <p class="text-secondary mb-0">Set the category name, description, visibility, and sort position.</p>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="row g-4 admin-form-grid">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                    <div class="form-text">Use a short, customer-facing title that works well on storefront cards.</div>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Slug</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $category->slug) }}" placeholder="auto-generated if left blank">
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                    <div class="form-text">Keep it crisp so the simplified category list stays easy to scan.</div>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category image</label>
                    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">Square or transparent images work best in the refreshed cards.</div>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($category->image_path)
                        <div class="mt-3 admin-media-preview">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}">
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sort order</label>
                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $category->sort_order ?? 0) }}" required>
                    @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8 d-flex align-items-center">
                    <div class="form-check form-switch mt-4 admin-switch-card w-100">
                        <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" value="1" @checked(old('active', $category->active))>
                        <label class="form-check-label fw-semibold" for="active">Show this category on the website</label>
                        <div class="form-text mt-2">Turn this off to keep the category out of the storefront without deleting it.</div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-admin-primary">{{ $submitLabel }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-admin-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
