<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGeneratesopsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('generatesops', function (Blueprint $table) {
            $table->increments('id');
			$table->integer('sop_id');
			$table->string('content');
			$table->string('revision_no');
			$table->date('generated_date');
			$table->date('applicable_date');
			$table->string('training_done');
			$table->string('annuxtures');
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
        Schema::dropIfExists('generatesops');
    }
}
