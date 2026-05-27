<?php

namespace Database\Seeders;

use App\Models\Workplace;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkplacesSeeder extends Seeder
{


    public function run()
    {
        DB::table('workplaces')->delete();

        $workplaces = [
            ['ar'=>'من المقر','en'=>'Onsite'],
            ['ar'=>'عن بعد','en'=>'Online'],
            ['ar'=>'هجين','en'=>'Hybrid'],
        ];
        foreach ($workplaces as $workplace) {
            Workplace::create(['name' => $workplace]);
        }
    }
}
