<?php

use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\dashboard\Contact\ContactController;
use App\Http\Controllers\dashboard\Employee\EmployeeController;
use App\Http\Controllers\dashboard\Employee\PayrollController;
use App\Http\Controllers\dashboard\Setting\SettingController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function() {

    Route::get('/', [SettingController::class, 'index'])->name('landing');
    Route::resource('/contact-us', ContactController::class)->only(['store']);
});


Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth' ]
], function() {

    //dashboard
    Route::get('/dashboard', function () {
        return view('dashboard.dashboard');
    })->middleware(['verified'])->name('dashboard');

    Route::get('profile/admin', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('profile/admin', [ProfileController::class, 'update'])->name('admin.profile.update');

    //Employees
    Route::resource('Employees', EmployeeController::class);
    Route::get('/get-specializations/{section_id}', [EmployeeController::class, 'getSpecializations']);

    //landing page


    //Home
    Route::get('home_section',[SettingController::class,'getHomeSection'])->name('getHomeSection');
    Route::post('home_section',[SettingController::class,'updateHomeSection'])->name('updateHomeSection');

    //About
    Route::get('about_section',[SettingController::class,'getAboutSection'])->name('getAboutSection');
    Route::post('about_section',[SettingController::class,'updateAboutSection'])->name('updateAboutSection');

    //Social Media
    Route::get('social_section',[SettingController::class,'getSocialSection'])->name('getSocialSection');
    Route::post('social_section',[SettingController::class,'updateSocialSection'])->name('updateSocialSection');

    //Choose Us
    Route::get('chooseUs_section',[SettingController::class,'getChooseUsSection'])->name('getChooseUsSection');
    Route::post('chooseUs_section',[SettingController::class,'updateChooseUsSection'])->name('updateChooseUsSection');

    //contacts
    Route::resource('/contacts', ContactController::class)->except(['store']);

    //payrolls
    Route::resource('payrolls', PayrollController::class);
    Route::get('payrolls/get-salary/{employee_id}', [PayrollController::class, 'getBasicSalary']);
});

require __DIR__.'/auth.php';
