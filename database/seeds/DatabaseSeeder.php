<?php

use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\Hash;
use \App\Repositories\Entities\User;
use \App\Repositories\Entities\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Illuminate\Database\Eloquent\Model::unguard();

        $password = Hash::make('h{@9su}ad{rms][17min');
        $user = [
            'name' => 'Super Admin',
            'role' => 'Admin',
            'email' => 'superadmin@kachhua.com',
            'password' => $password,
            'activated' => 1
        ];
        $super_admin = User::create($user);

        $roles = [
            ['id' => 1, 'name' => 'super_admin', 'display_name' => 'Super Admin', 'description' => 'Super Admin'],
            ['id' => 2, 'name' => 'manager', 'display_name' => 'Manager', 'description' => 'Manager'],
            ['id' => 3, 'name' => 'employee', 'display_name' => 'Employee', 'description' => 'Employee'],
			['id' => 4, 'name' => 'company', 'display_name' => 'Company', 'description' => 'Company'],
            ];
        foreach ($roles as $role){
            Role::create($role);
        }

        $role_user = ['role_id'=>1, 'user_id'=>$super_admin->id];
        \Illuminate\Support\Facades\DB::table('role_user')->insert($role_user);

        $this->call(PermissionTableSeeder::class);
        $this->call(SuperAdminPermissionSeeder::class);
        $this->call(LeadStatusSeeder::class);
        $this->call(LeadSourceSeeder::class);
        $this->call(LeadForSeeder::class);
        $this->call(LeadActivityTypeSeeder::class);
        $this->call(CountriesTableSeeder::class);
        $this->call(StatesTableSeeder::class);
    }
}
