<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            ['name' => 'generics-list',          'group_name' => 'generics'],
            ['name' => 'generics-create',         'group_name' => 'generics'],
            ['name' => 'generics-edit',           'group_name' => 'generics'],
            ['name' => 'generics-delete',         'group_name' => 'generics'],
            ['name' => 'product-forms-list',      'group_name' => 'product-forms'],
            ['name' => 'product-forms-create',    'group_name' => 'product-forms'],
            ['name' => 'product-forms-edit',      'group_name' => 'product-forms'],
            ['name' => 'product-forms-delete',    'group_name' => 'product-forms'],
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

        // Assign all new permissions to the SuperAdmin role
        $superAdminRole = DB::table('roles')->where('name', 'SuperAdmin')->first();

        if ($superAdminRole) {
            $newPermissionIds = DB::table('permissions')
                ->whereIn('name', array_column($permissions, 'name'))
                ->where('guard_name', 'web')
                ->pluck('id');

            foreach ($newPermissionIds as $permId) {
                DB::table('role_has_permissions')->insertOrIgnore([
                    'permission_id' => $permId,
                    'role_id'       => $superAdminRole->id,
                ]);
            }
        }

        // Clear Spatie permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        $names = [
            'generics-list', 'generics-create', 'generics-edit', 'generics-delete',
            'product-forms-list', 'product-forms-create', 'product-forms-edit', 'product-forms-delete',
        ];

        $ids = DB::table('permissions')->whereIn('name', $names)->pluck('id');
        DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('name', $names)->delete();
    }
};
