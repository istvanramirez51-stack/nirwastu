<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'members.view', 'members.create', 'members.update', 'members.delete', 'members.export',
        'finance.view', 'finance.create', 'finance.update', 'finance.verify', 'finance.report',
        'events.view', 'events.manage',
        'archives.view', 'archives.upload', 'archives.delete',
        'reports.view',
        'announcements.manage',
        'users.manage',
        'roles.manage',
        'audit.view',
    ];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findOrCreate('Administrator', 'web')->syncPermissions(Permission::all());
        Role::findOrCreate('Pengurus', 'web');   // tanpa permission default
        Role::findOrCreate('Jemaat', 'web');     // tanpa permission; akses via policy
    }
}