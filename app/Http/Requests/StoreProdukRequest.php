<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'kategori_ids' => 'nullable|array',
            'kategori_ids.*' => 'exists:kategori,id',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,web|max:2048',

            // Translations
            'translations' => 'required|array',
            'translations.id' => 'required|array',
            'translations.id.nama' => 'required|string|max:255',
            'translations.id.slug' => 'nullable|string|max:255|unique:produk_translations,slug',
            'translations.id.deskripsi' => 'required|string',
            'translations.id.manfaat' => 'nullable|array',

            'translations.en' => 'required|array',
            'translations.en.nama' => 'required|string|max:255',
            'translations.en.slug' => 'nullable|string|max:255|unique:produk_translations,slug',
            'translations.en.deskripsi' => 'required|string',
            'translations.en.manfaat' => 'nullable|array',
        ];
    }

    public function messages()
    {
        return [
            'translations.id.nama.required' => 'Nama produk dalam bahasa Indonesia wajib diisi',
            'translations.en.nama.required' => 'Nama produk dalam bahasa Inggris wajib diisi',
            'translations.id.deskripsi.required' => 'Deskripsi dalam bahasa Indonesia wajib diisi',
            'translations.en.deskripsi.required' => 'Deskripsi dalam bahasa Inggris wajib diisi',
        ];
    }
}
