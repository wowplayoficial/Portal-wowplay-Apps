<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação das configurações globais e do upload da logo
 * (FSD seções 14 e 20).
 */
class ConfiguracoesRequest extends FormRequest
{
    /**
     * Apenas administradores alteram configurações.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação das configurações e da logo.
     *
     * Quando o request traz o upload da logo, valida apenas o arquivo;
     * caso contrário, valida os demais campos das configurações.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->hasFile('logo')) {
            return [
                'logo' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ];
        }

        return [
            'nome_sistema' => ['required', 'string', 'max:100'],
            'email_contato' => ['nullable', 'email', 'max:190'],
            'tempo_sessao' => ['required', 'integer', 'min:1', 'max:1440'],
            'limite_tentativas_login' => ['required', 'integer', 'min:1', 'max:100'],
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
            'nome_sistema.required' => 'O nome do sistema é obrigatório.',
            'nome_sistema.max' => 'O nome do sistema deve ter no máximo 100 caracteres.',
            'email_contato.email' => 'E-mail de contato inválido.',
            'email_contato.max' => 'O e-mail de contato deve ter no máximo 190 caracteres.',
            'tempo_sessao.required' => 'Informe o tempo de sessão.',
            'tempo_sessao.integer' => 'Informe um valor numérico válido para o tempo de sessão.',
            'tempo_sessao.min' => 'O tempo de sessão deve ser maior que zero.',
            'tempo_sessao.max' => 'O tempo de sessão deve ser no máximo 1440 minutos (24 horas).',
            'limite_tentativas_login.required' => 'Informe o limite de tentativas de login.',
            'limite_tentativas_login.integer' => 'Informe um valor numérico válido para o limite de tentativas.',
            'limite_tentativas_login.min' => 'O limite de tentativas deve ser maior que zero.',
            'limite_tentativas_login.max' => 'O limite de tentativas deve ser no máximo 100.',
            'logo.mimes' => 'Tipo de arquivo inválido. Envie uma imagem JPG, PNG ou WebP.',
            'logo.max' => 'A imagem deve ter no máximo 5 MB.',
        ];
    }
}
