<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlists = Wishlist::query()
            ->with(['product.category', 'product.variants'])
            ->where('user_id', Auth::guard('web')->id())
            ->whereHas('product', fn ($q) => $q->published())
            ->latest()
            ->get();

        return view('landing.wishlist', compact('wishlists'));
    }

    public function toggle(Product $product): RedirectResponse
    {
        abort_if($product->status !== 'published', 404);

        $userId = Auth::guard('web')->id();

        $existing = Wishlist::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Produk dihapus dari wishlist.');
        }

        Wishlist::query()->create([
            'user_id' => $userId,
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk ditambahkan ke wishlist.');
    }

    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        abort_if($wishlist->user_id !== Auth::guard('web')->id(), 403);

        $wishlist->delete();

        return back()->with('success', 'Item dihapus dari wishlist.');
    }
}
