<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of system staff users.
     */
    public function index(Request $request): View
    {
        $role = $request->input('role');
        $search = $request->input('search');

        $usersQuery = User::latest();

        if ($role && in_array($role, array_map(fn ($r) => $r->value, UserRole::cases()))) {
            $usersQuery->where('role', $role);
        }

        if ($search) {
            $usersQuery->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $usersQuery->paginate(15)->withQueryString();

        $roleCounts = [
            'total' => User::count(),
            'admin' => User::where('role', UserRole::Admin)->count(),
            'kasir' => User::where('role', UserRole::Kasir)->count(),
            'dapur' => User::where('role', UserRole::Dapur)->count(),
        ];

        return view('admin.users.index', compact('users', 'role', 'search', 'roleCounts'));
    }

    /**
     * Show the form for creating a new staff user.
     */
    public function create(): View
    {
        $roles = UserRole::cases();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created staff user in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create([
            'name' => $request->string('name')->trim(),
            'email' => $request->string('email')->trim()->lower(),
            'role' => $request->input('role'),
            'password' => Hash::make($request->string('password')),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun staf baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified staff user.
     */
    public function edit(User $user): View
    {
        $roles = UserRole::cases();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified staff user in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = [
            'name' => $request->string('name')->trim(),
            'email' => $request->string('email')->trim()->lower(),
            'role' => $request->input('role'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->string('password'));
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    /**
     * Remove the specified staff user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent deleting currently authenticated user
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Prevent deleting the last administrator
        if ($user->isAdmin() && User::where('role', UserRole::Admin)->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus administrator terakhir.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$userName} berhasil dihapus.");
    }
}
