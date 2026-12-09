<?php

namespace App\Http\Requests;

use App\Enums\PeranUser;
use App\Enums\PrioritasPermintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetujuiPermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('setujui', $this->route('permintaan'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'prioritas' => ['required', Rule::enum(PrioritasPermintaan::class)],
            'developer_id' => [
                'required',
                Rule::exists('users', 'id')->where('peran', PeranUser::Developer->value),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'prioritas.required' => 'Prioritas wajib dipilih.',
            'developer_id.required' => 'Developer wajib ditentukan.',
            'developer_id.exists' => 'Pengguna yang dipilih tidak memiliki role developer.',
        ];
    }
}
