<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StorePreparationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // 💡 السحر هنا: هذا السطر سيمنع أي شخص غير الممرض من تنفيذ هذا الطلب تلقائياً
        return $this->user() && $this->user()->role === 'nurse';
    }

    public function rules(): array
    {
        return [
            'appointment_id'        => 'required|exists:appointments,id',
            'is_prepared'           => 'required|boolean',
            'weight_before'         => 'nullable|numeric|min:10|max:300',
            'blood_pressure_before' => 'nullable|string|max:20',
            'weight_after'          => 'nullable|numeric|min:10|max:300',
            'blood_pressure_after'  => 'nullable|string|max:20',
            'notes'                 => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_id.required' => 'رقم الموعد مطلوب.',
            'appointment_id.exists'   => 'هذا الموعد غير موجود في النظام.',
            'is_prepared.required'    => 'يرجى تحديد حالة التحضير.',
            'is_prepared.boolean'     => 'قيمة التحضير يجب أن تكون نعم أو لا.',
            'weight_before.numeric'   => 'الوزن يجب أن يكون رقماً.',
            // ... يمكنك إضافة المزيد من الرسائل هنا
        ];
    }
}
