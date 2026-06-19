<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_main_public_pages_return_successful_responses(): void
    {
        foreach (['/', '/about', '/products', '/categories', '/promotions', '/gallery', '/contact', '/quote'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_admin_login_page_uses_simzo_branding(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('SIMZO HARDWARE', false)
            ->assertDontSee('SIMAZO', false)
            ->assertDontSee('POLYMAX', false);
    }

    public function test_backoffice_login_page_uses_simzo_branding(): void
    {
        $this->get('/backoffice/login')
            ->assertOk()
            ->assertSee('SIMZO', false)
            ->assertDontSee('SIMAZO', false)
            ->assertDontSee('POLYMAX', false);
    }

    public function test_category_image_url_falls_back_to_media_route_when_storage_link_is_missing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('categories/plumbing-test.png', 'image');

        $category = new Category([
            'name' => 'Plumbing Materials',
            'slug' => 'plumbing',
            'image_path' => 'categories/plumbing-test.png',
        ]);

        $this->assertSame(route('media.public', ['path' => 'categories/plumbing-test.png']), $category->image_url);
    }

    public function test_product_image_url_falls_back_to_media_route_when_storage_link_is_missing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/plumbing-product.png', 'image');

        $product = new Product([
            'name' => 'Pipe Bundle',
            'slug' => 'pipe-bundle',
            'image_path' => 'products/plumbing-product.png',
        ]);

        $this->assertSame(route('media.public', ['path' => 'products/plumbing-product.png']), $product->primary_image_url);
    }
}
