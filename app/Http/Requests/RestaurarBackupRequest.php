<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação para envio de restauração de backup do sistema.
 */
class RestaurarBackupRequest extends FormRequest
{
    /**
     * Determina se o usuário pode fazer este request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação para o arquivo de backup.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'arquivo' => [
                'required',
                'file',
                'max:102400', // até 100 MB
                'mimes:zip,json',
            ],
            'confirmacao' => [
                'required',
                'accepted',
            ],
        ];
    }

    /**
     * Mensagens de validação em português do Brasil.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'arquivo.required' => 'Selecione o arquivo de backup (.zip ou .json) para restaurar.',
            'arquivo.file' => 'O envio deve ser um arquivo válido.',
            'arquivo.max' => 'O arquivo de backup não pode ultrapassar 100 MB.',
            'arquivo.mimes' => 'O arquivo de backup deve estar no formato .zip (completo) ou .json (dados).',
            'confirmacao.required' => 'Você deve marcar a caixa de confirmação para autorizar a restauração.',
            'confirmacao.accepted' => 'Você deve marcar a caixa de confirmação para autorizar a restauração.',
        ];
    }
}
