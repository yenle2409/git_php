<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Admin;

class AdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            $roleData = [
                'guard_name' => 'admin',
                'name' => 'superAdmin',
                'display_name' => 'Super Administrator',
                'allowed_scope' => 1,
            ];
            $role = Role::create($roleData);
            $permissions = Permission::all();
            foreach ($permissions as $permission) {
                $data = [
                    'role_id' => $role->id,
                    'permission_id' => $permission->id
                ];
                \DB::table('role_has_permissions')->insert($data);
            }
            $admin = Admin::where('email', 'phamhoang0098@gmail.com')->first();
            if ($admin) {
                $admin->assignRole('superAdmin');
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}
