<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RedefinirSenhaRequest extends FormRequest
{
    /**
     * A redefinição de senha é acessível sem autenticação.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação da nova senha.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'token' => ['required'],
            'email' => ['required', 'email'],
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
            'token.required' => 'O link de redefinição é inválido ou expirou.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'senha.required' => 'Informe a nova senha.',
            'senha.min' => 'A nova senha deve ter no mínimo 8 caracteres.',
            'senha.confirmed' => 'A confirmação da nova senha não confere.',
        ];
    }
}
