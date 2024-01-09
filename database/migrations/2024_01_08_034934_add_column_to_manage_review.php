<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToManageReview extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('manage_review', function (Blueprint $table) {
            $table->string('average_annual_salary')->nullable();
            $table->string('management_allowance')->nullable();
            $table->string('total_annual_leave')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manage_review', function (Blueprint $table) {

        });
    }
}
