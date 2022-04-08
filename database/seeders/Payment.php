<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Payment extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('debt_payment_log_products')->insert([
            'debt_id' => '1',
            'debt_pay_id' => '1',
            'date_log' => '2022/04/01',
            'money=> 10000000000'
        ]);
    }
}
