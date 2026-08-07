@extends('layouts.app')

@section('titulo', 'Relatório de downloads')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Relatório de downloads</h1>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-white/10 bg-surface p-5">
            <p class="text-sm text-on-surface-muted">O CSV exportado reflete os filtros aplicados na tela.</p>
            <a href="{{ route('admin.relatorios.exportar', $filtros) }}" class="inline-flex items-center justify-center rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                Exportar CSV
            </a>
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-5">
            <form method="GET" action="{{ route('admin.relatorios.index') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div class="space-y-2">
                    <label for="data_inicio" class="block text-sm font-semibold text-on-surface">Período de</label>
                    <input id="data_inicio" type="date" name="data_inicio" value="{{ $filtros['data_inicio'] ?? '' }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>
                <div class="space-y-2">
                    <label for="data_fim" class="block text-sm font-semibold text-on-surface">Período até</label>
                    <input id="data_fim" type="date" name="data_fim" value="{{ $filtros['data_fim'] ?? '' }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>
                <div class="space-y-2">
                    <label for="plataforma" class="block text-sm font-semibold text-on-surface">Plataforma</label>
                    <select id="plataforma" name="plataforma"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todas</option>
                        @foreach ($plataformas as $plataforma)
                            <option value="{{ $plataforma->id }}" @selected((int) ($filtros['plataforma'] ?? 0) === $plataforma->id)>{{ $plataforma->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="metodo" class="block text-sm font-semibold text-on-surface">Método</label>
                    <select id="metodo" name="metodo"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        @foreach ($rotulosMetodos as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(($filtros['metodo'] ?? '') === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="usuario" class="block text-sm font-semibold text-on-surface">Usuário</label>
                    <select id="usuario" name="usuario"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        @foreach ($usuarios as $usuario)
                            <option value="{{ $usuario->id }}" @selected((int) ($filtros['usuario'] ?? 0) === $usuario->id)>{{ $usuario->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="aplicativo" class="block text-sm font-semibold text-on-surface">Aplicativo</label>
                    <select id="aplicativo" name="aplicativo"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        @foreach ($aplicativos as $aplicativo)
                            <option value="{{ $aplicativo->id }}" @selected((int) ($filtros['aplicativo'] ?? 0) === $aplicativo->id)>{{ $aplicativo->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Filtrar
                    </button>
                    <a href="{{ route('admin.relatorios.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>

        @if ($total === 0)
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum dado para os filtros informados.</p>
            </div>
        @else
            <p class="mt-6 text-sm text-on-surface-muted">
                {{ $total }} download{{ $total === 1 ? '' : 's' }} registrado{{ $total === 1 ? '' : 's' }} no período filtrado.
            </p>

            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h2 class="font-display text-lg font-semibold text-white">Aplicativos mais baixados</h2>
                    <ol class="mt-4 divide-y divide-white/5">
                        @foreach ($maisBaixados as $item)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10 font-display text-sm font-semibold text-white">
                                        {{ $loop->iteration }}º
                                    </span>
                                    <span class="text-sm font-semibold text-on-surface">{{ $item->nome }}</span>
                                </div>
                                <span class="text-sm text-on-surface-muted">{{ $item->total }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h2 class="font-display text-lg font-semibold text-white">Downloads por plataforma</h2>
                    <ul class="mt-4 divide-y divide-white/5">
                        @foreach ($porPlataforma as $item)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <span class="text-sm font-semibold text-on-surface">{{ $item->nome }}</span>
                                <span class="text-sm text-on-surface-muted">{{ $item->total }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h2 class="font-display text-lg font-semibold text-white">Downloads por usuário</h2>
                    <ul class="mt-4 divide-y divide-white/5">
                        @foreach ($porUsuario as $item)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <span class="text-sm font-semibold text-on-surface">{{ $item->nome }}</span>
                                <span class="text-sm text-on-surface-muted">{{ $item->total }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h2 class="font-display text-lg font-semibold text-white">Downloads por método</h2>
                    <ul class="mt-4 divide-y divide-white/5">
                        @foreach ($porMetodo as $item)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <span class="text-sm font-semibold text-on-surface">{{ $item->rotulo }}</span>
                                <span class="text-sm text-on-surface-muted">{{ $item->total }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="mt-8 rounded-lg border border-white/10 bg-surface">
                <div class="border-b border-white/10 p-5">
                    <h2 class="font-display text-lg font-semibold text-white">Histórico completo</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/10 text-xs uppercase tracking-wider text-on-surface-muted">
                                <th class="px-5 py-3 font-semibold">Aplicativo</th>
                                <th class="px-5 py-3 font-semibold">Usuário</th>
                                <th class="px-5 py-3 font-semibold">Plataforma</th>
                                <th class="px-5 py-3 font-semibold">Método</th>
                                <th class="px-5 py-3 font-semibold">Data/hora</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($historico as $download)
                                <tr>
                                    <td class="px-5 py-3 font-semibold text-on-surface">{{ $download->aplicativo->nome }}</td>
                                    <td class="px-5 py-3 text-on-surface">{{ $download->usuario->nome }}</td>
                                    <td class="px-5 py-3 text-on-surface">{{ $download->plataforma->nome }}</td>
                                    <td class="px-5 py-3 text-on-surface">{{ $rotulosMetodos[$download->metodo] ?? $download->metodo }}</td>
                                    <td class="px-5 py-3 text-on-surface-muted">{{ $download->realizado_em->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-white/10 p-5">
                    {{ $historico->links() }}
                </div>
            </div>
        @endif
    </section>
@endsection
