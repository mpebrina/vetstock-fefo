<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StokKeluarRequest extends FormRequest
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
            'jumlah.required' => 'Jumlah keluar wajib diisi.',
            'jumlah.integer' => 'Jumlah keluar harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah keluar minimal 1.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
