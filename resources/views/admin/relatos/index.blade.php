@extends('layouts.app')

@section('titulo', 'Relatos de problemas')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Relatos de problemas</h1>
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-5">
            <form method="GET" action="{{ route('admin.relatos.index') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        @foreach (\App\Models\RelatoProblema::rotulosStatus() as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(($filtros['status'] ?? '') === $valor)>{{ $rotulo }}</option>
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
                <div class="space-y-2">
                    <label for="data_inicio" class="block text-sm font-semibold text-on-surface">De</label>
                    <input id="data_inicio" type="date" name="data_inicio" value="{{ $filtros['data_inicio'] ?? '' }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>
                <div class="space-y-2">
                    <label for="data_fim" class="block text-sm font-semibold text-on-surface">Até</label>
                    <input id="data_fim" type="date" name="data_fim" value="{{ $filtros['data_fim'] ?? '' }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Filtrar
                    </button>
                    <a href="{{ route('admin.relatos.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>

        @if ($relatos->isEmpty())
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum relato encontrado.</p>
            </div>
        @else
            <div class="mt-8 space-y-5">
                @foreach ($relatos as $relato)
                    @php
                        $coresStatus = [
                            'aberto' => 'bg-amber-500/15 text-amber-300',
                            'em_analise' => 'bg-blue-500/15 text-blue-300',
                            'resolvido' => 'bg-green-500/15 text-green-300',
                        ];
                    @endphp
                    <article class="rounded-lg border border-white/10 bg-surface p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="font-display text-lg font-semibold text-white">{{ $relato->aplicativo->nome }}</p>
                                <p class="mt-0.5 text-xs text-on-surface-muted">
                                    Reportado por {{ $relato->usuario->nome }} em {{ $relato->created_at->format('d/m/Y \à\s H:i') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-white/10 px-2.5 py-1 text-xs font-semibold {{ $coresStatus[$relato->status] ?? 'text-on-surface-muted' }}">
                                    {{ $relato->rotuloStatus() }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 whitespace-pre-line text-sm text-on-surface">
                            {!! nl2br(e($relato->descricao)) !!}
                        </div>

                        @if ($relato->resposta)
                            <div class="mt-4 rounded-md border border-white/10 bg-surface-high p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-muted">Resposta da equipe</p>
                                <div class="mt-2 whitespace-pre-line text-sm text-on-surface">{{ $relato->resposta }}</div>
                            </div>
                        @endif

                        <div class="mt-4 flex flex-wrap items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('admin.relatos.responder', $relato) }}" class="rounded-md bg-primary px-4 py-2 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
                                Responder
                            </a>
                            <form method="POST" action="{{ route('admin.relatos.destroy', $relato) }}" onsubmit="return confirm('Excluir este relato? O registro será preservado no histórico.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error transition hover:text-error/70">Excluir</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $relatos->links() }}
            </div>
        @endif
    </section>
@endsection
