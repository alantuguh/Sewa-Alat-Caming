<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q')),
            'role' => $request->query('role'),
        ];

        $users = User::query()
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $query->where(fn ($q) => $q
                    ->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('email', 'like', '%'.$filters['q'].'%'));
            })
            ->when($filters['role'], fn ($query, $role) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::cases(),
            'filters' => $filters,
        ]);
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Kamu tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        Activity::log($user->is_active ? 'user.activate' : 'user.deactivate', 'User', $user->id, ['name' => $user->name]);

        return back()->with('success', $user->is_active
            ? 'Akun "'.$user->name.'" diaktifkan.'
            : 'Akun "'.$user->name.'" dinonaktifkan. Sesi aktifnya akan dihentikan.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->hasAtLeast(Role::Admin), 403);

        if ($user->is($request->user())) {
            return back()->with('error', 'Kamu tidak bisa mengubah role akun sendiri.');
        }

        $data = $request->validate([
            'role' => ['required', 'string', Rule::enum(Role::class)],
        ]);

        $user->update(['role' => Role::from($data['role'])]);

        Activity::log('user.role', 'User', $user->id, ['name' => $user->name, 'role' => $data['role']]);

        return back()->with('success', 'Role "'.$user->name.'" diubah menjadi '.Role::from($data['role'])->label().'.');
    }
}
