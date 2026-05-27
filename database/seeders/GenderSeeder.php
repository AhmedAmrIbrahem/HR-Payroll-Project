<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{

    public function run()
    {
        DB::table('genders')->delete();

        $genders = [
            ['ar'=>'ذكر','en'=>'male'],
            ['ar'=>'انثي','en'=>'Female'],
        ];
        foreach($genders as $gender){
            Gender::create(['name'=>$gender]);
        }
    }
}
