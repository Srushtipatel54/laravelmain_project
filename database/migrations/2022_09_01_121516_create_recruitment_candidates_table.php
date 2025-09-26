<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateRecruitmentCandidatesTable.
 */
class CreateRecruitmentCandidatesTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('recruitment_candidates', function(Blueprint $table) {
            $table->increments('id');
			$table->integer('company_id');
			$table->integer('employee_id');
			$table->integer('unique_id');
			$table->integer('last_status_id');
			$table->string('name');
			$table->string('city');
			$table->integer('mobile');
			$table->integer('alternate_mobile')->nullable();
			$table->string('education');
			$table->string('photo');
			$table->date('birthdate');
			$table->enum('job_experiance', ['yes', 'no']);
			$table->string('experiance_detail')->nullable();
			$table->integer('aadharcard_no');
			$table->string('aadharcard_photo');
			$table->date('interview_date');
			$table->string('interview_type');
			$table->string('position');
			$table->integer('desired_salary')->nullable();
			$table->integer('discussed_salary');
			$table->string('interview_notes');
			$table->date('training_start_date');
			$table->integer('training_days')->nullable();;
			$table->string('refrence_person')->nullable();
			$table->string('interview_by');
			$table->enum('nda_signature', ['yes', 'no']);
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
		Schema::drop('recruitment_candidates');
	}
}
