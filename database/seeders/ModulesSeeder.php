<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulesSeeder extends Seeder
{
    /**
     * Seed the `modules` table (31 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Dashboard', 'slug' => 'dashboard', 'route' => '/dashboard', 'icon' => 'bx-grid-alt', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 2, 'name' => 'Onboarding', 'slug' => 'onboarding', 'route' => '/onboarding', 'icon' => 'bx-user-plus', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 3, 'name' => 'Employees', 'slug' => 'employees', 'route' => '/employees', 'icon' => 'bx-group', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 4, 'name' => 'Projects', 'slug' => 'projects', 'route' => '/projects', 'icon' => 'bx-briefcase', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 5, 'name' => 'Attendance', 'slug' => 'attendance', 'route' => '/attendance', 'icon' => 'bx-calendar-check', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 6, 'name' => 'Leaves', 'slug' => 'leaves', 'route' => '/leaves', 'icon' => 'bx-calendar-x', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-17 12:15:59'],
            ['id' => 7, 'name' => 'Documents', 'slug' => 'documents', 'route' => '/documents', 'icon' => 'bx-file', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 8, 'name' => 'Reports', 'slug' => 'reports', 'route' => '/reports', 'icon' => 'bx-bar-chart', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 9, 'name' => 'Settings', 'slug' => 'settings', 'route' => '/settings', 'icon' => 'bx-cog', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 10, 'name' => 'Roles & Permissions', 'slug' => 'roles', 'route' => '/roles', 'icon' => 'bx-shield', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 11, 'name' => 'Payroll', 'slug' => 'payroll', 'route' => '/payroll', 'icon' => 'bx-shield', 'status' => 'active', 'created_at' => null, 'updated_at' => null],
            ['id' => 12, 'name' => 'Offboarding', 'slug' => 'offboarding', 'route' => null, 'icon' => null, 'status' => 'active', 'created_at' => '2026-06-16 11:16:22', 'updated_at' => '2026-06-16 11:16:22'],
            ['id' => 13, 'name' => 'Task Reports', 'slug' => 'task-reports', 'route' => null, 'icon' => null, 'status' => 'active', 'created_at' => '2026-06-16 11:18:18', 'updated_at' => '2026-06-16 11:18:18'],
            ['id' => 14, 'name' => 'Attendance Requests', 'slug' => 'attendance-requests', 'route' => '/attendance-requests', 'icon' => null, 'status' => 'active', 'created_at' => '2026-06-16 11:18:32', 'updated_at' => '2026-06-16 11:18:32'],
            ['id' => 15, 'name' => 'WFH Requests', 'slug' => 'wfh-requests', 'route' => null, 'icon' => null, 'status' => 'active', 'created_at' => '2026-06-17 19:01:12', 'updated_at' => '2026-06-17 19:01:12'],
            ['id' => 16, 'name' => 'Organizations', 'slug' => 'organizations', 'route' => null, 'icon' => null, 'status' => 'active', 'created_at' => '2026-06-22 16:13:30', 'updated_at' => '2026-06-22 16:15:08'],
            ['id' => 17, 'name' => 'My Tasks', 'slug' => 'my-tasks', 'route' => '/my-tasks', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-06-22 18:05:04', 'updated_at' => '2026-06-22 18:05:04'],
            ['id' => 18, 'name' => 'My Leaves', 'slug' => 'my-leaves', 'route' => '/my-leaves', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-06-25 09:37:13', 'updated_at' => '2026-06-25 09:37:13'],
            ['id' => 19, 'name' => 'Tasks', 'slug' => 'tasks', 'route' => '/tasks', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-07-15 18:51:32', 'updated_at' => '2026-07-15 18:51:32'],
            ['id' => 20, 'name' => 'project tasks', 'slug' => 'project-tasks', 'route' => '/project-tasks', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-07-17 12:46:13', 'updated_at' => '2026-07-17 12:46:13'],
            ['id' => 21, 'name' => 'My WFH Requests', 'slug' => 'my-wfh-requests', 'route' => '/my-wfh-requests', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-07-17 12:54:05', 'updated_at' => '2026-07-17 12:54:49'],
            ['id' => 22, 'name' => 'My Payroll', 'slug' => 'my-payroll', 'route' => '/my-payroll', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-08-29 09:50:01', 'updated_at' => '2026-08-29 09:50:01'],
            ['id' => 23, 'name' => 'Warnings', 'slug' => 'warnings', 'route' => '/warnings', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-09-16 14:29:30', 'updated_at' => '2026-09-16 14:29:54'],
            ['id' => 24, 'name' => 'CRM', 'slug' => 'crm', 'route' => '/crm', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-09-16 15:47:59', 'updated_at' => '2026-09-16 15:47:59'],
            ['id' => 25, 'name' => 'My Warnings', 'slug' => 'my-warnings', 'route' => '/my-warnings', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-09-22 11:28:11', 'updated_at' => '2026-09-22 11:28:11'],
            ['id' => 26, 'name' => 'Meetings', 'slug' => 'meetings', 'route' => '/meetings', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-10-21 11:07:51', 'updated_at' => '2026-10-21 11:07:51'],
            ['id' => 27, 'name' => 'My Meetings', 'slug' => 'my-meetings', 'route' => '/my-meetings', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-10-21 11:31:33', 'updated_at' => '2026-10-21 11:31:33'],
            ['id' => 28, 'name' => 'Accounts', 'slug' => 'accounts', 'route' => '/accounts', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-10-26 14:26:31', 'updated_at' => '2026-10-26 14:26:31'],
            ['id' => 29, 'name' => 'My Attendance Requests', 'slug' => 'my-attendance-requests', 'route' => '/my-attendance-requests', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-11-02 08:02:25', 'updated_at' => '2026-11-02 08:02:25'],
            ['id' => 30, 'name' => 'Subscriptions', 'slug' => 'subscriptions', 'route' => '/subscriptions', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-11-16 05:25:39', 'updated_at' => '2026-11-16 05:25:39'],
            ['id' => 31, 'name' => 'My Subscription', 'slug' => 'my-subscription', 'route' => '/my-subscription', 'icon' => 'bx-folder', 'status' => 'active', 'created_at' => '2026-11-16 06:12:10', 'updated_at' => '2026-11-16 06:12:10'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('modules')->insert($chunk);
        }
    }
}
