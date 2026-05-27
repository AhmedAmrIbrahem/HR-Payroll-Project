<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeStoreRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'Name_ar'=>'required|string',
            'Name_en'=>'required|string',
            'Email'=>'required|email|unique:employees',
            'phone'=>'required|numeric|unique:employees|digits:11',
            'password'=>'required|min:8',
            'emergency_phone'=>'required|numeric|digits:11',
            'address'=>'required',
            'appointment_date'=>'required|date',
            'national_number'=>'required|numeric|digits:14',
            'age'=>'required|numeric|min:13',
            'date_of_birth'=>'required',
            'Nationality'=>'required',
            'specialization_id'=>'required',
            'section_id'=>'required',
            'gender_id'=>'required',
            'job_grade_id'=>'required',
            'workplace_id'=>'required',
            'Photo'=>'mimes:jpeg,jpg,png|max:2048',
            'attachments' => 'required|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf|max:2048'
        ];
    }

    public function messages(){
        return [
            //
        ];
    }
}
