<?php

namespace App\Http\Requests;

use App\Models\ImagemAplicativo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do upload de imagem do aplicativo (FSD seções 12, 14 e 21).
 */
class ImagemAplicativoRequest extends FormRequest
{
    /**
     * Apenas administradores enviam imagens.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do upload de imagem.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'imagem' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'tipo' => ['required', Rule::in([
                ImagemAplicativo::TIPO_ICONE,
                ImagemAplicativo::TIPO_CAPA,
                ImagemAplicativo::TIPO_GALERIA,
            ])],
            'ordem' => ['nullable', 'integer', 'min:0'],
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
            'imagem.required' => 'Selecione uma imagem para enviar.',
            'imagem.file' => 'O arquivo enviado não é válido.',
            'imagem.mimes' => 'Tipo de arquivo inválido. Envie uma imagem JPG, PNG ou WebP.',
            'imagem.max' => 'A imagem deve ter no máximo 5 MB.',
            'tipo.required' => 'Selecione o tipo da imagem (ícone, capa ou galeria).',
            'tipo.in' => 'Tipo de imagem inválido.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
            'ordem.min' => 'A ordem deve ser maior ou igual a zero.',
        ];
    }
}
