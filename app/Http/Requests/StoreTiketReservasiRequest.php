<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTiketReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tiket_slug' => ['required', 'in:tiket-dewasa,tiket-anak,tiket-rombongan'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_tiket' => [
                'required',
                'integer',
                $this->input('tiket_slug') === 'tiket-rombongan' ? 'min:10' : 'min:1',
                'max:200',
            ],
            'nama_pemesan' => ['required', 'string', 'min:2', 'max:120'],
            'no_hp' => ['required', 'string', 'min:8', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'tiket_slug.required' => 'Silakan pilih jenis tiket terlebih dahulu.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
            'jumlah_tiket.required' => 'Jumlah tiket wajib diisi.',
            'jumlah_tiket.min' => $this->input('tiket_slug') === 'tiket-rombongan'
                ? 'Tiket rombongan minimal 10 orang.'
                : 'Jumlah tiket minimal 1.',
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
        ];
    }
}
