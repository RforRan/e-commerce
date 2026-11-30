<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminControllerProduct extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'tags', 'variants'])
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['published', 'draft'], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->input('brand'));
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();
        $brands = Product::query()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $counts = [
            'all' => Product::query()->count(),
            'published' => Product::query()->where('status', 'published')->count(),
            'draft' => Product::query()->where('status', 'draft')->count(),
        ];

        return view('admin.product', compact('products', 'categories', 'brands', 'counts'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.add-product', [
            'categories' => $categories,
            'product' => null,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data) {
            $thumbnailPath = $request->hasFile('thumbnail')
                ? $request->file('thumbnail')->store('products', 'public')
                : null;

            $product = Product::query()->create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name']),
                'description' => $data['description'] ?? null,
                'regular_price' => $data['regular_price'],
                'stock' => $data['stock'],
                'brand' => $data['brand'] ?? null,
                'thumbnail' => $thumbnailPath,
                'status' => $data['status'],
            ]);

            $this->storeGalleryImages($request, $product);
            $this->syncTags($product, $data['tags'] ?? '');
            $this->syncVariants($product, $data['variants'] ?? []);
        });

        return redirect()
            ->route('admin.product')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants', 'tags']);
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.add-product', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $product, $data) {
            $thumbnailPath = $product->thumbnail;

            if ($request->hasFile('thumbnail')) {
                if ($thumbnailPath) {
                    Storage::disk('public')->delete($thumbnailPath);
                }
                $thumbnailPath = $request->file('thumbnail')->store('products', 'public');
            }

            $slug = $product->name !== $data['name']
                ? $this->generateUniqueSlug($data['name'], $product->id)
                : $product->slug;

            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'regular_price' => $data['regular_price'],
                'stock' => $data['stock'],
                'brand' => $data['brand'] ?? null,
                'thumbnail' => $thumbnailPath,
                'status' => $data['status'],
            ]);

            if (! empty($data['remove_images'])) {
                $imagesToDelete = $product->images()->whereIn('id', $data['remove_images'])->get();
                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }

            $this->storeGalleryImages($request, $product);
            $this->syncTags($product, $data['tags'] ?? '');
            $this->syncVariants($product, $data['variants'] ?? []);
        });

        return redirect()
            ->route('admin.product')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        DB::transaction(function () use ($product) {
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }

            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }

            $product->delete();
        });

        return redirect()
            ->route('admin.product')
            ->with('success', 'Product deleted successfully.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'product';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function storeGalleryImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $image) {
            $path = $image->store('products/gallery', 'public');
            $product->images()->create(['image_path' => $path]);
        }
    }

    private function syncTags(Product $product, string $rawTags): void
    {
        $tagNames = collect(explode(',', $rawTags))
            ->map(fn (string $tag) => trim($tag))
            ->filter()
            ->unique();

        $tagIds = $tagNames->map(function (string $tagName) {
            $slug = Str::slug($tagName) ?: Str::lower($tagName);
            $tag = Tag::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $tagName]
            );

            return $tag->id;
        });

        $product->tags()->sync($tagIds->all());
    }

    /**
     * @param  array<int, array<string, mixed>>  $variants
     */
    private function syncVariants(Product $product, array $variants): void
    {
        $product->variants()->delete();

        foreach ($variants as $variant) {
            $size = trim((string) ($variant['size'] ?? ''));
            if ($size === '') {
                continue;
            }

            $product->variants()->create([
                'size' => $size,
                'stock' => max(0, (int) ($variant['stock'] ?? 0)),
            ]);
        }
    }
}
