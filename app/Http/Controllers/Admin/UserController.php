<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'role' => (string) $request->query('role', ''),
        ];

        $users = User::query()
            ->withCount(['team', 'teamMembers'])
            ->when($filters['q'] !== '', fn ($query) => $query->where(
                fn ($inner) => $inner->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('email', 'like', '%'.$filters['q'].'%'),
            ))
            ->when(
                in_array($filters['role'], UserRole::values(), true),
                fn ($query) => $query->where('role', $filters['role']),
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Users/Index', [
            'users' => $users,
            'filters' => $filters,
            'roles' => UserRole::options(),
            'counts' => [
                'admin' => User::query()->where('role', UserRole::Admin->value)->count(),
                'kapten' => User::query()->where('role', UserRole::Kapten->value)->count(),
                'anggota' => User::query()->where('role', UserRole::Anggota->value)->count(),
            ],
        ]);
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $newRole = UserRole::from($request->validated('role'));

        if ($user->isAdmin() && $newRole !== UserRole::Admin && $this->adminCount() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Minimal harus ada satu administrator aktif.',
            ]);
        }

        $user->forceFill(['role' => $newRole->value])->save();

        return back()->with('success', 'Peran pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isAdmin() && $this->adminCount() <= 1) {
            return back()->with('error', 'Akun administrator terakhir tidak dapat dihapus.');
        }

        if ($user->team()->exists()) {
            return back()->with('error', 'Pengguna masih menjadi kapten tim. Hapus atau pindahkan tim terlebih dahulu.');
        }

        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    private function adminCount(): int
    {
        return User::query()->where('role', UserRole::Admin->value)->count();
    }
}
