<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Room;
use Illuminate\Contracts\Validation\Validator;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $room = $this->route('room');

        return [
            'room_number' => [
                'required',
                'string',
                'max:50',
            ],
            'beds_count'    => 'required|integer|min:1|max:50',
            'day'           => 'required|in:saturday,sunday,monday,tuesday,wednesday,thursday',
            'appointment_time' => 'required|date_format:H:i',
            'is_infectious' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'room_number.unique' => 'رقم هذه الغرفة مجدول مسبقاً في نفس اليوم والفترة!',
            'room_number.required' => 'رقم الغرفة مطلوب.',
           

            'beds_count.required' => 'عدد الأسرة مطلوب.',
            'beds_count.min'      => 'أقل عدد أسرة هو 1.',
            'beds_count.max'      => 'أقصى عدد أسرة هو 50.',

            'day.required' => 'اليوم مطلوب.',
            'appointment_time.required' => 'الوقت مطلوب.',
            'appointment_time.date_format' => 'صيغة الوقت غير صحيحة.',
        ];
    }


    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $room = $this->route('room');

            if ($this->room_number && $this->day && $this->appointment_time) {
                $rooms = \App\Models\Room::where('room_number', $this->room_number)
                    ->where('day', $this->day)
                    ->where('id', '!=', $room->id)
                    ->get();

                $newTime = \Carbon\Carbon::createFromFormat('H:i', $this->appointment_time);

                foreach ($rooms as $r) {
                    $existingTime = \Carbon\Carbon::createFromFormat('H:i:s', $r->appointment_time);
                    if (abs($newTime->diffInMinutes($existingTime, false)) < 240) {
                        $validator->errors()->add('appointment_time', 'هذه الغرفة مجدولة مسبقاً في هذا اليوم ويتعارض وقتها مع الوقت المختار (يجب ترك 4 ساعات بين الجلسات).');
                        break;
                    }
                }
            }
        });
    }
}
