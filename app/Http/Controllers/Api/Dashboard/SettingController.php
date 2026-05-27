<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Services\dashboard\Setting\SettingService;

class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function getLandingSettings()
    {
        $data = $this->settingService->getSettingsArray();

        return response()->json([
            'success' => true,
            'message' => 'Landing settings retrieved successfully.',
            'data'    => $data
        ], 200);
    }

    public function getHomeSection()
    {
        $data = $this->settingService->getHomeSection();

        return response()->json([
            'success' => true,
            'message' => 'Landing settings retrieved successfully.',
            'data'    => $data,
        ],200);
    }


    public function updateHome(Request $request)
    {
        $this->settingService->updateHomeSection($request);

        return response()->json([
            'success' => true,
            'message' => 'Home section updated successfully.'
        ], 200);
    }


    public function updateAbout(Request $request)
    {
        $this->settingService->updateAboutSection($request);

        return response()->json([
            'success' => true,
            'message' => 'About section updated successfully.'
        ], 200);
    }


    public function updateSocial(Request $request)
    {
        $this->settingService->updateSocialSection($request);

        return response()->json([
            'success' => true,
            'message' => 'Social media section updated successfully.'
        ], 200);
    }


    public function updateChooseUs(Request $request)
    {
        $this->settingService->updateChooseUsSection($request);

        return response()->json([
            'success' => true,
            'message' => 'Choose Us section updated successfully.'
        ], 200);
    }


}
