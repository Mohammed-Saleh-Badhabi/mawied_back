<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGroupAppointmentRequest extends FormRequest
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
            'room_id' => 'required|exists:rooms,id',
            'patients_info_ids' => 'required|array|min:1',
            'patients_info_ids.*' => 'exists:patients_info,id',
            'nurse_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ];
    }
    /**
     * رسائل الخطأ المخصصة.
     */
    public function messages(): array
    {
        return [

            'room_id.required' => 'يرجى اختيار الغرفة أولاً.',
            'room_id.exists'   => 'الغرفة المحددة غير موجودة في النظام.',


            'patients_info_ids.required' => 'يرجى تحديد مريض واحد على الأقل.',
            'patients_info_ids.array'    => 'صيغة بيانات المرضى غير صحيحة.',
            'patients_info_ids.min'      => 'يجب إضافة مريض واحد على الأقل إلى هذه الغرفة.',


            'patients_info_ids.*.exists' => 'أحد المرضى المحددين غير مسجل في النظام.',


            'nurse_id.required' => 'يرجى تعيين ممرض لهذه الغرفة.',
            'nurse_id.exists'   => 'الممرض المحدد غير مسجل في النظام.',

            
            'notes.string' => 'الملاحظات يجب أن تكون عبارة عن نص.',
        ];
    }
}
