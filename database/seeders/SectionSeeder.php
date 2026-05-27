<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sections')->delete();

        $data =
            [
                ['ar' => 'مبرمجين', 'en' => 'Developers'],
                ['ar' => 'مصممين', 'en' => 'Designers'],
                ['ar' => 'إدارة', 'en' => 'Management'],
                ['ar' => 'تسويق', 'en' => 'Marketing'],
            ];

        foreach ($data as $da){
            Section::create(['name' => $da]);
        }
    }
}
