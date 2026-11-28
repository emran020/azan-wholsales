<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            ['name' => 'medicine-products-list',   'group_name' => 'medicine-products'],
            ['name' => 'medicine-products-create',  'group_name' => 'medicine-products'],
            ['name' => 'medicine-products-edit',    'group_name' => 'medicine-products'],
            ['name' => 'medicine-products-delete',  'group_name' => 'medicine-products'],
        ];

        $now = now();

        foreach ($permissions as $perm) {
            DB::table('permissions')->insertOrIgnore([
                'name'       => $perm['name'],
                'guard_name' => 'web',
                'group_name' => $perm['group_name'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $roleIds = DB::table('roles')
            ->whereIn('name', ['SuperAdmin', 'System and Settings Manage'])
            ->pluck('id');

        $permissionIds = DB::table('permissions')
            ->whereIn('name', array_column($permissions, 'name'))
            ->where('guard_name', 'web')
            ->pluck('id');

        foreach ($roleIds as $roleId) {
            foreach ($permissionIds as $permId) {
                DB::table('role_has_permissions')->insertOrIgnore([
                    'permission_id' => $permId,
                    'role_id'       => $roleId,
                ]);
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        $names = [
            'medicine-products-list', 'medicine-products-create',
            'medicine-products-edit', 'medicine-products-delete',
        ];

        $ids = DB::table('permissions')->whereIn('name', $names)->pluck('id');
        DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('name', $names)->delete();
    }
};
