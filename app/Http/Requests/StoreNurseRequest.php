<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreNurseRequest extends FormRequest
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
        'name'         => 'unique:users,name|required|string|max:255',
        'phone_number' => 'required|digits:9|unique:users,phone_number',
        'email'        => 'nullable|email|unique:users,email',
        'password'     => 'required|string|min:6|confirmed',
    ];
}

public function messages(): array
{
    return [
        'name.unique'        => 'هذا الاسم مسجل مسبقاً.',
        'name.required'      => 'يرجى إدخال اسم الممرض.',
        'phone_number.digits'=> 'يجب أن يتكون رقم الهاتف من 9 أرقام فقط.',
        'phone_number.required' => 'رقم الهاتف مطلوب.',
        'phone_number.unique'=> 'رقم الهاتف هذا مسجل مسبقاً.',
        'email.email'        => 'يرجى إدخال بريد إلكتروني صحيح.',
        'email.unique'       => 'هذا البريد الإلكتروني مستخدم بالفعل.',
        'password.required'  => 'كلمة المرور مطلوبة.',
        'password.min'       => 'كلمة المرور يجب ألا تقل عن 6 أحرف.',
        'password.confirmed'    => 'كلمتا المرور غير متطابقتين.',
    ];
}
}
