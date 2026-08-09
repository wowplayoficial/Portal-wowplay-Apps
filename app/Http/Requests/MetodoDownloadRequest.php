<?php

namespace App\Http\Requests;

use App\Models\MetodoDownload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do formulário de método de download (desvio aprovado do FSD:
 * métodos personalizados criados pelo administrador).
 */
class MetodoDownloadRequest extends FormRequest
{
    /**
     * Apenas administradores gerenciam métodos de download.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do método.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:100'],
            'valor' => [
                'required',
                'string',
                'max:50',
                Rule::unique('metodos_download', 'valor')->ignore($this->route('metodo')),
            ],
            'status' => ['required', Rule::in([MetodoDownload::STATUS_ATIVO, MetodoDownload::STATUS_INATIVO])],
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
            'nome.required' => 'Informe o nome do método.',
            'nome.max' => 'O nome deve ter no máximo 100 caracteres.',
            'valor.required' => 'Informe o valor (chave) do método.',
            'valor.max' => 'O valor deve ter no máximo 50 caracteres.',
            'valor.unique' => 'Já existe um método com este valor.',
            'status.required' => 'Selecione o status do método.',
            'status.in' => 'Status inválido.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
            'ordem.min' => 'A ordem deve ser maior ou igual a zero.',
        ];
    }
}
