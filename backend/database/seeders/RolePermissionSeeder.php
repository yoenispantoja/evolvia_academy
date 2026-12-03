<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $grants = [
            'super_administrator' => ['users.manage', 'roles.manage', 'programs.manage', 'enrollments.manage', 'content.manage', 'assessments.manage', 'certificates.manage', 'audit.view'],
            'manager' => ['users.manage', 'programs.manage', 'enrollments.manage', 'content.manage', 'assessments.manage', 'certificates.manage'],
            'instructor' => ['content.assigned.manage', 'assessments.assigned.manage', 'students.assigned.view'],
            'student' => ['learning.own.view', 'assessments.own.take', 'certificates.own.view'],
        ];
        foreach ($grants as $name => $permissions) {
            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');
            }
            Role::findOrCreate($name, 'web')->syncPermissions($permissions);
        }
    }
}
