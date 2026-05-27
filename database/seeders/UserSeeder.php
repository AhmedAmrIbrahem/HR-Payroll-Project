<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run()
    {
        DB::table('users')->delete();

        User::create([
            'name'=>'Ahmed Amr',
            'email'=>'Ahmedamrmedo58@gmail.com',
            'password'=>Hash::make('123456789')
        ]);
    }
}
