<?php

namespace App\Http\Requests;

use App\Models\Reservasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KonfirmasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metode_pembayaran' => [
                'required',
                Rule::in([Reservasi::METODE_QRIS, Reservasi::METODE_TUNAI]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'metode_pembayaran.required' => 'Pilih metode pembayaran (QRIS atau Tunai).',
            'metode_pembayaran.in' => 'Metode pembayaran harus QRIS atau Tunai.',
        ];
    }
}
