<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EsqueciSenhaRequest extends FormRequest
{
    /**
     * A solicitação de recuperação é acessível sem autenticação.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação da solicitação de recuperação.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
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
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
        ];
    }
}
