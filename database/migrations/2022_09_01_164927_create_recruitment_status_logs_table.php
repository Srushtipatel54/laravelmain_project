<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateRecruitmentStatusLogsTable.
 */
class CreateRecruitmentStatusLogsTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('recruitment_status_logs', function(Blueprint $table) {
            $table->increments('id');
			$table->integer('company_id');
			$table->integer('candidate_id')->unsigned();;
			$table->integer('status_id')->unsigned();;
			$table->string('reason');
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
		Schema::drop('recruitment_status_logs');
	}
}
