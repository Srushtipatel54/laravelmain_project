<?php

use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\DB;

class SuperAdminPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions=\App\Repositories\Entities\Permission::all();

        foreach ($permissions as $permission){

            $super_admin_permission=['role_id'=>1, 'permission_id'=>$permission->id];
            $exist = DB::table('permission_role')->where('role_id',1)->where('permission_id',$permission->id)->first();

            if (empty($exist)){
                DB::table('permission_role')->insert($super_admin_permission);
            }
        }
    }
}
