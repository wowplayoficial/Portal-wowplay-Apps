<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação do upload do ícone do método de download (mesmo padrão das
 * plataformas).
 */
class MetodoDownloadIconeRequest extends FormRequest
{
    /**
     * Apenas administradores enviam ou removem ícones.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do ícone.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'icone' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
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
            'icone.required' => 'Selecione um arquivo de imagem.',
            'icone.mimes' => 'Tipo de arquivo inválido. Envie uma imagem JPG, PNG ou WebP.',
            'icone.max' => 'A imagem deve ter no máximo 5 MB.',
        ];
    }
}
