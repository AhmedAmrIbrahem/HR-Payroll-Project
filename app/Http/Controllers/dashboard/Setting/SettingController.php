<?php

namespace App\Http\Controllers\dashboard\Setting;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Services\dashboard\Setting\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{

    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        $settings = $this->settingService->getSettingsArray();
        $employees = Employee::where('status', 1)->get();
        return view('landing.landing', compact('settings', 'employees'));
    }

    public function getHomeSection()
    {
        $settings =  $this->settingService->getHomeSection();
        return view('dashboard.landing.home_section', compact('settings'));
    }

    public function updateHomeSection(Request $request)
    {
        $this->settingService->updateHomeSection($request);
        toastr()->success(trans('messages.update'));
        return redirect()->back();
    }


    public function getAboutSection()
    {
        $settings =  $this->settingService->getAboutSection();
        return view('dashboard.landing.about_section', compact('settings'));
    }

    public function updateAboutSection(Request $request)
    {
       $this->settingService->updateAboutSection($request);
        toastr()->success(trans('messages.update'));
        return redirect()->back();
    }

    public function getSocialSection()
    {
        $settings =  $this->settingService->getSocialSection();
        return view('dashboard.landing.social_section', compact('settings'));
    }

    public function updateSocialSection(Request $request)
    {
        $this->settingService->updateSocialSection($request);
        toastr()->success(trans('messages.update'));
        return redirect()->back();
    }

    public function getChooseUsSection()
    {
        $settings =  $this->settingService->getChooseUsSection();
        return view('dashboard.landing.chooseUs_section', compact('settings'));
    }

    public function updateChooseUsSection(Request $request)
    {
        $this->settingService->updateChooseUsSection($request);
        toastr()->success(trans('messages.update'));
        return redirect()->back();
    }

}
