<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['sometimes', 'required', 'string', 'max:200'],
            'penulis' => ['sometimes', 'required', 'string', 'max:100'],
            'penerbit' => ['sometimes', 'required', 'string', 'max:100'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'min:1901', 'max:' . date('Y')],
            'stok' => ['sometimes', 'required', 'integer', 'min:0', 'max:100000'],
            // Kirim file baru untuk mengganti sampul lama
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'cover.mimes' => 'Format sampul harus jpg, jpeg, atau png.',
            'cover.uploaded' => 'Sampul gagal diunggah, pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
