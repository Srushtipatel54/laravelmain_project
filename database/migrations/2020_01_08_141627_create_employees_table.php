<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
             $table->increments('id');
			$table->integer('company_id');
			$table->integer('user_id');
			$table->integer('role_id');
			$table->string('department_id');
			$table->string('e_id');
			$table->string('role');
			$table->string('name');
			$table->string('email');
			$table->double('basic_salary');
			$table->string('joining_date');			
			$table->string('position');
			$table->string('releving_date');
			$table->text('releving_reason');
			$table->integer('status')->default(0)->comment('1 = Trainee, 2 = OnRoll, 3 = Relived');
			$table->longText('present_type');
			$table->integer('causal_leave');
			$table->string('leave_penulty');
			$table->integer('shift_id');
			$table->longText('icon_image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
