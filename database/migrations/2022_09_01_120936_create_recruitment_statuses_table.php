<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateRecruitmentStatusesTable.
 */
class CreateRecruitmentStatusesTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('recruitment_statuses', function(Blueprint $table) {
            $table->increments('id');
			$table->integer('company_id');
			$table->string('title');
			$table->string('required_old_status');
			$table->softDeletes();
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
		Schema::drop('recruitment_statuses');
	}
}
