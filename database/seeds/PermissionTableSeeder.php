<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('role_has_permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        $data = [
            'product' => [
                'guard_name' => 'admin',
                'name' => 'product.*',
                'display_name' => 'Sản phẩm',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'product',
                        'display_name' => 'Quản lý sản phẩm',
                        'level' => 2
                    ]
                ]
            ],
            'product-gallery' => [
                'guard_name' => 'admin',
                'name' => 'product-gallery.*',
                'display_name' => 'Thư viện ảnh',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'product-gallery',
                        'display_name' => 'Quản lý thư viện ảnh',
                        'level' => 2
                    ]
                ]
            ],
            'slider' => [
                'guard_name' => 'admin',
                'name' => 'product-gallery.*',
                'display_name' => 'Slider',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'product-gallery',
                        'display_name' => 'Quản lý slider',
                        'level' => 2
                    ]
                ]
            ],
            'category' => [
                'guard_name' => 'admin',
                'name' => 'category.*',
                'display_name' => 'Danh mục',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'category',
                        'display_name' => 'Quản lý danh mục',
                        'level' => 2
                    ]
                ]
            ],
            'contact' => [
                'guard_name' => 'admin',
                'name' => 'contact.*',
                'display_name' => 'Contact',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'contact',
                        'display_name' => 'Quản lý contact',
                        'level' => 2
                    ]
                ]
            ],
            'user' => [
                'guard_name' => 'admin',
                'name' => 'user.*',
                'display_name' => 'Khách hàng ',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'user',
                        'display_name' => 'Xem danh sách khách hàng ',
                        'level' => 2
                    ]
                ]
            ],
            'staff' => [
                'guard_name' => 'admin',
                'name' => 'staff.*',
                'display_name' => 'Quản lý nhân viên',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'staff',
                        'display_name' => 'Quản lý nhân viên',
                        'level' => 2
                    ]
                ]
            ],
            'blog' => [
                'guard_name' => 'admin',
                'name' => 'blog.*',
                'display_name' => 'Quản lý Blog',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'blog',
                        'display_name' => 'Quản lý Blog',
                        'level' => 2
                    ]
                ]
            ],
            'role' => [
                'guard_name' => 'admin',
                'name' => 'role.*',
                'display_name' => 'Quản lý vai trò ',
                'parent_id' => null,
                'level' => 1,
                'childs' => [
                    [
                        'guard_name' => 'admin',
                        'name' => 'role.show',
                        'display_name' => 'Xem danh sách vai trò',
                        'level' => 2
                    ],
                    [
                        'guard_name' => 'admin',
                        'name' => 'role.create',
                        'display_name' => 'Thêm mới vai trò',
                        'level' => 2
                    ],
                    [
                        'guard_name' => 'admin',
                        'name' => 'role.edit',
                        'display_name' => 'Chỉnh sửa vai trò',
                        'level' => 2
                    ],
                    [
                        'guard_name' => 'admin',
                        'name' => 'role.delete',
                        'display_name' => 'Xóa vai trò',
                        'level' => 2
                    ],
                ]
            ],

        ];
        try{
            foreach($data as $module)
            {
                $childs = $module['childs'];
                unset($module['childs']);
                $parent = Permission::create($module);
                if($parent){
                    foreach($childs as $permission){
                        $permission['parent_id'] = $parent->id;
                        $create = Permission::create($permission);
                        if(!$create){
                            throw new \Exception('Create permission fail');
                        }
                    }
                }else{
                    throw new \Exception('Create permission parent fail');
                }
            }
            DB::commit();
            echo "Create permission success";
        }catch(\Exception $e){
            DB::rollBack();
            echo $e->getMessage();
        }
    }
}
