<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColTitleOnMails extends Migration
{
    public function up()
    {
        Schema::table('mails', function (Blueprint $table) {
            //
            $table->string('title')->default('Tiêu đề (trống)');
        });
    }

    public function down()
    {
        Schema::table('mails', function (Blueprint $table) {
            //
        });
    }
}
