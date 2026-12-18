<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StokMasukRequest extends FormRequest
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
            'obat_id' => ['required', 'integer', 'exists:obat,id'],
            'nomor_batch' => ['required', 'string', 'max:100'],
            'tanggal_masuk' => ['nullable', 'date'],
            'tanggal_expired' => ['required', 'date', 'after:today'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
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
            'obat_id.required' => 'Obat hewan wajib dipilih.',
            'obat_id.exists' => 'Obat yang dipilih tidak ditemukan.',
            'nomor_batch.required' => 'Nomor batch wajib diisi.',
            'nomor_batch.max' => 'Nomor batch maksimal 100 karakter.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'tanggal_expired.required' => 'Tanggal kedaluwarsa wajib diisi.',
            'tanggal_expired.date' => 'Format tanggal kedaluwarsa tidak valid.',
            'tanggal_expired.after' => 'Tanggal kedaluwarsa harus lebih dari hari ini.',
            'jumlah.required' => 'Jumlah masuk wajib diisi.',
            'jumlah.integer' => 'Jumlah masuk harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah masuk minimal 1.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
