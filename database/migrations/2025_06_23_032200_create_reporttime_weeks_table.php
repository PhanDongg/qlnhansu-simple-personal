<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReporttimeWeeksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reporttime_weeks', function (Blueprint $table) {
            $table->id();
            $table->string('report_week_id');
            $table->string('task_id');
            $table->string('username');
            $table->decimal('spenttime', 8, 2);
            $table->decimal('spenttime_adjustment', 8, 2)->nullable();
          //  $table->timestamps(); // Optional: adds created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reporttime_weeks');
    }
}
