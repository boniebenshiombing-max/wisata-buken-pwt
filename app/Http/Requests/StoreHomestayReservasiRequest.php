<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHomestayReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kamar_slug' => ['required', 'in:pondok-anggrek,pondok-cempaka,pondok-mawar'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:10'],
            'no_hp' => ['required', 'string', 'min:8', 'max:20'],
            'nama_pemesan' => ['required', 'string', 'min:2', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'kamar_slug.required' => 'Silakan pilih salah satu kamar homestay.',
            'check_in.required' => 'Tanggal check-in wajib diisi.',
            'check_in.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'check_out.required' => 'Tanggal check-out wajib diisi.',
            'check_out.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'jumlah_tamu.required' => 'Jumlah tamu wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
        ];
    }
}
