<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Specialization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $id_dv = Section::where('name->ar','مبرمجين')->first()->id;
        $id_ds = Section::where('name->ar','مصممين')->first()->id;
        $id_manag = Section::where('name->ar','إدارة')->first()->id;
        $id_mark = Section::where('name->ar','تسويق')->first()->id;


        $specializations =
            [
                // تطوير برمجيات
                ['ar'=>'مطور واجهة (فرونت إيند)','en'=>'Frontend Developer','section_id'=>$id_dv],
                ['ar' => 'مطور خلفية (باك إند)', 'en' => 'Backend Developer', 'section_id' => $id_dv],
                ['ar' => 'مطور تطبيقات موبايل', 'en' => 'Mobile App Developer', 'section_id' => $id_dv],
                ['ar' => 'مختبر برمجيات', 'en' => 'Software Testing', 'section_id' => $id_dv],

                // تصميم
                ['ar' => 'مصمم واجهات وتجربة مستخدم', 'en' => 'UI/UX Designer', 'section_id' => $id_ds],
                ['ar' => 'مصمم جرافيك', 'en' => 'Graphic Designer', 'section_id' => $id_ds],

                // إدارة
                ['ar' => 'محاسب', 'en' => 'Accountant', 'section_id' => $id_manag],
                ['ar' => 'الموارد البشرية', 'en' => 'Human Resources', 'section_id' => $id_manag],

                // تسويق
                ['ar' => 'مسوّق رقمي', 'en' => 'Digital Marketer', 'section_id' => $id_mark],
                ['ar' => 'مسوّق محتوى', 'en' => 'Content Marketer', 'section_id' => $id_mark],
            ];

        foreach ($specializations as $specialization) {
            Specialization::create([
                'name' => [
                    'ar' => $specialization['ar'],
                    'en' => $specialization['en'],
                ],
                'section_id' => $specialization['section_id'],
            ]);
        }
    }
}
