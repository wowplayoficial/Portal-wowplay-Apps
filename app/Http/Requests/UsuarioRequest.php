<?php

namespace App\Http\Requests;

use App\Models\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do formulário de criação/edição de usuário
 * (FSD seções 12 e 14).
 */
class UsuarioRequest extends FormRequest
{
    /**
     * Apenas administradores gerenciam usuários.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do usuário. A senha é obrigatória apenas na
     * criação; na edição a senha é tratada pela tela de redefinição.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $usuario = $this->route('usuario');

        $regras = [
            'nome' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:190',
                Rule::unique('usuarios', 'email')
                    ->ignore($usuario?->id)
                    ->whereNull('deleted_at'),
            ],
            'perfil' => [
                'required',
                Rule::in([Usuario::PERFIL_USUARIO, Usuario::PERFIL_ADMINISTRADOR]),
            ],
            'status' => [
                'required',
                Rule::in([Usuario::STATUS_ATIVO, Usuario::STATUS_INATIVO]),
            ],
        ];

        if (! $usuario) {
            $regras['senha'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $regras;
    }

    /**
     * Mensagens de validação em português.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome do usuário.',
            'nome.max' => 'O nome deve ter no máximo 150 caracteres.',
            'email.required' => 'Informe o e-mail do usuário.',
            'email.email' => 'Informe um e-mail válido.',
            'email.max' => 'O e-mail deve ter no máximo 190 caracteres.',
            'email.unique' => 'E-mail já cadastrado.',
            'perfil.required' => 'Selecione o perfil do usuário.',
            'perfil.in' => 'Perfil inválido.',
            'status.required' => 'Selecione o status do usuário.',
            'status.in' => 'Status inválido.',
            'senha.required' => 'Informe a senha inicial do usuário.',
            'senha.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'senha.confirmed' => 'A confirmação da senha não confere.',
        ];
    }
}
