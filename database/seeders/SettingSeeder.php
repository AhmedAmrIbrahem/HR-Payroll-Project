<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{

    public function run()
    {
        DB::table('settings')->truncate();

        $settings = [
            'name_company' => ['ar' => 'تعلم', 'en' => 'learn'],
            'site_logo'=>'settings/site_logo.png',
            'title' => ['ar' => 'مرحباً بكم في شركتنا', 'en' => 'Welcome to our company'],
            'description' => ['ar'=>'نحن شركة متخصصة في إدارة الموارد البشرية','en'=>'We are a company specialized in HR management'],
            'about_text' => ['ar' => 'متخصصون في جميع ادوات الموارد البشرية.', 'en' => 'Specialists in all human resources tools.'],
            'about_image'  => 'settings/about.png',
            'instagramUrl' => 'https://www.instagram.com/',
            'phone' => '+201018283280',
            'whatsapp' => 'https://web.whatsapp.com/',
            'linkedinUrl' => 'https://www.linkedin.com/',
            'facebookUrl' => 'https://www.facebook.com/',
            'footer_title' => ['ar'=> 'نظام إدارة الموارد البشرية الذكي لتنظيم وهيكلة بيانات المؤسسة بكل سهولة وأمان.','en'=>'Smart HR Management System to organize and structure enterprise data with ease and security.'],

            'feature_1_title' => ['ar' => 'الدعم الفني المتواصل', 'en' => 'Continuous Support'],
            'feature_1_desc'  => ['ar' => 'فريق محترف جاهز لخدمتكم والإجابة على استفساراتكم على مدار الساعة.', 'en' => 'A professional team ready to serve you and answer your inquiries around the clock.'],

            'feature_2_title' => ['ar' => 'حماية وأمان البيانات', 'en' => 'Data Security & Protection'],
            'feature_2_desc'  => ['ar' => 'نطبق أعلى معايير الأمان العالمية لضمان سرية وحماية بيانات مؤسستك.', 'en' => 'We apply the highest international security standards to ensure the confidentiality of your data.'],

            'feature_3_title' => ['ar' => 'سهولة الاستخدام', 'en' => 'Ease of Use'],
            'feature_3_desc'  => ['ar' => 'واجهات برمجية مرنة ومصممة بعناية لتجربة مستخدم سلسة ومريحة.', 'en' => 'Flexible and carefully designed interfaces for a smooth and comfortable user experience.'],

//            'feature_4_title' => ['ar' => 'تقارير وإحصائيات ذكية', 'en' => 'Smart Reports & Analytics'],
//            'feature_4_desc'  => ['ar' => 'لوحة تحكم تفاعلية توفر لك تقارير دقيقة لحظة بلحظة لدعم اتخاذ القرار.', 'en' => 'An interactive dashboard providing accurate, real-time reports to support decision making.'],
//
//            'feature_5_title' => ['ar' => 'تحديثات دورية مجانية', 'en' => 'Free Regular Updates'],
//            'feature_5_desc'  => ['ar' => 'نعمل باستمرار على تطوير النظام وإضافة ميزات جديدة تواكب تطلعاتكم.', 'en' => 'We constantly work on developing the system and adding new features that meet your expectations.'],
        ];

        foreach ($settings as $key => $value) {
            Setting::create([
                'key' => $key,
                'value' => $value,
            ]);

        }

    }
}
