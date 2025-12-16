<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;

class AddPermissionPasswordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permission = [
            'guard_name' => 'admin',
            'name' => 'staff.password',
            'display_name' => 'Đổi mật khẩu',
            'level' => 2
        ];
        $permissionParent = Permission::where('name', 'staff.*')->first();
        $permission['parent_id'] = $permissionParent->id;
        if(!Permission::where('name', $permission['name'])->first()) {
            $permissionPassword = Permission::create($permission);
        }else{
            $permissionPassword = Permission::where('name', $permission['name'])->first();
        }
        $superRole = Role::where('name', 'superAdmin')->first();
        $data = [
            'role_id' => $superRole->id,
            'permission_id' => $permissionPassword->id
        ];
        \DB::table('role_has_permissions')->insert($data);
        $admin = Admin::where('email', 'admin1@gmail.com')->first();
        if ($admin) {
            $admin->assignRole('superAdmin');
        }
    }
}
