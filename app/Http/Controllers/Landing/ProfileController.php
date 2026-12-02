<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Landing\UpdatePasswordRequest;
use App\Http\Requests\Landing\UpdateProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = Auth::guard('web')->user();

        $user->loadCount(['orders', 'wishlists', 'cartItems']);

        return view('landing.profile', compact('user'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        $user->update($request->validated());

        return redirect()
            ->route('landing.profile')
            ->with('success', 'Profil dan alamat pengiriman berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        $user->update([
            'password' => $request->validated()['password'],
        ]);

        return redirect()
            ->route('landing.profile')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
