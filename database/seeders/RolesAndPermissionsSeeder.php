<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create roles
        $seeker = Role::create(['name' => 'seeker', 'allowed_user' => true]);
        $provider = Role::create(['name' => 'provider', 'allowed_user' => true]);
        $merchant = Role::create(['name' => 'merchant', 'allowed_user' => true]);
        $root = Role::create(['name' => 'root', 'allowed_user' => false]);
        $manager = Role::create(['name' => 'manager', 'allowed_user' => false]);

        // Users Permissions
        $indexUsers = Permission::create(['name' => 'Index Users', 'guard_name' => 'api']);
        $detailsUsers = Permission::create(['name' => 'Details Users', 'guard_name' => 'api']);
        // Permissions Permissions
        $indexPermissions = Permission::create(['name' => 'Index Permissions', 'guard_name' => 'api']);
        $detailsPermissions = Permission::create(['name' => 'Details Permissions', 'guard_name' => 'api']);
        $editPermissions = Permission::create(['name' => 'Edit Permissions', 'guard_name' => 'api']);
        $deletePermissions = Permission::create(['name' => 'Delete Permissions', 'guard_name' => 'api']);
        $addPermissions = Permission::create(['name' => 'Add Permissions', 'guard_name' => 'api']);
        // Roles Permissions
        $indexRoles = Permission::create(['name' => 'Index Roles', 'guard_name' => 'api']);
        $detailsRoles = Permission::create(['name' => 'Details Roles', 'guard_name' => 'api']);
        $editRoles = Permission::create(['name' => 'Edit Roles', 'guard_name' => 'api']);
        $deleteRoles = Permission::create(['name' => 'Delete Roles', 'guard_name' => 'api']);
        $addRoles = Permission::create(['name' => 'Add Roles', 'guard_name' => 'api']);
        $addRolesPermissions = Permission::create(['name' => 'Add Roles Permissions', 'guard_name' => 'api']);
        $deleteRolesPermissions = Permission::create(['name' => 'Delete Roles Permissions', 'guard_name' => 'api']);

        // Assign permissions to roles
        $usersList = [$indexUsers->name, $detailsUsers->name];
        $permissionsList = [$indexPermissions->name, $detailsPermissions->name, $editPermissions->name, $deletePermissions->name, $addPermissions->name];
        $rolesList = [$indexRoles->name, $detailsRoles->name, $editRoles->name, $deleteRoles->name, $addRoles->name, $addRolesPermissions->name, $deleteRolesPermissions->name];

        $root->givePermissionTo(array_merge($usersList, $permissionsList, $rolesList));
    }
}


