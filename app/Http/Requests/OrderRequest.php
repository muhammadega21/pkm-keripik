<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'payment_method' => 'required|in:cash,transfer,dana',
            'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.qty' => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib diisi',
            'products.required' => 'Minimal satu produk harus ditambahkan',
            'products.*.id.exists' => 'Produk tidak valid',
            'products.*.qty.min' => 'Jumlah produk minimal 1',
            'payment_proof.mimes' => 'Bukti pembayaran harus berupa jpg, jpeg, png, atau pdf',
            'payment_proof.max' => 'Ukuran file maksimal 2MB',
        ];
    }
}
