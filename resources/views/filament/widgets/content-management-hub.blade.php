<div class="pmx-cms-dashboard">
    <section class="pmx-cms-hero">
        <div class="pmx-cms-browserbar">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="pmx-cms-hero-grid">
            <div>
                <p class="pmx-cms-eyebrow">Website admin</p>
                <h2 class="pmx-cms-title">Manage the website content and product catalog from one place.</h2>
                <p class="pmx-cms-copy">Use this workspace to edit public website copy, contact details, categories, products, promotions, testimonials, and incoming customer orders without guessing where anything lives.</p>
            </div>
            <div class="pmx-cms-pillbar">
                <a href="{{ $settingsIndexUrl }}" class="pmx-cms-pill pmx-cms-pill-primary">Open Site Settings</a>
                <a href="{{ $categoryCreateUrl }}" class="pmx-cms-pill pmx-cms-pill-primary">Add Category</a>
                <a href="{{ $productCreateUrl }}" class="pmx-cms-pill">Add Product</a>
            </div>
        </div>
    </section>

    <section class="pmx-cms-stats">
        <article class="pmx-cms-stat">
            <div class="pmx-cms-stat-icon pmx-cms-stat-icon-yellow"></div>
            <div>
                <p class="pmx-cms-stat-label">Product Categories</p>
                <p class="pmx-cms-stat-value">{{ number_format($categoriesCount) }}</p>
                <p class="pmx-cms-stat-note">Structure used across the website</p>
            </div>
        </article>
        <article class="pmx-cms-stat">
            <div class="pmx-cms-stat-icon pmx-cms-stat-icon-pink"></div>
            <div>
                <p class="pmx-cms-stat-label">Catalog Products</p>
                <p class="pmx-cms-stat-value">{{ number_format($productsCount) }}</p>
                <p class="pmx-cms-stat-note">Live products available for editing</p>
            </div>
        </article>
        <article class="pmx-cms-stat">
            <div class="pmx-cms-stat-icon pmx-cms-stat-icon-green"></div>
            <div>
                <p class="pmx-cms-stat-label">Featured Products</p>
                <p class="pmx-cms-stat-value">{{ number_format($featuredCount) }}</p>
                <p class="pmx-cms-stat-note">Hero products promoted on the site</p>
            </div>
        </article>
        <article class="pmx-cms-stat">
            <div class="pmx-cms-stat-icon pmx-cms-stat-icon-blue"></div>
            <div>
                <p class="pmx-cms-stat-label">Site Settings</p>
                <p class="pmx-cms-stat-value">{{ number_format($settingsCount) }}</p>
                <p class="pmx-cms-stat-note">Global website content record</p>
            </div>
        </article>
    </section>

    <section class="pmx-cms-panels">
        <article class="pmx-cms-panel pmx-cms-panel-chart">
            <div class="pmx-cms-panel-head">
                <div>
                    <p class="pmx-cms-panel-eyebrow">Catalog activity</p>
                    <h3>Product management</h3>
                </div>
                <a href="{{ $productIndexUrl }}" class="pmx-cms-panel-link">View all</a>
            </div>

            <div class="pmx-cms-chart-row">
                <div class="pmx-cms-chart-copy">
                    <p class="pmx-cms-chart-label">Products in catalog</p>
                    <p class="pmx-cms-chart-value">{{ number_format($productsCount) }}</p>
                    <p class="pmx-cms-chart-note">Manage names, categories, descriptions, featured status, and product prices.</p>
                </div>
                <div class="pmx-cms-line-chart" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>

            <div class="pmx-cms-progress-group">
                <div class="pmx-cms-progress-item">
                    <div class="pmx-cms-progress-copy">
                        <span>Brands connected</span>
                        <strong>{{ number_format($brandsCount) }}</strong>
                    </div>
                    <div class="pmx-cms-progress-bar"><span style="width: 72%"></span></div>
                </div>
                <div class="pmx-cms-progress-item">
                    <div class="pmx-cms-progress-copy">
                        <span>Featured coverage</span>
                        <strong>{{ number_format($featuredCount) }}</strong>
                    </div>
                    <div class="pmx-cms-progress-bar"><span style="width: 58%"></span></div>
                </div>
            </div>
        </article>

        <article class="pmx-cms-panel pmx-cms-panel-timeline">
            <div class="pmx-cms-panel-head">
                <div>
                    <p class="pmx-cms-panel-eyebrow">Management actions</p>
                    <h3>Content operations</h3>
                </div>
            </div>

            <div class="pmx-cms-timeline">
                <div class="pmx-cms-timeline-item">
                    <span class="pmx-cms-timeline-dot pmx-cms-dot-green"></span>
                    <div>
                        <strong>Manage global website content</strong>
                        <p>Edit homepage messaging, footer copy, about page text, contact details, and WhatsApp support data.</p>
                        <div class="pmx-cms-actions">
                            <a href="{{ $settingsIndexUrl }}" class="pmx-cms-action-link pmx-cms-action-link-solid">Open site settings</a>
                        </div>
                    </div>
                </div>

                <div class="pmx-cms-timeline-item">
                    <span class="pmx-cms-timeline-dot pmx-cms-dot-green"></span>
                    <div>
                        <strong>Manage product categories</strong>
                        <p>Organize catalog sections, rename categories, and remove old structures.</p>
                        <div class="pmx-cms-actions">
                            <a href="{{ $categoryIndexUrl }}" class="pmx-cms-action-link">Open categories</a>
                            <a href="{{ $categoryCreateUrl }}" class="pmx-cms-action-link pmx-cms-action-link-solid">Add category</a>
                        </div>
                    </div>
                </div>

                <div class="pmx-cms-timeline-item">
                    <span class="pmx-cms-timeline-dot pmx-cms-dot-blue"></span>
                    <div>
                        <strong>Manage products and prices</strong>
                        <p>Edit product details, update pricing, and delete items no longer needed.</p>
                        <div class="pmx-cms-actions">
                            <a href="{{ $productIndexUrl }}" class="pmx-cms-action-link">Open products</a>
                            <a href="{{ $productCreateUrl }}" class="pmx-cms-action-link pmx-cms-action-link-solid">Add product</a>
                        </div>
                    </div>
                </div>

                <div class="pmx-cms-timeline-item">
                    <span class="pmx-cms-timeline-dot pmx-cms-dot-pink"></span>
                    <div>
                        <strong>Manage supplier brands</strong>
                        <p>Keep manufacturer and supplier options ready for assigning products.</p>
                        <div class="pmx-cms-actions">
                            <a href="{{ $brandIndexUrl }}" class="pmx-cms-action-link">Open brands</a>
                        </div>
                    </div>
                </div>

                <div class="pmx-cms-timeline-item">
                    <span class="pmx-cms-timeline-dot pmx-cms-dot-yellow"></span>
                    <div>
                        <strong>Monitor incoming quotations</strong>
                        <p>{{ number_format($quotationCount) }} total quote requests currently stored in the admin portal.</p>
                    </div>
                </div>
            </div>
        </article>
    </section>
</div>
