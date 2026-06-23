<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateBackupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // Agregar política de permisos después
    }

    public function rules(): array
    {
        return [
            'server_id' => ['required', 'integer', 'exists:servers,id'],
            'type' => ['required', 'string', Rule::in(['full', 'incremental', 'database'])],
            'database_name' => [
                'required_if:type,database',
                'nullable',
                'string',
                'max:255',
            ],
            'destination_path' => ['nullable', 'string', 'max:500'],
            'notify_on_complete' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'server_id.required' => 'El servidor es obligatorio.',
            'server_id.exists' => 'El servidor no existe en el sistema.',
            'type.required' => 'El tipo de respaldo es obligatorio.',
            'type.in' => 'El tipo debe ser: full, incremental o database.',
            'database_name.required_if' => 'Debes especificar la base de datos para respaldos tipo database.',
        ];
    }
}
