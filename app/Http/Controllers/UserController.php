<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserResetPasswordRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan daftar pengguna dengan pencarian, filter role & status, dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = (string) $request->query('role', '');
        $status = (string) $request->query('status', '');

        $users = User::query()
            ->withCount('stokMutasi')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['manager', 'staff_admin'], true), fn ($query) => $query->where('role', $role))
            ->when($status === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('is_active', false))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'status' => $status,
        ]);
    }

    /**
     * Tampilkan form tambah user baru.
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Simpan user baru.
     */
    public function store(UserStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', "Akun pengguna \"{$user->name}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan form edit user.
     */
    public function edit(User $user): View
    {
        return view('users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Perbarui data user (role, status, nama, email, dan opsional password).
     */
    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $isSelf = $user->id === $request->user()->id;
        $isActive = $request->boolean('is_active');

        if ($isSelf && ! $isActive) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang login.');
        }

        if ($isSelf && $validated['role'] !== 'manager') {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri dari Manager.');
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()
            ->route('users.index')
            ->with('success', "Data pengguna \"{$user->name}\" berhasil diperbarui.");
    }

    /**
     * Tampilkan form reset password pengguna.
     */
    public function resetPasswordForm(User $user): View
    {
        return view('users.reset-password', [
            'user' => $user,
        ]);
    }

    /**
     * Proses reset password pengguna.
     */
    public function resetPassword(UserResetPasswordRequest $request, User $user): RedirectResponse
    {
        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', "Password akun \"{$user->name}\" berhasil direset.");
    }

    /**
     * Hapus user dengan proteksi akun sendiri dan proteksi riwayat mutasi.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        if ($user->stokMutasi()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', "Akun \"{$user->name}\" tidak dapat dihapus karena masih memiliki riwayat pencatatan mutasi stok. Nonaktifkan akun sebagai gantinya.");
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "Akun pengguna \"{$name}\" berhasil dihapus.");
    }
}
