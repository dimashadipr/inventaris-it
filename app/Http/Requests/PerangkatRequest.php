<?php

namespace App\Http\Requests;

use App\Models\Perangkat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerangkatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $perangkat = $this->route('perangkat');

        return [
            'kode' => [
                'required', 'string', 'max:40',
                Rule::unique('perangkats', 'kode')->ignore($perangkat?->id),
            ],
            'nama' => ['required', 'string', 'max:120'],
            'kategori' => ['required', Rule::in(array_keys(Perangkat::KATEGORI))],
            'merek' => ['nullable', 'string', 'max:80'],
            'nomor_seri' => ['nullable', 'string', 'max:80'],
            'lokasi' => ['nullable', 'string', 'max:120'],
            'penanggung_jawab' => ['nullable', 'string', 'max:120'],
            'kondisi' => ['required', Rule::in(array_keys(Perangkat::KONDISI))],
            'tanggal_perolehan' => ['nullable', 'date'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kode' => 'kode inventaris',
            'nama' => 'nama perangkat',
            'kategori' => 'kategori',
            'merek' => 'merek',
            'nomor_seri' => 'nomor seri',
            'lokasi' => 'lokasi',
            'penanggung_jawab' => 'penanggung jawab',
            'kondisi' => 'kondisi',
            'tanggal_perolehan' => 'tanggal perolehan',
            'harga' => 'harga',
            'catatan' => 'catatan',
        ];
    }
}
