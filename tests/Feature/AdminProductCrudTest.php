<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);

        $admin = Admin::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);
        $this->actingAs($admin, 'admin');
    }

    public function test_category_seeder_only_creates_men_and_women(): void
    {
        $this->assertSame(['Men', 'Women'], Category::query()->orderBy('name')->pluck('name')->all());
    }

    public function test_admin_can_create_edit_update_and_delete_product(): void
    {
        Storage::fake('public');

        $menCategory = Category::query()->where('slug', 'men')->firstOrFail();
        $womenCategory = Category::query()->where('slug', 'women')->firstOrFail();

        $thumbnail = UploadedFile::fake()->image('thumb.jpg');
        $gallery1 = UploadedFile::fake()->image('gallery1.jpg');
        $gallery2 = UploadedFile::fake()->image('gallery2.jpg');

        $storeResponse = $this->post(route('admin.product.store'), [
            'name' => 'Kemeja Linen Pria',
            'category_id' => $menCategory->id,
            'description' => 'Bahan adem nyaman dipakai.',
            'regular_price' => '150000',
            'stock' => 25,
            'brand' => 'FashiWear',
            'status' => 'published',
            'thumbnail' => $thumbnail,
            'images' => [$gallery1, $gallery2],
            'tags' => 'Casual, Summer, Linen',
            'variants' => [
                ['size' => 'M', 'stock' => 10],
                ['size' => 'L', 'stock' => 15],
            ],
        ]);

        $storeResponse->assertRedirect(route('admin.product'));

        $product = Product::query()->with(['images', 'variants', 'tags'])->firstOrFail();
        $this->assertSame('Kemeja Linen Pria', $product->name);
        $this->assertSame('kemeja-linen-pria', $product->slug);
        $this->assertSame('Rp 150.000', $product->formatted_price);
        $this->assertSame('FashiWear', $product->brand);
        $this->assertSame('published', $product->status);
        $this->assertNotNull($product->thumbnail);
        Storage::disk('public')->assertExists($product->thumbnail);
        $this->assertCount(2, $product->images);
        $this->assertCount(2, $product->variants);
        $this->assertCount(3, $product->tags);

        $indexResponse = $this->get(route('admin.product'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Rp 150.000');

        $editResponse = $this->get(route('admin.product.edit', $product));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Kemeja Linen Pria');

        $imageToRemove = $product->images->first();
        $keptImage = $product->images->last();

        $updateResponse = $this->put(route('admin.product.update', $product), [
            'name' => 'Blouse Linen Wanita',
            'category_id' => $womenCategory->id,
            'description' => 'Updated description.',
            'regular_price' => '175.50',
            'stock' => 30,
            'brand' => 'FashiPro',
            'status' => 'draft',
            'tags' => 'Women, New',
            'remove_images' => [$imageToRemove->id],
            'variants' => [
                ['size' => 'S', 'stock' => 30],
            ],
        ]);

        $updateResponse->assertRedirect(route('admin.product'));

        $product->refresh();
        $this->assertSame('Blouse Linen Wanita', $product->name);
        $this->assertSame('blouse-linen-wanita', $product->slug);
        $this->assertSame($womenCategory->id, $product->category_id);
        $this->assertSame('draft', $product->status);
        $this->assertCount(1, $product->images);
        Storage::disk('public')->assertMissing($imageToRemove->image_path);
        Storage::disk('public')->assertExists($keptImage->image_path);
        $this->assertCount(1, $product->variants);
        $this->assertSame('S', $product->variants->first()->size);
        $this->assertCount(2, $product->tags);

        $deleteResponse = $this->delete(route('admin.product.destroy', $product));
        $deleteResponse->assertRedirect(route('admin.product'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($product->thumbnail);
        Storage::disk('public')->assertMissing($keptImage->image_path);
    }

    public function test_store_product_validates_required_fields(): void
    {
        $response = $this->post(route('admin.product.store'), []);

        $response->assertSessionHasErrors(['name', 'category_id', 'regular_price', 'stock', 'status']);
    }
}
