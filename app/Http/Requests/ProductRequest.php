<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'product' => 'required|array',
            'product.*.name' => 'required|string|max:255',
            'product.*.description' => 'nullable|string',
            'product.*.price' => 'required|numeric|min:0',
            'product.*.stock' => 'required|integer|min:0',
            'product.*.category_id' => 'nullable|exists:categories,id',
            'product.*.images' => 'nullable|array',
            'product.*.images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ];
    }

    public function messages()
    {
        return [
            'product.required' => 'Produk wajib diisi.',
            'product.*.name.required' => 'Nama produk wajib diisi.',
            'product.*.name.string' => 'Nama produk harus berupa teks.',
            'product.*.name.max' => 'Nama produk maksimal 255 karakter.',
            'product.*.description.string' => 'Deskripsi produk harus berupa teks.',
            'product.*.price.required' => 'Harga produk wajib diisi.',
            'product.*.price.numeric' => 'Harga produk harus berupa angka.',
            'product.*.price.min' => 'Harga produk minimal 0.',
            'product.*.stock.required' => 'Stok produk wajib diisi.',
            'product.*.stock.integer' => 'Stok produk harus berupa bilangan bulat.',
            'product.*.stock.min' => 'Stok produk minimal 0.',
            'product.*.category_id.exists' => 'Kategori produk tidak valid.',
            'product.*.images.array' => 'Gambar produk harus berupa array.',
            'product.*.images.*.image' => 'Setiap file harus berupa gambar.',
            'product.*.images.*.mimes' => 'Gambar harus berformat jpeg, png, jpg, gif, atau svg.',
            'product.*.images.*.max' => 'Ukuran gambar maksimal 5MB.',
        ];
    }
}
