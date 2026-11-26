<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminUserController extends Controller
{
    /**
     * Display users list with search & filters.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');

        $query = User::query()
            ->withCount(['diagnoses', 'repairConfirmations']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        if ($status !== null && $status !== '') {
            $query->where('is_active', $status === 'active');
        }

        $users = $query->latest('id')->paginate(15)->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $search,
                'role' => $role,
                'status' => $status,
            ],
            'counts' => [
                'total' => User::count(),
                'admins' => User::where('role', 'admin')->count(),
                'active' => User::where('is_active', true)->count(),
            ],
        ]);
    }

    /**
     * Update user role (User <-> Admin).
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        // Safety Guard: Cannot demote self if currently logged in
        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan hak akses akun Anda sendiri.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        ActivityLog::log(
            action: 'change_user_role',
            module: 'user',
            description: "Mengubah role akun {$user->email} dari '{$oldRole}' menjadi '{$user->role}'",
            metadata: ['user_id' => $user->id, 'new_role' => $user->role]
        );

        return back()->with('success', "Role akun {$user->name} berhasil diperbarui menjadi {$user->role}.");
    }

    /**
     * Toggle active / inactive status of a user.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $statusStr = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            action: 'toggle_user_status',
            module: 'user',
            description: "Status akun {$user->email} {$statusStr}",
            metadata: ['user_id' => $user->id, 'is_active' => $user->is_active]
        );

        return back()->with('success', "Akun {$user->name} berhasil {$statusStr}.");
    }
}
