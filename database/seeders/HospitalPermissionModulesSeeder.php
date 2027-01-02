<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Role;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class HospitalPermissionModulesSeeder extends Seeder
{
    /**
     * Seed dedicated permission module rows for the new Hospital HRMS features
     * so Admin can manage each one independently in Roles & Permissions.
     *
     * Idempotent: safe to run multiple times.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Shifts & Duty',
                'slug' => 'shifts',
                'route' => '/admin/shifts',
                'icon' => 'fas fa-business-time',
                'status' => 1,
            ],
            [
                'name' => 'Overtime Claims',
                'slug' => 'overtime-claims',
                'route' => '/admin/overtime-claims',
                'icon' => 'fas fa-clock',
                'status' => 1,
            ],
            [
                'name' => 'Leave Encashment',
                'slug' => 'leave-encashment',
                'route' => '/admin/leave-encashment',
                'icon' => 'fas fa-hand-holding-usd',
                'status' => 1,
            ],
            [
                'name' => 'Company Documents',
                'slug' => 'company-documents',
                'route' => '/admin/company-documents',
                'icon' => 'fas fa-file-contract',
                'status' => 1,
            ],
            [
                'name' => 'Quarterly Surveys',
                'slug' => 'company-surveys',
                'route' => '/admin/company-surveys',
                'icon' => 'fas fa-poll',
                'status' => 1,
            ],
            [
                'name' => 'Profile Requests',
                'slug' => 'profile-update-requests',
                'route' => '/admin/profile-update-requests',
                'icon' => 'fas fa-user-edit',
                'status' => 1,
            ],
        ];

        $superAdminRoles = Role::whereRaw('LOWER(name) = ?', ['super admin'])->get();

        foreach ($modules as $data) {
            $module = Module::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Ensure Super Admin always has full access to every newly seeded module
            foreach ($superAdminRoles as $role) {
                RolePermission::firstOrCreate(
                    [
                        'role_id' => $role->id,
                        'module_id' => $module->id,
                    ],
                    [
                        'can_read' => true,
                        'can_edit' => true,
                        'can_delete' => true,
                    ]
                );
            }
        }
    }
}
