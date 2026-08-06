<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação do fluxo de download (FSD seções 12 e 14).
 *
 * A validação de existência/status do link (pertencer ao aplicativo, estar
 * ativo e à plataforma escolhida) é regra de negócio verificada no controller,
 * com mensagem segura em cada caso.
 */
class DownloadRequest extends FormRequest
{
    /**
     * Qualquer usuário autenticado pode baixar; a rota já exige sessão.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação do download.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plataforma_id' => ['required', 'integer', 'exists:plataformas,id'],
            'link_id' => ['required', 'integer', 'exists:links_download,id'],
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
            'plataforma_id.required' => 'Selecione a plataforma do download.',
            'plataforma_id.integer' => 'Plataforma inválida.',
            'plataforma_id.exists' => 'Plataforma inválida.',
            'link_id.required' => 'Selecione um método de download.',
            'link_id.integer' => 'Método de download inválido.',
            'link_id.exists' => 'Método de download indisponível.',
        ];
    }
}
