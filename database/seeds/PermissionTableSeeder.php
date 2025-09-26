<?php
use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\DB;
use \App\Repositories\Contracts\PermissionRepository;


class PermissionTableSeeder extends Seeder
{

    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('permissions')->truncate();

        $permission = [
            [
                'name' => 'role-list',
                'display_name' => 'Display Role Listing',
                'description' => 'See only Listing Of Role'
            ],
            [
                'name' => 'role-create',
                'display_name' => 'Create Role',
                'description' => 'Create New Role'
            ],
            [
                'name' => 'role-edit',
                'display_name' => 'Edit Role',
                'description' => 'Edit Role'
            ],
            [
                'name' => 'role-delete',
                'display_name' => 'Delete Role',
                'description' => 'Delete Role'
            ],
            [
                'name' => 'role-show',
                'display_name' => 'Show Role detail',
                'description' => 'Show Role detail'
            ],
            [
                'name' => 'user-list',
                'display_name' => 'Display User Listing',
                'description' => 'See only Listing Of User'
            ],
            [
                'name' => 'user-create',
                'display_name' => 'Create User',
                'description' => 'Create New User'
            ],
            [
                'name' => 'user-edit',
                'display_name' => 'Edit User',
                'description' => 'Edit User'
            ],
            [
                'name' => 'user-delete',
                'display_name' => 'Delete User',
                'description' => 'Delete User'
            ],
            [
                'name' => 'user-show',
                'display_name' => 'Show User detail',
                'description' => 'Show User detail'
            ],
            [
                'name' => 'permission-edit',
                'display_name' => 'Edit Permission',
                'description' => 'Edit Permission'
            ],
        ];

        foreach ($permission as $key => $value) {

            \App\Repositories\Entities\Permission::create($value);

        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
