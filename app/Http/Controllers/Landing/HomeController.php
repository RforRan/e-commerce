<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $womenProducts = Product::query()
            ->published()
            ->with(['category', 'tags'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'women'))
            ->latest()
            ->limit(8)
            ->get();

        $menProducts = Product::query()
            ->published()
            ->with(['category', 'tags'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'men'))
            ->latest()
            ->limit(8)
            ->get();

        return view('landing.index', compact('womenProducts', 'menProducts'));
    }
}
