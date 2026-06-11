<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientProfileRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مصرح له بعمل هذا الطلب
     */
    public function authorize(): bool
    {
        // نرجع true لأننا نعتمد على الـ Middleware (auth:sanctum) في حماية المسار
        return true;
    }

    /**
     * قواعد الفلديشن
     */
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name'                   => 'sometimes|required|string|max:255',
            'phone_number'           => ['sometimes', 'required', 'digits:9', Rule::unique('users')->ignore($userId)],
            'email'                  => ['sometimes', 'nullable', 'email', Rule::unique('users')->ignore($userId)],


            'current_password'       => ['required_with:password', 'string', 'current_password'],
            'password'               => 'sometimes|required|string|min:8|confirmed',

            'birth_day'              => 'sometimes|required|date',
            'address'                => 'sometimes|required|string|max:255',
            'name_companion'         => 'sometimes|required|string|max:255',
            'phone_number_companion' => 'sometimes|required|digits:9',
            'relation_companion'     => 'sometimes|required|string|max:100',
        ];
    }

    /**
     * (اختياري) تخصيص رسائل الخطأ لتكون بالعربية إذا لم تكن تستخدم ملفات الترجمة
     */
   public function messages(): array
    {
        return [

            'name.required' => 'يرجى إدخال اسم المريض.',
            'name.string'   => 'يجب أن يكون الاسم نصاً.',
            'name.max'      => 'يجب ألا يتجاوز الاسم 255 حرفاً.',


            'phone_number.required' => 'يرجى إدخال رقم الجوال.',
            'phone_number.digits'   => 'يجب أن يتكون رقم الجوال من 9 أرقام بالضبط.',
            'phone_number.unique'   => 'رقم الجوال هذا مسجل لحساب آخر.',


            'email.email'  => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'البريد الإلكتروني هذا مسجل لحساب آخر.',


            'current_password.required_with'   => 'يرجى إدخال كلمة المرور الحالية لتتمكن من تعيين كلمة مرور جديدة.',
            'current_password.current_password'=> 'كلمة المرور الحالية التي أدخلتها غير صحيحة.',

            'password.required'  => 'يرجى إدخال كلمة المرور الجديدة.',
            'password.min'       => 'يجب أن تتكون كلمة المرور من 8 أحرف أو أرقام على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',


            'birth_day.required' => 'يرجى إدخال تاريخ الميلاد.',
            'birth_day.date'     => 'صيغة تاريخ الميلاد غير صحيحة.',


            'address.required' => 'يرجى إدخال العنوان.',
            'address.string'   => 'يجب أن يكون العنوان نصاً.',
            'address.max'      => 'يجب ألا يتجاوز العنوان 255 حرفاً.',

            
            'name_companion.required'         => 'يرجى إدخال اسم المرافق.',
            'name_companion.max'              => 'يجب ألا يتجاوز اسم المرافق 255 حرفاً.',

            'phone_number_companion.required' => 'يرجى إدخال رقم جوال المرافق.',
            'phone_number_companion.digits'   => 'يجب أن يتكون رقم جوال المرافق من 9 أرقام بالضبط.',

            'relation_companion.required'     => 'يرجى تحديد صلة القرابة للمرافق.',
            'relation_companion.max'          => 'يجب ألا تتجاوز صلة القرابة 100 حرف.',
        ];
    }
}
