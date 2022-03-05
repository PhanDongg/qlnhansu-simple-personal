<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'group' => 1,
            'status' => \App\Models\User::STATUS_ACTIVE,
            'password' => \Illuminate\Support\Facades\Hash::make('123456'),
        ]);
    }
}
