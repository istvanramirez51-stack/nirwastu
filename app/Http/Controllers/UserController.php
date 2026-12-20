<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private const GROUP_LABELS = [
        'members' => 'Data Jemaat',
        'finance' => 'Keuangan',
        'events' => 'Kegiatan',
        'archives' => 'Arsip',
        'reports' => 'Laporan',
        'announcements' => 'Pengumuman',
    ];

    public function index(Request $request)
    {
        $users = User::with('roles')
            ->when($request->q, fn ($query, $term) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")
            ))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', $this->formData(new User(['status' => 'aktif'])));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => $data['status'],
            'must_change_password' => true,
        ]);

        $this->syncAccess($user, $data);

        ActivityLog::record('Membuat akun pengguna', 'pengguna', $user->id, [
            'email' => $user->email,
            'role' => $data['role'],
        ]);

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('users.form', $this->formData($user));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Admin tidak boleh menonaktifkan atau menurunkan role dirinya sendiri.
        if ($user->is($request->user())) {
            $data['status'] = $user->status;
            $data['role'] = $user->getRoleNames()->first() ?? $data['role'];
        }

        $before = [
            'status' => $user->status,
            'role' => $user->getRoleNames()->first(),
            'permissions' => $user->getDirectPermissions()->pluck('name')->sort()->values()->all(),
        ];

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ]);

        $this->syncAccess($user, $data);

        ActivityLog::record('Mengubah akun pengguna', 'pengguna', $user->id, [
            'sebelum' => $before,
            'sesudah' => [
                'status' => $user->status,
                'role' => $data['role'],
                'permissions' => $user->getDirectPermissions()->pluck('name')->sort()->values()->all(),
            ],
        ]);

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    /** Tautan reset sekali pakai; masa berlaku diatur di config/auth.php. */
    public function resetLink(User $user): RedirectResponse
    {
        $token = Password::broker()->createToken($user);

        ActivityLog::record('Membuat tautan reset password', 'pengguna', $user->id);

        return back()->with('reset_url', route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]));
    }

    private function syncAccess(User $user, array $data): void
    {
        $user->syncRoles($data['role']);

        // Izin langsung hanya berlaku untuk Pengurus; Administrator sudah punya semuanya.
        $user->syncPermissions($data['role'] === 'Pengurus' ? ($data['permissions'] ?? []) : []);
    }

    private function formData(User $user): array
    {
        $groups = Permission::orderBy('name')->get()
            ->reject(fn ($p) => in_array($p->name, ['users.manage', 'roles.manage', 'audit.view'], true))
            ->groupBy(fn ($p) => Str::before($p->name, '.'));

        return [
            'user' => $user,
            'roles' => Role::orderBy('id')->pluck('name'),
            'groups' => $groups,
            'labels' => self::GROUP_LABELS,
            'current' => $user->exists ? ($user->getRoleNames()->first() ?? 'Pengurus') : 'Pengurus',
            'granted' => $user->exists ? $user->getDirectPermissions()->pluck('name')->all() : [],
        ];
    }
}