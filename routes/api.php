<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Dashboard\SettingController;
use App\Http\Controllers\Api\Employee\EmployeeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/




Route::get('/landing-settings', [SettingController::class, 'getLandingSettings']);

Route::get('/home-section', [SettingController::class, 'getHomeSection']);


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {


    Route::post('settings/home', [SettingController::class, 'updateHome']);
    Route::post('settings/about', [SettingController::class, 'updateAbout']);
    Route::post('settings/social', [SettingController::class, 'updateSocial']);
    Route::post('settings/choose-us', [SettingController::class, 'updateChooseUs']);

    // الموظفين (Employees API)
    Route::apiResource('employees', EmployeeController::class);
    Route::get('/get-specializations/{section_id}', [EmployeeController::class, 'getSpecializations']);

});

