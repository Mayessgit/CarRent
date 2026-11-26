<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->where('role', UserRole::Client->value)
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->input('search').'%';

                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->withCount('bookings')
            ->withSum('bookings as total_spent', 'total_price')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'statuses' => UserStatus::options(),
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->isClient(), 404);

        $user->load(['bookings' => fn ($query) => $query->with('car')->latest()]);

        return view('admin.users.show', [
            'user' => $user,
            'bookings' => $user->bookings()->with('car', 'payment')->latest()->paginate(10),
            'totalSpent' => (float) $user->bookings()->where('status', 'completed')->sum('total_price'),
        ]);
    }

    public function edit(User $user): View
    {
        abort_unless($user->isClient(), 404);

        return view('admin.users.edit', [
            'user' => $user,
            'statuses' => UserStatus::options(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isClient(), 404);

        $user->update($request->validated());

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Les informations du client ont été mises à jour.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless($user->isClient(), 404);

        $user->update([
            'status' => $user->isActive() ? UserStatus::Inactive : UserStatus::Active,
        ]);

        return back()->with(
            'success',
            $user->isActive() ? 'Le compte client a été réactivé.' : 'Le compte client a été désactivé.'
        );
    }
}
