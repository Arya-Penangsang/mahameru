<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest('id')->paginate(15);
        $roles = Role::all();
        return view('admin.user.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,id'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi minimal 8 karakter.',
            'roles.required' => 'Pilih minimal satu peran hak akses.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        $user->roles()->sync($validated['roles']);

        return redirect()->route('admin.users.index')->with('success', 'Pengelola baru berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $userRoleIds = $user->roles->pluck('id')->toArray();
        return view('admin.user.edit', compact('user', 'roles', 'userRoleIds'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['required', 'boolean'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);
        $user->roles()->sync($validated['roles']);

        return redirect()->route('admin.users.index')->with('success', 'Data pengelola berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Akun pengelola berhasil dihapus.');
    }

    /**
     * Eksekusi Aksi Massal (Bulk Action) untuk Pengguna Terpilih
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:delete,activate,deactivate,assign_roles'],
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['exists:users,id'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
            'role_mode' => ['nullable', 'in:add,replace'],
        ], [
            'action.required' => 'Pilih tindakan massal yang ingin dijalankan.',
            'user_ids.required' => 'Pilih minimal satu pengguna.',
            'user_ids.min' => 'Pilih minimal satu pengguna.',
        ]);

        $userIds = $validated['user_ids'];
        $currentUserId = auth()->id();

        switch ($validated['action']) {
            case 'delete':
                // Cegah menghapus akun sendiri
                $targetIds = array_diff($userIds, [$currentUserId]);
                if (empty($targetIds)) {
                    return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
                }
                $count = User::whereIn('id', $targetIds)->delete();
                $msg = "{$count} akun pengelola berhasil dihapus.";
                if (in_array($currentUserId, $userIds)) {
                    $msg .= " (Akun Anda sendiri otomatis dikecualikan).";
                }
                return back()->with('success', $msg);

            case 'activate':
                $count = User::whereIn('id', $userIds)->update(['is_active' => true]);
                return back()->with('success', "{$count} akun pengelola berhasil diaktifkan.");

            case 'deactivate':
                // Cegah menonaktifkan akun sendiri
                $targetIds = array_diff($userIds, [$currentUserId]);
                if (empty($targetIds)) {
                    return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
                }
                $count = User::whereIn('id', $targetIds)->update(['is_active' => false]);
                $msg = "{$count} akun pengelola berhasil dinonaktifkan.";
                if (in_array($currentUserId, $userIds)) {
                    $msg .= " (Akun Anda sendiri otomatis dikecualikan).";
                }
                return back()->with('success', $msg);

            case 'assign_roles':
                if (empty($validated['roles'])) {
                    return back()->with('error', 'Pilih minimal satu peran/hak akses yang ingin diberikan.');
                }
                $mode = $validated['role_mode'] ?? 'add';
                $selectedRoles = $validated['roles'];
                $users = User::whereIn('id', $userIds)->get();

                foreach ($users as $user) {
                    if ($mode === 'replace') {
                        $user->roles()->sync($selectedRoles);
                    } else {
                        $user->roles()->syncWithoutDetaching($selectedRoles);
                    }
                }

                $userCount = $users->count();
                $modeText = $mode === 'replace' ? 'disetel ulang' : 'ditambahkan';
                return back()->with('success', "Hak akses berhasil {$modeText} untuk {$userCount} pengelola terpilih.");
        }

        return back()->with('info', 'Tindakan massal selesai diproses.');
    }
}
