@extends('layouts.app')

@section('titulo', 'Aplicativos')

@section('content')
    <section class="py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Aplicativos</h1>
                <p class="mt-1 text-sm text-on-surface-muted">Gerencie o catálogo de aplicativos do HUB.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.importacoes.index') }}" class="inline-flex items-center justify-center rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Importar CSV
                </a>
                <a href="{{ route('admin.aplicativos.exportar', $filtros) }}" class="inline-flex items-center justify-center rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Exportar CSV
                </a>
                <a href="{{ route('admin.aplicativos.create') }}" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Novo aplicativo
                </a>
            </div>
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-5">
            <form method="GET" action="{{ route('admin.aplicativos.index') }}" class="grid gap-4 md:grid-cols-4">
                <div class="space-y-2">
                    <label for="busca" class="block text-sm font-semibold text-on-surface">Buscar por nome</label>
                    <input id="busca" type="text" name="busca" value="{{ old('busca', $filtros['busca'] ?? '') }}" placeholder="Nome do aplicativo"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>
                <div class="space-y-2">
                    <label for="categoria" class="block text-sm font-semibold text-on-surface">Categoria</label>
                    <select id="categoria" name="categoria"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todas</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(($filtros['categoria'] ?? '') == $categoria->id)>{{ $categoria->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        <option value="ativo" @selected(($filtros['status'] ?? '') === 'ativo')>Ativo</option>
                        <option value="inativo" @selected(($filtros['status'] ?? '') === 'inativo')>Inativo</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Filtrar
                    </button>
                    <a href="{{ route('admin.aplicativos.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>

        @if ($aplicativos->isEmpty())
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum aplicativo encontrado.</p>
            </div>
        @else
            <div class="mt-8 overflow-x-auto rounded-lg border border-white/10 bg-surface">
                <table class="min-w-full divide-y divide-white/10 text-sm">
                    <thead class="bg-surface-high">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-on-surface-muted">
                            <th class="px-4 py-3">Aplicativo</th>
                            <th class="px-4 py-3">Categorias</th>
                            <th class="px-4 py-3">Versão</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($aplicativos as $aplicativo)
                            <tr class="transition hover:bg-surface-high/60">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-on-surface">{{ $aplicativo->nome }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($aplicativo->categorias as $categoria)
                                            <span class="rounded bg-surface-highest px-2 py-0.5 text-xs text-on-surface-muted">{{ $categoria->nome }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-on-surface-muted">{{ $aplicativo->versao }}</td>
                                <td class="px-4 py-3">
                                    @if ($aplicativo->status === 'ativo')
                                        <span class="rounded bg-green-500/15 px-2 py-0.5 text-xs font-semibold text-green-300">Ativo</span>
                                    @else
                                        <span class="rounded bg-white/10 px-2 py-0.5 text-xs font-semibold text-on-surface-muted">Inativo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2 text-xs font-semibold">
                                        <a href="{{ route('admin.aplicativos.edit', $aplicativo) }}" class="text-primary-soft transition hover:text-primary">Editar</a>
                                        <a href="{{ route('admin.aplicativos.links', $aplicativo) }}" class="text-on-surface-muted transition hover:text-white">Links</a>
                                        <a href="{{ route('admin.aplicativos.imagens', $aplicativo) }}" class="text-on-surface-muted transition hover:text-white">Imagens</a>

                                        @if ($aplicativo->status === 'ativo')
                                            <form method="POST" action="{{ route('admin.aplicativos.status', $aplicativo) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="inativo">
                                                <button type="submit" class="text-amber-300 transition hover:text-amber-200">Desativar</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.aplicativos.status', $aplicativo) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="ativo">
                                                <button type="submit" class="text-green-300 transition hover:text-green-200">Ativar</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.aplicativos.destroy', $aplicativo) }}" onsubmit="return confirm('Excluir este aplicativo? O registro será preservado no histórico.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-error transition hover:text-error/70">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $aplicativos->links() }}
            </div>
        @endif
    </section>
@endsection
