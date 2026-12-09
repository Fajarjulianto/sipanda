<?php

namespace App\Http\Requests;

use App\Enums\JenisPermintaan;
use App\Models\Permintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permintaan = $this->route('permintaan');

        if ($permintaan instanceof Permintaan) {
            return $this->user()->can('update', $permintaan);
        }

        return $this->user()->can('create', Permintaan::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::enum(JenisPermintaan::class)],
            'deskripsi' => ['required', 'string'],
            'target_tanggal' => ['required', 'date'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul permintaan wajib diisi.',
            'jenis.required' => 'Jenis permintaan wajib dipilih.',
            'deskripsi.required' => 'Deskripsi kebutuhan wajib diisi.',
            'target_tanggal.required' => 'Target tanggal wajib diisi.',
            'target_tanggal.date' => 'Target tanggal harus berupa tanggal yang valid.',
            'lampiran.mimes' => 'Lampiran harus berformat PDF, JPG, atau PNG.',
            'lampiran.max' => 'Ukuran lampiran maksimal 2 MB.',
        ];
    }
}
