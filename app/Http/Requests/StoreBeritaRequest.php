<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeritaRequest extends FormRequest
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
            'image' => 'required',

            // Translations
            'translations' => 'required',
            'translations.id' => 'required',
            'translations.id.judul' => 'required|string|max:255',
            'translations.id.deskripsi' => 'required|string',

            'translations.en' => 'required',
            'translations.en.judul' => 'required|string|max:255',
            'translations.en.deskripsi' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'translations.id.judul.required' => 'Judul Berita dalam bahasa Indonesia wajib diisi',
            'translations.en.judul.required' => 'Judul Berita dalam bahasa Inggris wajib diisi',
            'translations.id.deskripsi.required' => 'Deskripsi dalam bahasa Indonesia wajib diisi',
            'translations.en.deskripsi.required' => 'Deskripsi dalam bahasa Inggris wajib diisi',
        ];
    }
}
