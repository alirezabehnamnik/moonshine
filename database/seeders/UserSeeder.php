<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
          'name' => 'Reysa',
          'family' => 'Reysa',
          'email' => 'Alirezabehnamnik@gmail.com',
          'steam_id' => 'STEAM_1:0:219538815',
          'password' => Hash::make('13751376@'),
      ]);
    }
}
