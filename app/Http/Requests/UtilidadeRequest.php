<?php

namespace App\Http\Requests;

use App\Models\Utilidade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do formulário de criação/edição de Utilidades.
 */
class UtilidadeRequest extends FormRequest
{
    /**
     * Apenas administradores gerenciam utilidades.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:100'],
            'tipo' => ['required', Rule::in([Utilidade::TIPO_APLICATIVO, Utilidade::TIPO_PAINEL])],
            'url' => ['required', 'url', 'max:2048'],
            'descricao' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in([Utilidade::STATUS_ATIVO, Utilidade::STATUS_INATIVO])],
            'ordem' => ['nullable', 'integer', 'min:0'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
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
            'titulo.required' => 'Informe o título da utilidade.',
            'titulo.max' => 'O título deve ter no máximo 100 caracteres.',
            'tipo.required' => 'Selecione o tipo (Aplicativo ou Painel).',
            'tipo.in' => 'Tipo inválido.',
            'url.required' => 'Informe a URL do aplicativo ou painel.',
            'url.url' => 'A URL informada não é válida (use http:// ou https://).',
            'url.max' => 'A URL é muito longa.',
            'status.required' => 'Selecione o status.',
            'status.in' => 'Status inválido.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
            'ordem.min' => 'A ordem deve ser maior ou igual a zero.',
            'imagem.image' => 'O arquivo enviado deve ser uma imagem válida.',
            'imagem.mimes' => 'A imagem deve estar no formato JPG, PNG ou WebP.',
            'imagem.max' => 'A imagem não pode ultrapassar 5 MB.',
        ];
    }
}
