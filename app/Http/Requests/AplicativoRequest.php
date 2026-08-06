<?php

namespace App\Http\Requests;

use App\Models\Aplicativo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do formulário de cadastro/edição de aplicativo
 * (FSD seções 12 e 14).
 */
class AplicativoRequest extends FormRequest
{
    /**
     * Apenas administradores cadastram e alteram aplicativos.
     */
    public function authorize(): bool
    {
        return $this->user()?->ehAdministrador() ?? false;
    }

    /**
     * Regras de validação do aplicativo.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:190'],
            'descricao' => ['required', 'string'],
            'versao' => ['required', 'string', 'max:50'],
            'desenvolvedor' => ['required', 'string', 'max:150'],
            'data_atualizacao' => ['required', 'date'],
            'tamanho_arquivo' => ['nullable', 'string', 'max:50'],
            'observacoes' => ['nullable', 'string'],
            'status' => ['required', Rule::in([Aplicativo::STATUS_ATIVO, Aplicativo::STATUS_INATIVO])],
            'link_youtube' => ['nullable', 'url'],
            'link_google_drive' => ['nullable', 'url'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['integer', 'exists:categorias,id'],
            'plataformas' => ['required', 'array', 'min:1'],
            'plataformas.*' => ['integer', 'exists:plataformas,id'],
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
            'nome.required' => 'Informe o nome do aplicativo.',
            'nome.max' => 'O nome deve ter no máximo 190 caracteres.',
            'descricao.required' => 'Informe a descrição do aplicativo.',
            'versao.required' => 'Informe a versão disponível.',
            'versao.max' => 'A versão deve ter no máximo 50 caracteres.',
            'desenvolvedor.required' => 'Informe o desenvolvedor.',
            'desenvolvedor.max' => 'O desenvolvedor deve ter no máximo 150 caracteres.',
            'data_atualizacao.required' => 'Informe a data de atualização.',
            'data_atualizacao.date' => 'Informe uma data válida.',
            'tamanho_arquivo.max' => 'O tamanho do arquivo deve ter no máximo 50 caracteres.',
            'status.required' => 'Selecione o status do aplicativo.',
            'status.in' => 'Status inválido.',
            'link_youtube.url' => 'URL inválida.',
            'link_google_drive.url' => 'URL inválida.',
            'categorias.required' => 'Selecione ao menos uma categoria.',
            'categorias.min' => 'Selecione ao menos uma categoria.',
            'categorias.*.exists' => 'Categoria inválida.',
            'plataformas.required' => 'Selecione ao menos uma plataforma.',
            'plataformas.min' => 'Selecione ao menos uma plataforma.',
            'plataformas.*.exists' => 'Plataforma inválida.',
        ];
    }
}
