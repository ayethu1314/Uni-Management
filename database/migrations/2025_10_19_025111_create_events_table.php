<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('academic_id')->nullable();
            $table->string('name');
            $table->string('description');
            $table->date('date');
            $table->string('location');
            $table->string('event_image')->nullable();
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('academic_id')->references('id')->on('academics')->onDelete('set null');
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
        Schema::dropIfExists('events');
    }
}
