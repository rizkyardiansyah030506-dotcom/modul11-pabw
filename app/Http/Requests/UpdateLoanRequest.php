<?php

namespace App\Http\Requests;

use App\Models\Loan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'book_id' => ['sometimes', 'required', 'integer', 'exists:books,id'],
            'tanggal_pinjam' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'tanggal_kembali' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'status' => ['sometimes', 'required', 'in:Dipinjam,Dikembalikan'],
        ];
    }

    // Tanggal kembali tidak boleh lebih awal dari tanggal pinjam,
    // termasuk jika hanya salah satu tanggal yang dikirim saat PATCH
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $loan = Loan::find($this->route('id'));

                if (! $loan || $validator->errors()->isNotEmpty()) {
                    return;
                }

                $pinjam = $this->input('tanggal_pinjam', $loan->tanggal_pinjam->format('Y-m-d'));
                $kembali = $this->exists('tanggal_kembali')
                    ? $this->input('tanggal_kembali')
                    : $loan->tanggal_kembali?->format('Y-m-d');

                if ($kembali && $kembali < $pinjam) {
                    $validator->errors()->add(
                        'tanggal_kembali',
                        'Tanggal kembali tidak boleh sebelum tanggal pinjam.'
                    );
                }
            },
        ];
    }
}
