<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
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
    protected function prepareForValidation()
    {
        if (empty($this->email)) {
            $this->merge([
                'email' => null,
            ]);
        }
    }

   public function rules(): array
{
    $patientId = $this->route('patient');

    return [
        'name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('users', 'name')->ignore($patientId),
        ],

        'phone_number' => [
            'required',
            'digits:9',
            Rule::unique('users', 'phone_number')->ignore($patientId),
        ],

        'email' => [
            'nullable',
            'email',
            Rule::unique('users', 'email')->ignore($patientId),
        ],

        'password' => ['nullable', 'string', 'min:8', 'confirmed'],

        'birth_day' => ['required', 'date', 'before:today'],
        'gender' => ['required', 'in:male,female'],
        'address' => ['required', 'string'],

        'status' => ['required', 'in:active,inactive,recovered,traveling'],
        'is_infectious' => ['nullable', 'boolean'],

        'name_companion' => ['nullable', 'string'],
        'phone_number_companion' => ['nullable', 'string'],
        'relation_companion' => ['nullable', 'string'],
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
