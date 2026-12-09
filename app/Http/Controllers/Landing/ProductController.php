<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\HasCatalogSidebar;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    use HasCatalogSidebar;

    public function index(): View|RedirectResponse
    {
        $latestProduct = Product::query()->published()->latest()->first();

        if (! $latestProduct) {
            return redirect()->route('landing.shop');
        }

        return $this->show($latestProduct);
    }

    public function show(Product $product): View
    {
        abort_if($product->status !== 'published', 404);

        $product->load(['category', 'images', 'variants', 'tags']);

        $relatedProducts = Product::query()
            ->published()
            ->with(['category', 'tags'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->limit(4)
            ->get();

        return view('landing.product', array_merge(
            compact('product', 'relatedProducts'),
            $this->catalogSidebarData()
        ));
    }
}
