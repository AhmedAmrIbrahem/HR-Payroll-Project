<?php

namespace Database\Seeders;

use App\Models\JobGrade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobGradeSeeder extends Seeder
{


    public function run()
    {
        DB::table('job_grades')->delete();

        $data =
            [
                ['ar' => 'مبتدئ', 'en' => 'Junior'],
                ['ar' => 'متوسط الخبرة', 'en' => 'Mid Level'],
                ['ar' => 'خبير', 'en' => 'Senior'],
                ['ar' => 'قائد فريق', 'en' => 'Team Leader'],
            ];

        foreach ($data as $d) {
            JobGrade::create(['name' => $d]);
        }
    }
}
