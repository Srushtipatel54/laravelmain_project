<?php
/**
 * Created by PhpStorm.
 * User: Yiion-4
 * Date: 01-08-2019
 * Time: 03:55 PM
 */
use Illuminate\Database\Seeder;
class PresenttypesTableSeeder extends Seeder
{
    public function run()
    {
        \Illuminate\Support\Facades\DB::table('presenttypes')->truncate();
        $presenttypes = array(
            array('id' => 1,'leave_type' => 'FD' ,'limits' =>3 ,'time' => 8,'allowance' => 15),
            array('id' => 2,'leave_type' => 'SFD' ,'limits' =>3 ,'time' => 6,'allowance' => 10),
            array('id' => 3,'leave_type' => 'HD' ,'limits' => 3,'time' => 4,'allowance' => 10),
            array('id' => 4,'leave_type' => 'SHD' ,'limits' =>3 ,'time' => 2,'allowance' => 05),
            array('id' => 5,'leave_type' => 'AB' ,'limits' => 3,'time' => 0,'allowance' => 0),
            array('id' => 6,'leave_type' => 'CAB' ,'limits' => 1,'time' => 8,'allowance' => 0),
            array('id' => 7,'leave_type' => 'SUNDAY' ,'limits' => 5 ,'time' => 8,'allowance' => 0),
            array('id' => 8,'leave_type' => 'HOLIDAY' ,'limits' => 5,'time' => 8,'allowance' => 0),      
		);
        \Illuminate\Support\Facades\DB::table('presenttypes')->insert($presenttypes);
    }
}