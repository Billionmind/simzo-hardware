<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createOrUpdateBrandsTable();
        $this->createOrUpdateCategoriesTable();
        $this->createOrUpdateProductsTable();
        $this->createOrUpdatePromotionsTable();
        $this->createOrUpdateBannersTable();
        $this->createOrUpdateTestimonialsTable();
        $this->createOrUpdateBlogPostsTable();
        $this->createOrUpdateQuotationsTable();
        $this->createOrUpdateQuotationItemsTable();
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('brands');
    }

    protected function createOrUpdateBrandsTable(): void
    {
        if (! Schema::hasTable('brands')) {
            Schema::create('brands', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('website')->nullable();
                $table->text('description')->nullable();
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('brands', function (Blueprint $table) {
            if (! Schema::hasColumn('brands', 'name')) {
                $table->string('name')->default('SIMZO Brand');
            }
            if (! Schema::hasColumn('brands', 'slug')) {
                $table->string('slug')->nullable();
            }
            if (! Schema::hasColumn('brands', 'website')) {
                $table->string('website')->nullable();
            }
            if (! Schema::hasColumn('brands', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('brands', 'active')) {
                $table->boolean('active')->default(true);
            }
            if (! Schema::hasColumn('brands', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0);
            }
        });
    }

    protected function createOrUpdateCategoriesTable(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateProductsTable(): void
    {
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('sku')->nullable();
                $table->string('short_description', 512)->nullable();
                $table->text('description')->nullable();
                $table->json('specifications')->nullable();
                $table->decimal('price', 12, 2)->default(0);
                $table->boolean('is_featured')->default(false);
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'brand_id')) {
                $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('products', 'category_id')) {
                $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('products', 'name')) {
                $table->string('name')->default('SIMZO Product');
            }
            if (! Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->nullable();
            }
            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku')->nullable();
            }
            if (! Schema::hasColumn('products', 'short_description')) {
                $table->string('short_description', 512)->nullable();
            }
            if (! Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('products', 'specifications')) {
                $table->json('specifications')->nullable();
            }
            if (! Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('products', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
            if (! Schema::hasColumn('products', 'active')) {
                $table->boolean('active')->default(true);
            }
            if (! Schema::hasColumn('products', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0);
            }
        });
    }

    protected function createOrUpdatePromotionsTable(): void
    {
        if (! Schema::hasTable('promotions')) {
            Schema::create('promotions', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('subtitle')->nullable();
                $table->text('details')->nullable();
                $table->string('button_text')->nullable();
                $table->string('button_url')->nullable();
                $table->date('starts_at')->nullable();
                $table->date('ends_at')->nullable();
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateBannersTable(): void
    {
        if (! Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->string('cta_text')->nullable();
                $table->string('cta_url')->nullable();
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('banners', function (Blueprint $table) {
            if (! Schema::hasColumn('banners', 'title')) {
                $table->string('title')->default('SIMZO Banner');
            }
            if (! Schema::hasColumn('banners', 'subtitle')) {
                $table->string('subtitle')->nullable();
            }
            if (! Schema::hasColumn('banners', 'cta_text')) {
                $table->string('cta_text')->nullable();
            }
            if (! Schema::hasColumn('banners', 'cta_url')) {
                $table->string('cta_url')->nullable();
            }
            if (! Schema::hasColumn('banners', 'active')) {
                $table->boolean('active')->default(true);
            }
            if (! Schema::hasColumn('banners', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0);
            }
        });
    }

    protected function createOrUpdateTestimonialsTable(): void
    {
        if (! Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('title')->nullable();
                $table->text('quote');
                $table->unsignedTinyInteger('rating')->default(5);
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateBlogPostsTable(): void
    {
        if (! Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('excerpt')->nullable();
                $table->text('body')->nullable();
                $table->boolean('active')->default(true);
                $table->timestamp('published_at')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateQuotationsTable(): void
    {
        if (! Schema::hasTable('quotations')) {
            Schema::create('quotations', function (Blueprint $table) {
                $table->id();
                $table->string('customer_name');
                $table->string('company')->nullable();
                $table->string('email');
                $table->string('phone');
                $table->text('message')->nullable();
                $table->enum('status', ['pending', 'quoted', 'closed'])->default('pending');
                $table->decimal('total', 14, 2)->default(0);
                $table->string('source')->default('web');
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateQuotationItemsTable(): void
    {
        if (! Schema::hasTable('quotation_items')) {
            Schema::create('quotation_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quotation_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('unit_price', 12, 2)->default(0);
                $table->decimal('total_price', 14, 2)->default(0);
                $table->timestamps();
            });
        }
    }
};
