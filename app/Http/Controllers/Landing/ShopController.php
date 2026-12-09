<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\HasCatalogSidebar;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    use HasCatalogSidebar;

    public function index(Request $request): View
    {
        $query = Product::query()
            ->published()
            ->with(['category', 'tags', 'variants']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categorySlug = (string) $request->input('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $selectedBrands = array_filter((array) $request->input('brands', []));
        if (! empty($selectedBrands)) {
            $query->whereIn('brand', $selectedBrands);
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('regular_price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('regular_price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('size')) {
            $size = (string) $request->input('size');
            $query->whereHas('variants', fn ($q) => $q->where('size', $size));
        }

        if ($request->filled('tag')) {
            $tagSlug = (string) $request->input('tag');
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('regular_price', 'asc'),
            'price_desc' => $query->orderBy('regular_price', 'desc'),
            default => $query->latest(),
        };

        $perPage = in_array((int) $request->input('per_page'), [9, 12, 24], true)
            ? (int) $request->input('per_page')
            : 9;

        $products = $query->paginate($perPage)->withQueryString();

        return view('landing.shop', array_merge(
            ['products' => $products],
            $this->catalogSidebarData()
        ));
    }
}
