<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'max:255'],
            'email' => ['email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ];
    }


    public function messages(): array
    {
        return [
            'name.string' => 'يجب أن يكون الاسم عبارة عن نص صحيح.',
            'name.max' => 'الاسم طويل جداً، الحد الأقصى المسموح به هو 255 حرف.',

            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح (مثال: name@example.com).',
            'email.max' => 'البريد الإلكتروني طويل جداً، الحد الأقصى هو 255 حرف.',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل في النظام.',

            'password.confirmed' => 'كلمة المرور الجديدة غير متطابقة مع حقل تأكيد كلمة المرور.',
            'password.min' => 'يجب ألا تقل كلمة المرور الجديدة عن 8 أحرف أو أرقام لأمان حسابك.',
        ];
    }
}
