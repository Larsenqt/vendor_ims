<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminRoleController extends Controller
{
    public function index()
    {
        $roles = User::select('role')
            ->distinct()
            ->whereNotNull('role')
            ->pluck('role');

        $roleStats = [];
        foreach ($roles as $role) {
            $roleStats[$role] = [
                'user_count'   => User::where('role', $role)->count(),
                'active_users' => User::where('role', $role)->count(), // ← fix: hapus is_active
                'last_activity' => User::where('role', $role)->max('updated_at'),
                'permissions'  => $this->getPermissionsForRole($role),
            ];
        }

        return view('admin.roles.index', compact('roles', 'roleStats'));
    }

    private function getPermissionsForRole($role)
    {
        // Definisikan permission untuk setiap role
        $permissions = [
            'admin' => [
                'Full System Access',
                'Manage Users',
                'Manage Vendors',
                'Manage Partnerships',
                'View Reports',
                'System Settings',
                'Role Management'
            ],
            'staff' => [
                'View Dashboard',
                'Verify Vendors',
                'Review Partnerships',
                'Send Invitations',
                'View Documents',
                'Process Requests'
            ],
            'vendor' => [
                'View Profile',
                'Submit Proposals',
                'Upload Documents',
                'View Partnerships',
                'Download Agreements',
                'Update Company Info'
            ],
        ];

        return $permissions[$role] ?? ['Basic Access'];
    }

    /**
     * Get role icon based on role name
     */
    public static function getRoleIcon($role)
    {
        $icons = [
            'admin' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
            'staff' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />',
            'vendor' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />',
        ];

        return $icons[$role] ?? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />';
    }
}