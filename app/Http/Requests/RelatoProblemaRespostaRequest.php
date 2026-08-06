<?php

namespace App\Http\Requests;

use App\Models\RelatoProblema;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação da resposta e da alteração de status de um relato pelo
 * administrador (FSD seções 12 e 14).
 *
 * A sequência de status (Aberto → Em análise → Resolvido) é validada no
 * controller por regra de negócio, permitindo manter o status atual.
 */
class RelatoProblemaRespostaRequest extends FormRequest
{
    /**
     * Apenas administradores respondem relatos.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação da resposta/status.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:'.implode(',', array_keys(RelatoProblema::ordemStatus()))],
            'resposta' => ['nullable', 'string', 'max:5000'],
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
            'status.required' => 'Selecione o status do relato.',
            'status.in' => 'Status inválido.',
            'resposta.max' => 'A resposta deve ter no máximo 5000 caracteres.',
        ];
    }
}
