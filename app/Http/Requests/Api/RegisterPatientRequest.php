<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // مسموح لأي زائر بالتسجيل
    }

    public function rules(): array
    {
        return [
            'name'                   => 'required|string|max:255',
            'phone_number'           => 'required|digits:9|unique:users',
            'email'                  => 'nullable|string|email|max:255|unique:users',
            'password'               => 'required|string|min:8',
            'birth_day'              => 'required|date',
            'is_infectious'          => 'nullable|boolean',
            'gender'                 => 'required|in:male,female',
            'address'                => 'required|string|max:255',

            'name_companion'         => 'required|string|max:255',
            'phone_number_companion' => 'required|digits:9',
            'relation_companion'     => 'required|string|max:100',
        ];
    }
    public function messages(): array
    {
        return [
            // رسائل حقل الاسم
            'name.required' => 'يرجى إدخال اسم المريض.',
            'name.string'   => 'يجب أن يكون الاسم نصاً.',
            'name.max'      => 'يجب ألا يتجاوز الاسم 255 حرفاً.',

            // رسائل حقل رقم الجوال
            'phone_number.required' => 'يرجى إدخال رقم الجوال.',
            'phone_number.digits'   => 'يجب أن يتكون رقم الجوال من 9 أرقام بالضبط.',
            'phone_number.unique'   => 'رقم الجوال هذا مسجل لدينا مسبقاً.',

            // رسائل حقل البريد الإلكتروني
            'email.email'  => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.max'    => 'يجب ألا يتجاوز البريد الإلكتروني 255 حرفاً.',
            'email.unique' => 'البريد الإلكتروني هذا مسجل لدينا مسبقاً.',

            // رسائل حقل كلمة المرور
            'password.required' => 'يرجى إدخال كلمة المرور.',
            'password.min'      => 'يجب أن تتكون كلمة المرور من 8 أحرف أو أرقام على الأقل.',

            // رسائل تاريخ الميلاد
            'birth_day.required' => 'يرجى إدخال تاريخ الميلاد.',
            'birth_day.date'     => 'صيغة تاريخ الميلاد غير صحيحة.',

            // رسائل العدوى
            'is_infectious.boolean' => 'قيمة حقل الأمراض المعدية يجب أن تكون نعم أو لا (True/False).',

            // رسائل الجنس
            'gender.required' => 'يرجى تحديد الجنس.',
            'gender.in'       => 'الجنس يجب أن يكون (ذكر) أو (أنثى) فقط.',

            // رسائل العنوان
            'address.required' => 'يرجى إدخال العنوان.',
            'address.string'   => 'يجب أن يكون العنوان نصاً.',
            'address.max'      => 'يجب ألا يتجاوز العنوان 255 حرفاً.',

            // رسائل المرافق
            'name_companion.required'         => 'يرجى إدخال اسم المرافق.',
            'phone_number_companion.required' => 'يرجى إدخال رقم جوال المرافق.',
            'phone_number_companion.digits'   => 'يجب أن يتكون رقم جوال المرافق من 9 أرقام بالضبط.',
            'relation_companion.required'     => 'يرجى تحديد صلة القرابة للمرافق.',
        ];
    }
}
