<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concerns\FormatsRupiah;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AdminControllerCustomer extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->withCount('orders')
            ->withCount('wishlists')
            ->withSum([
                'orders as total_spent' => fn (Builder $q) => $q->where('status', '!=', 'cancelled'),
            ], 'total_amount')
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(10)->withQueryString();
        $totalCustomers = User::query()->count();

        return view('admin.customers', compact('customers', 'totalCustomers'));
    }

    public function show(User $user): View
    {
        $user->loadCount(['orders', 'wishlists', 'cartItems']);

        $totalSpent = (float) $user->orders()
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
        $formattedTotalSpent = FormatsRupiah::formatRupiah($totalSpent);

        $orders = $user->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('admin.customer-detail', compact('user', 'orders', 'formattedTotalSpent'));
    }
}
