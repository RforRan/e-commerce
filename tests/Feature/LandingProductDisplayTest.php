<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingProductDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
    }

    public function test_product_fallback_route_redirects_to_shop_when_no_published_products_exist(): void
    {
        $response = $this->get(route('landing.product'));

        $response->assertRedirect(route('landing.shop'));
    }

    public function test_home_and_shop_only_display_published_products_with_rupiah_format(): void
    {
        $men = Category::query()->where('slug', 'men')->firstOrFail();
        $women = Category::query()->where('slug', 'women')->firstOrFail();

        Product::query()->create([
            'category_id' => $men->id,
            'name' => 'Jaket Denim Pria',
            'slug' => 'jaket-denim-pria',
            'regular_price' => 250000,
            'stock' => 12,
            'brand' => 'FashiMen',
            'status' => 'published',
        ]);

        Product::query()->create([
            'category_id' => $women->id,
            'name' => 'Dress Floral Wanita',
            'slug' => 'dress-floral-wanita',
            'regular_price' => 180000,
            'stock' => 8,
            'brand' => 'FashiWomen',
            'status' => 'published',
        ]);

        Product::query()->create([
            'category_id' => $men->id,
            'name' => 'Produk Draft Tersembunyi',
            'slug' => 'produk-draft-tersembunyi',
            'regular_price' => 99000,
            'stock' => 5,
            'brand' => 'SecretBrand',
            'status' => 'draft',
        ]);

        $homeResponse = $this->get(route('landing.index'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Jaket Denim Pria');
        $homeResponse->assertSee('Rp 250.000');
        $homeResponse->assertSee('Dress Floral Wanita');
        $homeResponse->assertSee('Rp 180.000');
        $homeResponse->assertDontSee('Produk Draft Tersembunyi');

        $shopResponse = $this->get(route('landing.shop'));
        $shopResponse->assertStatus(200);
        $shopResponse->assertSee('Jaket Denim Pria');
        $shopResponse->assertSee('Dress Floral Wanita');
        $shopResponse->assertDontSee('Produk Draft Tersembunyi');
    }

    public function test_shop_filters_by_category_brand_price_size_tag_and_search(): void
    {
        $men = Category::query()->where('slug', 'men')->firstOrFail();
        $women = Category::query()->where('slug', 'women')->firstOrFail();

        $tagSummer = Tag::query()->create(['name' => 'Summer', 'slug' => 'summer']);

        $matchProduct = Product::query()->create([
            'category_id' => $men->id,
            'name' => 'Kaos Polo Pria',
            'slug' => 'kaos-polo-pria',
            'regular_price' => 120000,
            'stock' => 20,
            'brand' => 'PoloID',
            'status' => 'published',
        ]);
        $matchProduct->variants()->create(['size' => 'XL', 'stock' => 10]);
        $matchProduct->tags()->attach($tagSummer->id);

        $otherProduct = Product::query()->create([
            'category_id' => $women->id,
            'name' => 'Blouse Sutra Wanita',
            'slug' => 'blouse-sutra-wanita',
            'regular_price' => 350000,
            'stock' => 5,
            'brand' => 'SilkCo',
            'status' => 'published',
        ]);
        $otherProduct->variants()->create(['size' => 'S', 'stock' => 5]);

        $response = $this->get(route('landing.shop', [
            'category' => 'men',
            'brands' => ['PoloID'],
            'min_price' => 100000,
            'max_price' => 200000,
            'size' => 'XL',
            'tag' => 'summer',
            'search' => 'Polo',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Kaos Polo Pria');
        $response->assertDontSee('Blouse Sutra Wanita');
    }

    public function test_product_detail_by_slug_shows_details_and_blocks_draft_products(): void
    {
        $women = Category::query()->where('slug', 'women')->firstOrFail();

        $published = Product::query()->create([
            'category_id' => $women->id,
            'name' => 'Rok Midi Wanita',
            'slug' => 'rok-midi-wanita',
            'description' => 'Rok nyaman untuk acara santai.',
            'regular_price' => 210000,
            'stock' => 15,
            'brand' => 'ModestWear',
            'status' => 'published',
        ]);
        $published->variants()->create(['size' => 'M', 'stock' => 7]);
        $published->variants()->create(['size' => 'L', 'stock' => 8]);

        $related = Product::query()->create([
            'category_id' => $women->id,
            'name' => 'Cardigan Rajut Wanita',
            'slug' => 'cardigan-rajut-wanita',
            'regular_price' => 195000,
            'stock' => 10,
            'status' => 'published',
        ]);

        $draft = Product::query()->create([
            'category_id' => $women->id,
            'name' => 'Draft Item',
            'slug' => 'draft-item',
            'regular_price' => 50000,
            'stock' => 1,
            'status' => 'draft',
        ]);

        $response = $this->get(route('landing.product.show', $published));
        $response->assertStatus(200);
        $response->assertSee('Rok Midi Wanita');
        $response->assertSee('Rp 210.000');
        $response->assertSee('ModestWear');
        $response->assertSee('15 in stock');
        $response->assertSee('Cardigan Rajut Wanita');
        $response->assertDontSee('Customer Reviews');
        $response->assertDontSee('pd-color');

        $this->get(route('landing.product.show', $draft))->assertStatus(404);
    }
}
