<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_uses_contact_email_for_super_admin_login(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'sales@simzohardware.co.zw')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->is_super_admin);
        $this->assertTrue(Hash::check('madanha@123', $user->password));
    }

    public function test_super_admin_can_access_admin_accounts_page(): void
    {
        $superAdmin = User::factory()->create([
            'email' => 'sales@simzohardware.co.zw',
            'password' => 'madanha@123',
            'is_super_admin' => true,
        ]);

        $this->actingAs($superAdmin)
            ->get('/backoffice/users')
            ->assertOk();
    }

    public function test_non_super_admin_cannot_access_admin_accounts_page(): void
    {
        $admin = User::factory()->create([
            'is_super_admin' => false,
        ]);

        $this->actingAs($admin)
            ->get('/backoffice/users')
            ->assertForbidden();
    }

    public function test_admin_can_create_and_update_categories_with_images(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'is_super_admin' => true,
        ]);

        $token = 'category-create-token';

        $this->actingAs($admin)
            ->withSession(['_token' => $token])
            ->post('/admin/categories', [
                '_token' => $token,
                'name' => 'Solar Supplies',
                'slug' => '',
                'description' => 'Solar stock for projects.',
                'image' => UploadedFile::fake()->image('solar-category.png', 1200, 1200),
                'sort_order' => 4,
                'active' => '1',
            ])
            ->assertRedirect('/admin/categories')
            ->assertSessionHasNoErrors();

        $category = Category::query()->where('name', 'Solar Supplies')->firstOrFail();

        $this->assertNotNull($category->image_path);
        Storage::disk('public')->assertExists($category->image_path);
        $this->get($category->image_url)->assertOk();

        $oldPath = $category->image_path;

        $updateToken = 'category-update-token';

        $this->actingAs($admin)
            ->withSession(['_token' => $updateToken])
            ->patch("/admin/categories/{$category->id}", [
                '_token' => $updateToken,
                'name' => 'Solar Products',
                'slug' => 'solar-products',
                'description' => 'Updated solar stock.',
                'image' => UploadedFile::fake()->image('solar-category-updated.png', 1000, 1000),
                'sort_order' => 5,
                'active' => '1',
            ])
            ->assertRedirect('/admin/categories')
            ->assertSessionHasNoErrors();

        $category->refresh();

        $this->assertSame('Solar Products', $category->name);
        $this->assertSame('solar-products', $category->slug);
        $this->assertNotSame($oldPath, $category->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($category->image_path);
        $this->get($category->image_url)->assertOk();
    }

    public function test_admin_can_create_and_update_products_with_images(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'is_super_admin' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'SIMZO Brand',
            'slug' => 'simzo-brand',
            'description' => 'Demo brand',
            'active' => true,
            'sort_order' => 1,
        ]);

        $category = Category::query()->create([
            'name' => 'Electrical Supplies',
            'slug' => 'electrical',
            'description' => 'Electrical stock',
            'active' => true,
            'sort_order' => 1,
        ]);

        $token = 'product-create-token';

        $this->actingAs($admin)
            ->withSession(['_token' => $token])
            ->post('/admin/products', [
                '_token' => $token,
                'name' => 'Wall Socket',
                'slug' => '',
                'sku' => 'EL-9001',
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'short_description' => 'Reliable wall socket.',
                'description' => 'Full product description.',
                'image' => UploadedFile::fake()->image('socket.png', 1200, 1200),
                'price' => 12.50,
                'sort_order' => 2,
                'is_featured' => '1',
                'active' => '1',
            ])
            ->assertRedirect('/admin/products')
            ->assertSessionHasNoErrors();

        $product = Product::query()->where('name', 'Wall Socket')->firstOrFail();

        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
        $this->get($product->primary_image_url)->assertOk();

        $oldPath = $product->image_path;

        $updateToken = 'product-update-token';

        $this->actingAs($admin)
            ->withSession(['_token' => $updateToken])
            ->patch("/admin/products/{$product->slug}", [
                '_token' => $updateToken,
                'name' => 'Wall Socket Pro',
                'slug' => 'wall-socket-pro',
                'sku' => 'EL-9002',
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'short_description' => 'Improved wall socket.',
                'description' => 'Updated description.',
                'image' => UploadedFile::fake()->image('socket-updated.png', 1000, 1000),
                'price' => 14.75,
                'sort_order' => 3,
                'is_featured' => '1',
                'active' => '1',
            ])
            ->assertRedirect('/admin/products')
            ->assertSessionHasNoErrors();

        $product->refresh();

        $this->assertSame('Wall Socket Pro', $product->name);
        $this->assertSame('wall-socket-pro', $product->slug);
        $this->assertNotSame($oldPath, $product->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($product->image_path);
        $this->get($product->primary_image_url)->assertOk();
    }
}
