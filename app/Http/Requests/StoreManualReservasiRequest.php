<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreManualReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_tamu' => ['required', 'string', 'min:2', 'max:120'],
            'no_hp' => ['nullable', 'string', 'min:8', 'max:20'],
            'jenis' => ['required', 'in:tiket,homestay'],
            'nama_layanan' => ['required', 'string', 'max:120'],
            'tanggal_reservasi' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_checkout' => ['nullable', 'required_if:jenis,homestay', 'date', 'after:tanggal_reservasi'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:100'],
            'harga_per_malam' => ['required', 'integer', 'min:0'],
            'total_harga' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'jenis.required' => 'Pilih jenis reservasi.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi minimal hari ini.',
            'tanggal_checkout.required_if' => 'Tanggal check-out wajib diisi untuk reservasi homestay.',
            'tanggal_checkout.after' => 'Tanggal check-out harus setelah tanggal reservasi.',
            'jumlah_tamu.required' => 'Jumlah tamu wajib diisi.',
            'harga_per_malam.required' => 'Harga satuan wajib diisi.',
            'total_harga.required' => 'Total tagihan wajib diisi.',
        ];
    }
}
