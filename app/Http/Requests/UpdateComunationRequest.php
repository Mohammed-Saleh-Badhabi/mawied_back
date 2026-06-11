<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateComunationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'url'   => 'required|url',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'يرجى إدخال عنوان وسيلة التواصل.',
            'url.required'   => 'يرجى إدخال الرابط.',
            'url.url'        => 'يرجى إدخال رابط صحيح (مثل: https://example.com).',
        ];
    }
}
