<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ApiLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login'    => 'required|string',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'login.required'    => 'حقل البريد الإلكتروني أو رقم الجوال مطلوب.',
            'login.string'      => 'يجب أن يكون حقل الدخول نصاً.',

            'password.required' => 'يرجى إدخال كلمة المرور.',
            'password.string'   => 'يجب أن تكون كلمة المرور نصاً.',
        ];
    }
}
