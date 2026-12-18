<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StokRacikanRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_racikan' => ['required', 'string', 'max:150'],
            'hasil_racikan' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obat,id', 'distinct'],
            'items.*.jumlah' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_racikan.required' => 'Nama / keterangan racikan wajib diisi.',
            'nama_racikan.max' => 'Nama racikan maksimal 150 karakter.',
            'hasil_racikan.max' => 'Hasil racikan maksimal 100 karakter.',
            'items.required' => 'Minimal pilih 1 obat penyusun racikan.',
            'items.min' => 'Minimal pilih 1 obat penyusun racikan.',
            'items.*.obat_id.required' => 'Obat hewan pada setiap baris wajib dipilih.',
            'items.*.obat_id.exists' => 'Obat yang dipilih tidak ditemukan.',
            'items.*.obat_id.distinct' => 'Obat yang sama tidak boleh dipilih lebih dari satu kali dalam satu racikan.',
            'items.*.jumlah.required' => 'Jumlah keluar pada setiap obat wajib diisi.',
            'items.*.jumlah.numeric' => 'Jumlah keluar harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah keluar minimal 0.01.',
        ];
    }
}
