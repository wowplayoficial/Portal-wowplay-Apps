<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação do complemento da descrição de um relato de problema pelo
 * próprio autor (FSD seções 12 e 14).
 *
 * A permissão (ser o autor e o relato estar com status "Aberto") é regra
 * de negócio verificada no controller, com mensagem segura em cada caso.
 */
class ComplementarRelatoRequest extends FormRequest
{
    /**
     * Qualquer usuário autenticado pode tentar complementar; a autorização
     * de dono/status é validada no controller.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação do complemento.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'complemento' => ['required', 'string', 'min:3'],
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
            'complemento.required' => 'Informe o complemento do problema.',
            'complemento.min' => 'Complemente com mais detalhes.',
        ];
    }
}
