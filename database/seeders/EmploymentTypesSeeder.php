<?php

namespace Database\Seeders;

use App\Models\EmploymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmploymentTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('employment_types')->truncate();

        $employment_types = [
            ['ar'=>'دوام كامل ','en'=>'Full-time'],
            ['ar'=>'دوام جزئي ','en'=>'Part-time'],
        ];


        foreach ($employment_types as $employment_type) {
            EmploymentType::create([
                'name' => $employment_type
            ]);
        }
    }
}
