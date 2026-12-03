<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ROLES = [
        'admin' => 'Administrator',
        'kepala_bidang' => 'Kepala Bidang',
        'kepala_dinas' => 'Kepala Dinas',
        'pppk' => 'Pegawai PPPK',
    ];

    public function index(Request $request): View
    {
        $query = User::with(['employee', 'headedUnits']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            if ($role !== 'all') {
                $query->where('role', $role);
            }
        }

        $users = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => self::ROLES,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => self::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'nip' => !empty($validated['nip']) ? trim($validated['nip']) : null,
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        AuditLog::record(
            auth()->id(),
            'user_created',
            User::class,
            $user->id,
            ['email' => $user->email, 'role' => $user->role]
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} ({$user->roleLabel()}) berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => self::ROLES,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldRole = $user->role;
        $data = [
            'name' => trim($validated['name']),
            'nip' => !empty($validated['nip']) ? trim($validated['nip']) : null,
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'is_active' => $user->id === auth()->id() ? true : $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        AuditLog::record(
            auth()->id(),
            'user_updated',
            User::class,
            $user->id,
            ['old_role' => $oldRole, 'new_role' => $user->role, 'is_active' => $user->is_active]
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil diperbarui.");
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        AuditLog::record(
            auth()->id(),
            'user_toggle_status',
            User::class,
            $user->id,
            ['is_active' => $user->is_active]
        );

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->employee()->exists()) {
            return redirect()->back()->with('error', 'Akun ini terhubung dengan data Pegawai PPPK. Nonaktifkan status akun atau kelola lewat menu Kelola PPPK.');
        }

        $email = $user->email;
        $user->delete();

        AuditLog::record(
            auth()->id(),
            'user_deleted',
            User::class,
            $user->id,
            ['email' => $email]
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
