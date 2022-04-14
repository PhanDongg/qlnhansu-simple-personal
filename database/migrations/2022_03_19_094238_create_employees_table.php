<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            $table->string('name');
            $table->string('position');
            $table->string('phone');
            $table->date('date_of_birth');
            $table->string('email')->unique();
            $table->string('sex',6);
            $table->string('type_of_employee');
            $table->string('account_name');
            $table->string('account_number');
            $table->string('branch');
            $table->string('username')->unique();
            $table->string('password');
            $table->date('apprentice_day')->nullable();
            $table->date('probation_day')->nullable();
            $table->date('official_day')->nullable();
            $table->string('status');
            $table->date('quit_job_day')->nullable();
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
