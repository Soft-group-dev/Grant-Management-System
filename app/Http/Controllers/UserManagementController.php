<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserManagementController extends Controller
{
    private function manageableRoles(): array
    {
        return [User::ROLE_REGISTRATOR, User::ROLE_ADMIN];
    }

    public function index(): Response
    {
        return Inertia::render('Users/Index', [
            'users' => User::query()
                ->select('id', 'name', 'email', 'role', 'created_at')
                ->whereIn('role', $this->manageableRoles())
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:'.implode(',', $this->manageableRoles())],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'User yaratildi.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (! in_array($user->role, $this->manageableRoles(), true)) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:'.implode(',', $this->manageableRoles())],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return back()->with('success', 'User yangilandi.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (! in_array($user->role, $this->manageableRoles(), true)) {
            abort(404);
        }

        if (auth()->id() === $user->id) {
            return back()->withErrors([
                'message' => 'O\'zingizni o\'chira olmaysiz.',
            ]);
        }

        $user->delete();

        return back()->with('success', 'User o\'chirildi.');
    }
}
