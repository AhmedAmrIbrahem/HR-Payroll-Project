<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePayrollRequest extends FormRequest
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
            'employee_id'          => 'required|exists:employees,id',
            'month'                => 'required|integer|between:1,12',
            'year'                 => 'required|integer|min:2026',
            'overtime_hours'       => 'nullable|numeric|min:0',
            'double_days'          => 'nullable|integer|min:0',
            'allowances'           => 'nullable|numeric|min:0',
            'bonuses'              => 'nullable|numeric|min:0',
            'deductions'           => 'nullable|numeric|min:0',
            'insurance_deductions' => 'nullable|numeric|min:0',
            'notes'                => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        if (app()->getLocale() == 'ar') {
            return [
                'employee_id.required' => 'يجب اختيار الموظف أولاً.',
                'employee_id.exists'   => 'الموظف المختار غير موجود بالسجلات.',
                'month.required'       => 'حقل الشهر إجباري.',
                'month.between'        => 'يجب أن يكون الشهر بين 1 و 12.',
                'year.required'        => 'حقل السنة إجباري.',
                'year.min'             => 'لا يمكن اعتماد مسير لسنوات سابقة.',
            ];
        }

        return [];
    }
}
