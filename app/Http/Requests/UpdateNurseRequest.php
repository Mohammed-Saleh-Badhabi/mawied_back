<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNurseRequest extends FormRequest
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
        $id = $this->route('nurse') ?? $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')->ignore($id),
            ],

            'phone_number' => [
                'required',
                'digits:9',
                Rule::unique('users', 'phone_number')->ignore($id),
            ],

            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($id),
            ],

            'is_active' => 'required|in:0,1',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'      => 'يرجى إدخال اسم الممرض.',
            'name.unique'        => 'هذا الاسم مسجل مسبقاً.',
            'phone_number.required' => 'رقم الهاتف مطلوب.',
            'phone_number.digits' => 'يجب أن يتكون رقم الهاتف من 9 أرقام فقط.',
            'phone_number.unique' => 'رقم الهاتف هذا مسجل مسبقاً.',
            'email.email'        => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique'       => 'هذا البريد الإلكتروني مستخدم بالفعل.',
            'is_active.required' => 'حالة التفعيل مطلوبة.',
            'is_active.in'       => 'قيمة حالة التفعيل يجب أن تكون 0 أو 1.',
        ];
    }
}
