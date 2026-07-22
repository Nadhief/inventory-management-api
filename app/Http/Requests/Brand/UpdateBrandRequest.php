<?php

namespace App\Http\Requests\Brand;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('brand');

        return [

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('brands', 'code')->ignore($id),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('brands', 'name')->ignore($id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'boolean',
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode brand wajib diisi.',
            'code.unique' => 'Kode brand sudah digunakan.',

            'name.required' => 'Nama brand wajib diisi.',
            'name.unique' => 'Nama brand sudah digunakan.',
        ];
    }
}
