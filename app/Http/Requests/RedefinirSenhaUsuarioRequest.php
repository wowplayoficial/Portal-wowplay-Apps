<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação da redefinição de senha de um usuário pelo administrador.
 * A nova senha é definida pelo administrador e exige troca obrigatória
 * no próximo acesso (deve_trocar_senha = 1).
 */
class RedefinirSenhaUsuarioRequest extends FormRequest
{
    /**
     * Apenas administradores redefinem senhas.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação da nova senha.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'senha' => ['required', 'string', 'min:8', 'confirmed'],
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
            'senha.required' => 'Informe a nova senha.',
            'senha.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'senha.confirmed' => 'A confirmação da senha não confere.',
        ];
    }
}
