<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('profile.index', [
            'user' => $user,
            'bookings' => $user->bookings()
                ->with('car')
                ->latest()
                ->limit(5)
                ->get(),
            'stats' => [
                'total' => $user->bookings()->count(),
                'completed' => $user->bookings()->where('status', 'completed')->count(),
                'cancelled' => $user->bookings()->where('status', 'cancelled')->count(),
                'spent' => (float) $user->bookings()->where('status', 'completed')->sum('total_price'),
            ],
        ]);
    }

    public function edit(Request $request): View
    {
        return $this->index($request);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.index')->with('success', 'Vos informations ont été mises à jour.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('success', 'Votre compte a été supprimé.');
    }
}
