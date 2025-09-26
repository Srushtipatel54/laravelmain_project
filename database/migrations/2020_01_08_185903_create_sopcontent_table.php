<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSopcontentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sopcontent', function (Blueprint $table) {
            $table->increments('id');
			$table->integer('sop_id');
			$table->string('title');
			$table->string('content');
			$table->string('order');
			$table->integer('annuxtures_id');		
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
        Schema::dropIfExists('sopcontent');
    }
}
