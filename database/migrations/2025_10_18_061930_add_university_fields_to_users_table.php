<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniversityFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
        $table->unsignedBigInteger('department_id')->nullable()->after('id');
        $table->unsignedBigInteger('academic_id')->nullable()->after('department_id');
        $table->string('role')->default('admin')->nullable()->after('password');
        $table->string('profile_image')->nullable();
        $table->string('roll_no')->nullable();
        $table->string('father_name')->nullable();
        $table->string('gender')->nullable();
        $table->string('nrc')->nullable();
        $table->string('phone')->nullable();
        $table->integer('age')->nullable();
        $table->string('address')->nullable();

        $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        $table->foreign('academic_id')->references('id')->on('academics')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['department_id']);
        $table->dropForeign(['academic_id']);
        $table->dropColumn([
            'department_id', 'academic_id', 'role', 'roll_no', 'father_name',
            'gender', 'nrc', 'phone', 'age', 'address'
        ]);
        });
    }
}
