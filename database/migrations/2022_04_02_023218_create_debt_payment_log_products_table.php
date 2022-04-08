<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebtPaymentLogProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('debt_payment_log_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('debt_id');
            $table->unsignedInteger('debt_pay_id');
            $table->date('date_log');
            $table->float('money',10,2);
            $table->foreign('debt_id')->references('id')->on('debts');
            $table->foreign('debt_pay_id')->references('id')->on('debt_pays');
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
        Schema::dropIfExists('debt_payment_log_products');
    }
}
