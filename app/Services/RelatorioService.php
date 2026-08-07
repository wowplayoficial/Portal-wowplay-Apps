<?php

namespace App\Services;

use App\Models\Download;
use App\Models\LinkDownload;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Consultas agregadas dos relatórios administrativos (FSD seção 22):
 * ranking de aplicativos mais baixados e totais de downloads por
 * usuário, plataforma e método, todos respeitando os filtros informados.
 */
class RelatorioService
{
    /**
     * Ranking de aplicativos mais baixados (posição pela quantidade total
     * de downloads). Aplicativos inativos/excluídos permanecem no histórico.
     *
     * @param  array<string, mixed>  $filtros
     * @return Collection<int, object>  Itens com `aplicativo_id`, `nome` e `total`.
     */
    public function maisBaixados(array $filtros, ?int $limite = null): Collection
    {
        $query = Download::query()
            ->filtros($filtros)
            ->join('aplicativos', 'aplicativos.id', '=', 'downloads.aplicativo_id')
            ->select('aplicativos.id as aplicativo_id', 'aplicativos.nome', DB::raw('COUNT(*) as total'))
            ->groupBy('aplicativos.id', 'aplicativos.nome')
            ->orderByDesc('total')
            ->orderBy('aplicativos.nome');

        if ($limite !== null && $limite > 0) {
            $query->limit($limite);
        }

        return $query->get();
    }

    /**
     * Total de downloads por usuário (maior para menor).
     *
     * @param  array<string, mixed>  $filtros
     * @return Collection<int, object>  Itens com `usuario_id`, `nome` e `total`.
     */
    public function downloadsPorUsuario(array $filtros): Collection
    {
        return Download::query()
            ->filtros($filtros)
            ->join('usuarios', 'usuarios.id', '=', 'downloads.usuario_id')
            ->select('usuarios.id as usuario_id', 'usuarios.nome', DB::raw('COUNT(*) as total'))
            ->groupBy('usuarios.id', 'usuarios.nome')
            ->orderByDesc('total')
            ->orderBy('usuarios.nome')
            ->get();
    }

    /**
     * Total de downloads por plataforma (maior para menor).
     *
     * @param  array<string, mixed>  $filtros
     * @return Collection<int, object>  Itens com `plataforma_id`, `nome` e `total`.
     */
    public function downloadsPorPlataforma(array $filtros): Collection
    {
        return Download::query()
            ->filtros($filtros)
            ->join('plataformas', 'plataformas.id', '=', 'downloads.plataforma_id')
            ->select('plataformas.id as plataforma_id', 'plataformas.nome', DB::raw('COUNT(*) as total'))
            ->groupBy('plataformas.id', 'plataformas.nome')
            ->orderByDesc('total')
            ->orderBy('plataformas.nome')
            ->get();
    }

    /**
     * Total de downloads por método (maior para menor), com rótulo legível.
     *
     * @param  array<string, mixed>  $filtros
     * @return Collection<int, object>  Itens com `metodo`, `rotulo` e `total`.
     */
    public function downloadsPorMetodo(array $filtros): Collection
    {
        return Download::query()
            ->filtros($filtros)
            ->select('metodo', DB::raw('COUNT(*) as total'))
            ->groupBy('metodo')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($item) => (object) [
                'metodo' => $item->metodo,
                'rotulo' => LinkDownload::rotulosMetodos()[$item->metodo] ?? $item->metodo,
                'total' => $item->total,
            ]);
    }

    /**
     * Total de downloads considerando os filtros informados.
     *
     * @param  array<string, mixed>  $filtros
     */
    public function totalDownloads(array $filtros): int
    {
        return Download::query()->filtros($filtros)->count();
    }
}
