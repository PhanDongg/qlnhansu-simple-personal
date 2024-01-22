<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableEmployeePerformanceWeekly extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_performance_weekly', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id')->nullable();
            $table->string('name');
            $table->string('w1_out_reporttime')->nullable();
            $table->string('w1_out_spenttime')->nullable();
            $table->string('w1_pro_reporttime')->nullable();
            $table->string('w1_pro_spenttime')->nullable();

            $table->string('w2_out_reporttime')->nullable();
            $table->string('w2_out_spenttime')->nullable();
            $table->string('w2_pro_reporttime')->nullable();
            $table->string('w2_pro_spenttime')->nullable();

            $table->string('w3_out_reporttime')->nullable();
            $table->string('w3_out_spenttime')->nullable();
            $table->string('w3_pro_reporttime')->nullable();
            $table->string('w3_pro_spenttime')->nullable();

            $table->string('w4_out_reporttime')->nullable();
            $table->string('w4_out_spenttime')->nullable();
            $table->string('w4_pro_reporttime')->nullable();
            $table->string('w4_pro_spenttime')->nullable();

            $table->string('w5_out_reporttime')->nullable();
            $table->string('w5_out_spenttime')->nullable();
            $table->string('w5_pro_reporttime')->nullable();
            $table->string('w5_pro_spenttime')->nullable();

            $table->string('month')->nullable();
            $table->string('year')->nullable();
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
        Schema::dropIfExists('employee_performance_weekly');
    }
}
