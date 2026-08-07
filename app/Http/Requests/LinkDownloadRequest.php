<?php

namespace App\Http\Requests;

use App\Models\LinkDownload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do formulário de link de download (FSD seções 12 e 14).
 */
class LinkDownloadRequest extends FormRequest
{
    /**
     * Apenas administradores gerenciam links de download.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do link.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plataforma_id' => ['required', 'integer', 'exists:plataformas,id'],
            'metodo' => ['required', Rule::in([
                LinkDownload::METODO_AFTV_NEWS,
                LinkDownload::METODO_NTDOWN,
                LinkDownload::METODO_DIRETO,
            ])],
            'url' => ['required', 'url', 'regex:/^https?:\/\//i'],
            'status' => ['required', Rule::in([LinkDownload::STATUS_ATIVO, LinkDownload::STATUS_INATIVO])],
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
            'plataforma_id.required' => 'Selecione a plataforma do link.',
            'plataforma_id.exists' => 'Plataforma inválida.',
            'metodo.required' => 'Selecione o método de download.',
            'metodo.in' => 'Método de download inválido.',
            'url.required' => 'Informe a URL do link.',
            'url.url' => 'URL inválida.',
            'url.regex' => 'URL inválida.',
            'status.required' => 'Selecione o status do link.',
            'status.in' => 'Status inválido.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
            'ordem.min' => 'A ordem deve ser maior ou igual a zero.',
        ];
    }
}
