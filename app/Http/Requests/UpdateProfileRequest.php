<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مصرح له بإجراء هذا الطلب.
     */
    public function authorize(): bool
    {
        return true; // تأكد من أنها true
    }

    /**
     * قواعد التحقق.
     */
    public function rules(): array
    {
        // جلب الـ ID الخاص بالمستخدم المسجل دخوله حالياً
        $userId = $this->user()->id;

        return [
            'name'             => 'required|string|max:255',
            'phone_number'     => 'required|string|unique:users,phone_number,' . $userId,
            'email'            => 'nullable|email|unique:users,email,' . $userId,
            'current_password' => 'nullable|required_with:password|current_password',
            'password'         => 'nullable|min:6|confirmed',
        ];
    }

    /**
     * رسائل الخطأ المخصصة.
     */
    public function messages(): array
    {
        return [
            'current_password.required_with'      => 'يرجى إدخال كلمة المرور الحالية لتتمكن من تغييرها.',
            'current_password.current_password'   => 'كلمة المرور الحالية غير صحيحة.',
            'password.confirmed'                  => 'كلمتا المرور غير متطابقتين.',
        ];
    }
}
