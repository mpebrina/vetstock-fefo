<?php

namespace App\Http\Requests;

use App\Models\SatuanObat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SatuanObatRequest extends FormRequest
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
        /** @var SatuanObat|null $satuan */
        $satuan = $this->route('satuan');

        return [
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('satuan_obat', 'nama')->ignore($satuan?->id),
            ],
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
            'nama.required' => 'Nama satuan wajib diisi.',
            'nama.max' => 'Nama satuan maksimal 50 karakter.',
            'nama.unique' => 'Nama satuan sudah terdaftar.',
        ];
    }
}
