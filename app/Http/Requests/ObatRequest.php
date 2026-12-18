<?php

namespace App\Http\Requests;

use App\Models\Obat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ObatRequest extends FormRequest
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
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Obat|null $obat */
        $obat = $this->route('obat');

        return [
            'kode_obat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('obat', 'kode_obat')->ignore($obat?->id),
            ],
            'nama_obat' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'integer', 'exists:kategori_obat,id'],
            'satuan_id' => ['required', 'integer', 'exists:satuan_obat,id'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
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
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.max' => 'Kode obat maksimal 50 karakter.',
            'kode_obat.unique' => 'Kode obat sudah digunakan obat lain.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 150 karakter.',
            'kategori_id.required' => 'Kategori obat wajib dipilih.',
            'kategori_id.exists' => 'Kategori obat yang dipilih tidak valid.',
            'satuan_id.required' => 'Satuan obat wajib dipilih.',
            'satuan_id.exists' => 'Satuan obat yang dipilih tidak valid.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'harga.required' => 'Harga obat wajib diisi.',
            'harga.numeric' => 'Harga obat harus berupa angka.',
            'harga.min' => 'Harga obat tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.integer' => 'Stok minimum harus berupa bilangan bulat.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
        ];
    }
}
