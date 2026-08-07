@extends('layouts.app')

@section('titulo', 'Logs de erros')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Logs de erros</h1>
        </div>

        <p class="mt-2 max-w-2xl text-sm text-on-surface-muted">
            Registros técnicos de falhas do sistema para diagnóstico. O detalhe exibido aqui nunca é
            mostrado aos usuários finais do catálogo.
        </p>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-5">
            <form method="GET" action="{{ route('admin.logs.index') }}" class="grid gap-4 md:grid-cols-3">
                <div class="space-y-2">
                    <label for="nivel" class="block text-sm font-semibold text-on-surface">Nível</label>
                    <select id="nivel" name="nivel"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        @foreach ($rotulosNiveis as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(($filtros['nivel'] ?? '') === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>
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
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Filtrar
                    </button>
                    <a href="{{ route('admin.logs.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>

        @if ($logs->isEmpty())
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum log encontrado.</p>
            </div>
        @else
            <div class="mt-8 rounded-lg border border-white/10 bg-surface">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-white/10 text-xs uppercase tracking-wider text-on-surface-muted">
                                <th class="px-5 py-3 font-semibold">Nível</th>
                                <th class="px-5 py-3 font-semibold">Mensagem</th>
                                <th class="px-5 py-3 font-semibold">Origem</th>
                                <th class="px-5 py-3 font-semibold">URL</th>
                                <th class="px-5 py-3 font-semibold">Usuário</th>
                                <th class="px-5 py-3 font-semibold">Data/hora</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($logs as $log)
                                <tr>
                                    <td class="px-5 py-3">
                                        <span class="inline-flex rounded-md px-2 py-1 text-xs font-bold uppercase tracking-wider {{ $log->nivel === 'critical' ? 'bg-error/20 text-error' : ($log->nivel === 'warning' ? 'bg-amber-500/15 text-amber-300' : 'bg-white/10 text-on-surface') }}">
                                            {{ $rotulosNiveis[$log->nivel] ?? ucfirst($log->nivel) }}
                                        </span>
                                    </td>
                                    <td class="max-w-md px-5 py-3">
                                        <p class="break-words font-medium text-on-surface">{{ $log->mensagem }}</p>
                                        @if ($log->arquivo)
                                            <p class="mt-1 text-xs text-on-surface-muted">{{ $log->arquivo }}{{ $log->linha ? ':'.$log->linha : '' }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-on-surface">
                                        {{ $log->arquivo ? basename($log->arquivo).($log->linha ? ' (linha '.$log->linha.')' : '') : '—' }}
                                    </td>
                                    <td class="max-w-xs px-5 py-3">
                                        @if ($log->url)
                                            <p class="break-all text-xs text-on-surface-muted">{{ $log->url }}</p>
                                        @else
                                            <span class="text-on-surface-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-on-surface">{{ $log->usuario?->nome ?? '—' }}</td>
                                    <td class="px-5 py-3 whitespace-nowrap text-on-surface-muted">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-white/10 p-5">
                    {{ $logs->links() }}
                </div>
            </div>
        @endif
    </section>
@endsection
