<?php
namespace App\Services\dashboard\Setting;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    public function getSettingsArray()
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    public function getHomeSection()
    {
        return Setting::whereIn('key', ['site_logo', 'title', 'description','name_company'])->pluck('value', 'key');
    }

    public function updateHomeSection(Request $request)
    {
        $data = [
            'name_company' => ['ar'=> $request->name_company_ar, 'en' => $request->name_company_en],
            'title'        => ['ar' => $request->title_ar,  'en' => $request->title_en],
            'description'  => ['ar' => $request->description_ar,  'en' => $request->description_en],
        ];

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        if ($request->hasFile('site_logo')) {
            $old_logo = Setting::where('key', 'site_logo')->first();

            if ($old_logo && $old_logo->value && Storage::disk('public')->exists($old_logo->value)) {
                Storage::disk('public')->delete($old_logo->value);
            }

            $extension = $request->file('site_logo')->getClientOriginalExtension();

            $fileName = 'site_logo.' . $extension;

            $path = $request->file('site_logo')->storeAs('settings', $fileName, 'public');

            Setting::updateOrCreate(
                ['key' => 'site_logo'],
                ['value' => $path]
            );
        }

        return true;

    }


    public function getAboutSection()
    {
        return Setting::whereIn('key', ['about_text','about_image'])->pluck('value', 'key');
    }

    public function updateAboutSection(Request $request)
    {
            Setting::updateOrCreate(
                ['key' => 'about_text'],
                ['value' =>['ar' => $request->about_text_ar, 'en' => $request->about_text_en]]
            );

        if ($request->hasFile('about_image')) {
            $old_image = Setting::where('key', 'about_image')->first();
            if ($old_image && $old_image->value && Storage::disk('public')->exists($old_image->value)) {
                Storage::disk('public')->delete($old_image->value);
            }

            $extension = $request->file('about_image')->getClientOriginalExtension();

            $fileName = 'about.' . $extension;


            $path = $request->file('about_image')->storeAs('settings', $fileName, 'public');
            Setting::updateOrCreate(
                ['key' => 'about_image'],
                ['value' => $path]
            );
        }

        return true;
    }


    public function getSocialSection()
    {
        return Setting::whereIn('key',['instagramUrl','phone','whatsapp','linkedinUrl','facebookUrl'])->pluck('value','key');
    }

    public function updateSocialSection(Request $request)
    {
        $date = [
            'instagramUrl'=>$request->instagramUrl,
            'phone'=>$request->phone,
            'whatsapp'=>$request->whatsapp,
            'linkedinUrl'=>$request->linkedinUrl,
            'facebookUrl'=>$request->facebookUrl,
        ];

        foreach ($date as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return true;
    }

    public function getChooseUsSection()
    {
        return Setting::pluck('value', 'key');
    }

    public function updateChooseUsSection(Request $request)
    {
        $data = [
            // الميزة الأولى
            'feature_1_title' => ['ar' => $request->feature_1_title_ar, 'en' => $request->feature_1_title_en],
            'feature_1_desc'  => ['ar' => $request->feature_1_desc_ar, 'en' => $request->feature_1_desc_en],

            // الميزة الثانية
            'feature_2_title' => ['ar' => $request->feature_2_title_ar, 'en' => $request->feature_2_title_en],
            'feature_2_desc'  => ['ar' => $request->feature_2_desc_ar, 'en' => $request->feature_2_desc_en],

            // الميزة الثالثة
            'feature_3_title' => ['ar' => $request->feature_3_title_ar, 'en' => $request->feature_3_title_en],
            'feature_3_desc'  => ['ar' => $request->feature_3_desc_ar, 'en' => $request->feature_3_desc_en],

//            // الميزة الرابعة
//            'feature_4_title' => ['ar' => $request->feature_4_title_ar, 'en' => $request->feature_4_title_en],
//            'feature_4_desc'  => ['ar' => $request->feature_4_desc_ar, 'en' => $request->feature_4_desc_en],
//
//            // الميزة الخامسة
//            'feature_5_title' => ['ar' => $request->feature_5_title_ar, 'en' => $request->feature_5_title_en],
//            'feature_5_desc'  => ['ar' => $request->feature_5_desc_ar, 'en' => $request->feature_5_desc_en],
        ];

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        return true;
    }




}
