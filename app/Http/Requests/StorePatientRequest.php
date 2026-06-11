<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|unique:users,name|string|max:255',
            'phone_number' => 'required|digits:9|unique:users,phone_number',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'birth_day' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'address' => 'required|string',
            'name_companion' => 'required|string',
            'phone_number_companion' => 'required|string',
            'relation_companion' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            
            'name.required'      => 'يرجى إدخال اسم المريض.',
            'name.unique'        => 'هذا الاسم مسجل مسبقاً.',

            'phone_number.required' => 'رقم الهاتف مطلوب.',
            'phone_number.digits'   => 'يجب أن يتكون رقم الهاتف من 9 أرقام فقط.',
            'phone_number.unique'   => 'رقم الهاتف هذا مسجل مسبقاً.',

            'email.email'        => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique'       => 'هذا البريد الإلكتروني مستخدم بالفعل.',

            'password.required'  => 'كلمة المرور مطلوبة.',
            'password.min'       => 'كلمة المرور يجب ألا تقل عن 6 أحرف.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',

            'birth_day.required' => 'يرجى إدخال تاريخ الميلاد.',
            'birth_day.date'     => 'يجب أن يكون تاريخ الميلاد بصيغة صحيحة.',
            'birth_day.before'   => 'يجب أن يكون تاريخ الميلاد قبل اليوم.',

            'gender.required'    => 'يرجى تحديد الجنس.',
            'gender.in'          => 'القيمة المحددة للجنس غير صحيحة.',

            'address.required'   => 'يرجى إدخال العنوان.',

            'name_companion.required' => 'يرجى إدخال اسم المرافق.',
            'phone_number_companion.required' => 'يرجى إدخال رقم هاتف المرافق.',
            'relation_companion.required' => 'يرجى تحديد صلة القرابة للمرافق.',
        ];
    }
}
