<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
            'category' => 'required|array',
            'category.*.name' => 'required|string|max:255',
            'category.*.image' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'category.required' => 'Kategori wajib diisi.',
            'category.*.name.required' => 'Nama kategori wajib diisi.',
            'category.*.name.string' => 'Nama kategori harus berupa teks.',
            'category.*.name.max' => 'Nama kategori maksimal 255 karakter.',
            'category.*.image.image' => 'File harus berupa gambar.',
            'category.*.image.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'category.*.image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
