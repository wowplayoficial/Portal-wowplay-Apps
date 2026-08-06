<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação do envio de relato de problema (FSD seções 12 e 14).
 *
 * O relato é sempre vinculado ao usuário autenticado no controller; a
 * associação com o aplicativo é definida pela rota.
 */
class RelatoProblemaRequest extends FormRequest
{
    /**
     * Qualquer usuário autenticado pode enviar um relato; a rota já exige
     * sessão ativa e senha trocada.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação do relato.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'min:3'],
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
            'descricao.required' => 'A descrição do problema é obrigatória.',
            'descricao.min' => 'Descreva o problema com mais detalhes.',
        ];
    }
}
