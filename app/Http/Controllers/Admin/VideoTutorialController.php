<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plataforma;
use App\Models\VideoTutorial;
use App\Services\ExclusaoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestão de Vídeos Tutoriais independentes com suporte a múltiplas plataformas de vídeo
 * (YouTube, Google Drive, Vimeo, Loom, Dailymotion, Vídeos diretos MP4) e plataformas de dispositivos.
 */
class VideoTutorialController extends Controller
{
    public function __construct(private ExclusaoService $exclusao)
    {
    }

    /**
     * Exibe a tela com Player Central de Vídeo e cadastro/gestão de tutoriais.
     */
    public function index(Request $request): View
    {
        $busca = trim((string) $request->input('busca', ''));
        $filtroDispositivo = trim((string) $request->input('dispositivo', ''));

        $query = VideoTutorial::query()
            ->orderBy('ordem')
            ->orderByDesc('id');

        // Usuários comuns visualizam apenas tutoriais com status ativo
        if (! $request->user()?->ehAdministrador()) {
            $query->where('status', VideoTutorial::STATUS_ATIVO);
        }

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                  ->orWhere('descricao', 'like', "%{$busca}%");
            });
        }

        if ($filtroDispositivo !== '' && $filtroDispositivo !== 'todos') {
            $query->where('plataforma_dispositivo', $filtroDispositivo);
        }

        $tutoriais = $query->get();

        $tutorialId = $request->integer('tutorial_id');
        $tutorialSelecionado = null;

        if ($tutorialId > 0) {
            $tutorialSelecionado = $tutoriais->firstWhere('id', $tutorialId);
        }

        if (! $tutorialSelecionado) {
            $tutorialSelecionado = $tutoriais->first();
        }

        // Se houver parâmetro de edição (apenas para administradores)
        $editarId = $request->integer('editar');
        $tutorialParaEditar = null;
        if ($editarId > 0 && $request->user()?->ehAdministrador()) {
            $tutorialParaEditar = VideoTutorial::find($editarId);
        }

        $plataformasDisponiveis = Plataforma::orderBy('nome')->pluck('nome')->all();
        if (! in_array('Geral / Todas', $plataformasDisponiveis, true)) {
            array_unshift($plataformasDisponiveis, 'Geral / Todas');
        }

        return view('admin.tutoriais.index', compact(
            'tutoriais',
            'tutorialSelecionado',
            'tutorialParaEditar',
            'plataformasDisponiveis',
            'busca',
            'filtroDispositivo'
        ));
    }

    /**
     * Cadastra um novo vídeo tutorial manual.
     */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'plataforma_dispositivo' => ['nullable', 'string', 'max:100'],
            'descricao' => ['nullable', 'string'],
            'status' => ['nullable', 'in:ativo,inativo'],
        ], [
            'titulo.required' => 'O título do tutorial é obrigatório.',
            'url.required' => 'O link do vídeo (URL) é obrigatório.',
            'url.url' => 'Informe uma URL de vídeo válida (YouTube, Google Drive, Vimeo, Loom, Dailymotion ou MP4).',
        ]);

        $dados['status'] ??= VideoTutorial::STATUS_ATIVO;
        $dados['plataforma_dispositivo'] = $dados['plataforma_dispositivo'] ?: 'Geral / Todas';

        $tutorial = VideoTutorial::create($dados);

        return redirect()->route('admin.tutoriais.index', ['tutorial_id' => $tutorial->id])
            ->with('sucesso', "Vídeo tutorial \"{$tutorial->titulo}\" cadastrado com sucesso.");
    }

    /**
     * Atualiza um vídeo tutorial existente.
     */
    public function update(Request $request, VideoTutorial $tutorial): RedirectResponse
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'plataforma_dispositivo' => ['nullable', 'string', 'max:100'],
            'descricao' => ['nullable', 'string'],
            'status' => ['nullable', 'in:ativo,inativo'],
        ], [
            'titulo.required' => 'O título do tutorial é obrigatório.',
            'url.required' => 'O link do vídeo (URL) é obrigatório.',
            'url.url' => 'Informe uma URL de vídeo válida (YouTube, Google Drive, Vimeo, Loom, Dailymotion ou MP4).',
        ]);

        $dados['status'] ??= VideoTutorial::STATUS_ATIVO;
        $dados['plataforma_dispositivo'] = $dados['plataforma_dispositivo'] ?: 'Geral / Todas';

        $tutorial->update($dados);

        return redirect()->route('admin.tutoriais.index', ['tutorial_id' => $tutorial->id])
            ->with('sucesso', "Vídeo tutorial \"{$tutorial->titulo}\" atualizado com sucesso.");
    }

    /**
     * Ativa ou desativa um vídeo tutorial.
     */
    public function status(Request $request, VideoTutorial $tutorial): RedirectResponse
    {
        $novoStatus = $tutorial->status === VideoTutorial::STATUS_ATIVO
            ? VideoTutorial::STATUS_INATIVO
            : VideoTutorial::STATUS_ATIVO;

        $tutorial->update(['status' => $novoStatus]);

        return back()->with('sucesso', "Status do tutorial alterado para {$novoStatus}.");
    }

    /**
     * Exclui (soft delete) um vídeo tutorial.
     */
    public function destroy(VideoTutorial $tutorial): RedirectResponse
    {
        $titulo = $tutorial->titulo;
        $this->exclusao->excluir($tutorial);

        return redirect()->route('admin.tutoriais.index')
            ->with('sucesso', "Vídeo tutorial \"{$titulo}\" removido com sucesso.");
    }
}
