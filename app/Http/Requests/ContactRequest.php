<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required|min:3',
            'message'=>'required|min:3|max:100'
        ];
    }

    public function messages()
{
    return [
        'name.required' => 'الاسم مطلوب',
        'name.alpha' => 'الاسم يجب أن يحتوي على حروف فقط',
        'name.min' => 'الاسم يجب أن يكون 3 أحرف على الأقل',
        'message.max' => 'الرسالة يجب أن لا تتجاوز 100 حرف على الأكتر',
        'message.required' => 'الرسالة مطلوبة',
        'message.min' => 'الرسالة قصيرة جدًا'
    ];
}
}
