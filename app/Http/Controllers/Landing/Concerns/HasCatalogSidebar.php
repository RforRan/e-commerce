<?php

namespace App\Http\Controllers\Landing\Concerns;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tag;

trait HasCatalogSidebar
{
    /**
     * @return array<string, mixed>
     */
    protected function catalogSidebarData(): array
    {
        $categories = Category::query()->orderBy('name')->get();

        $brands = Product::query()
            ->published()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $sizes = ProductVariant::query()
            ->whereHas('product', fn ($q) => $q->published())
            ->whereNotNull('size')
            ->where('size', '!=', '')
            ->distinct()
            ->orderBy('size')
            ->pluck('size');

        $tags = Tag::query()
            ->whereHas('products', fn ($q) => $q->published())
            ->orderBy('name')
            ->get();

        return compact('categories', 'brands', 'sizes', 'tags');
    }
}
