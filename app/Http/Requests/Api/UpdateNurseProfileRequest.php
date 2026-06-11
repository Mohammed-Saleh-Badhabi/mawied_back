<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNurseProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'nurse';
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name'             => 'sometimes|required|string|max:255',
            'phone_number'     => ['sometimes', 'required', 'digits:9', Rule::unique('users')->ignore($userId)],
            'email'            => ['sometimes', 'nullable', 'email', Rule::unique('users')->ignore($userId)],
            'current_password' => ['required_with:password', 'string', 'current_password'], // 👈 التحقق التلقائي
            'password'         => 'sometimes|required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required_with'   => 'يرجى إدخال كلمة المرور الحالية لتغييرها.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.confirmed'               => 'تأكيد كلمة المرور غير متطابق.',
            'phone_number.unique'              => 'رقم الجوال مسجل مسبقاً لحساب آخر.',
        ];
    }
}
