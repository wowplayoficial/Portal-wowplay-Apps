<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação do upload de arquivo CSV para importação em massa
 * (FSD seções 12 e 14). Apenas administradores importam dados.
 */
class ImportacaoCsvRequest extends FormRequest
{
    /**
     * Apenas administradores importam aplicativos em massa.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do arquivo de importação.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'arquivo' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ];
    }

    /**
     * Mensagens de validação em português.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'arquivo.required' => 'Selecione um arquivo CSV para importar.',
            'arquivo.file' => 'Arquivo inválido.',
            'arquivo.mimes' => 'Arquivo inválido.',
            'arquivo.max' => 'O arquivo deve ter no máximo 5 MB.',
        ];
    }
}
