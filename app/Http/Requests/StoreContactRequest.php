<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|regex:/^01[0125][0-9]{8}$/',
            'service_type' => 'required|integer|in:1,2',
            'message' => 'required|string|min:5',
            ];
    }

    public function messages()
    {
        return [
            'name.required' => app()->getLocale() == 'ar' ? 'الاسم بالكامل مطلوب.' : 'The full name field is required.',
            'email.required'=> app()->getLocale() == 'ar' ? 'البريد الإلكتروني مطلوب.' : 'The email address is required.',
            'email.email'   => app()->getLocale() == 'ar' ? 'صيغة البريد الإلكتروني غير صحيحة.' : 'The email address must be a valid email.',
            'phone.required' => app()->getLocale() == 'ar' ? 'رقم الهاتف مطلوب.' : 'The phone number is required.',
            'phone.regex'    => app()->getLocale() == 'ar' ? 'رقم الهاتف غير صحيح (يجب أن يكون رقم مصري مكون من 11 رقم).' : 'The phone number is invalid (Must be 11 digits starting with 01).',
            'service_type.required' => app()->getLocale() == 'ar' ? 'يجب اختيار نوع الخدمة.' : 'Please select a required service.',
            'service_type.in'       => app()->getLocale() == 'ar' ? 'نوع الخدمة المختار غير صحيح.' : 'The selected service type is invalid.',
            'message.required'      => app()->getLocale() == 'ar' ? 'تفاصيل الرسالة مطلوبة.' : 'The message details field is required.',
            'message.min'      => app()->getLocale() == 'ar' ? 'يجب أن تحتوي الرسالة على 5 حروف على الأقل.' : 'The message must be at least 5 characters.',
        ];
    }
}
