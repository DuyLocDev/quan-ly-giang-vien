<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBangCapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten_bang_cap' => 'required|max:50|unique:bangcap,ten_bang_cap',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_bang_cap.required' => 'Vui lòng nhập tên bằng cấp.',
            'ten_bang_cap.max' => 'Tên bằng cấp không được vượt quá 50 ký tự.',
            'ten_bang_cap.unique' => 'Tên bằng cấp đã tồn tại.',
        ];
    }
}
