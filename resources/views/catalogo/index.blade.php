@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('content')
    <section class="py-10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Catálogo</h1>
                <p class="mt-2 max-w-2xl text-on-surface-muted">
                    Explore os aplicativos disponíveis no HUB, pesquise por nome ou ordene por ranking de downloads.
                </p>
            </div>

            <form method="GET" action="{{ route('home') }}" class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                <input type="text" name="busca" value="{{ $busca }}" placeholder="Buscar aplicativo..."
                    class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 sm:w-72">
                <select name="ordenacao"
                    class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 sm:w-56">
                    <option value="">Ordenar por</option>
                    <option value="alfa" @selected($ordenacao === 'alfa')>Alfabética A-Z</option>
                    <option value="ranking" @selected($ordenacao === 'ranking')>Ranking de downloads</option>
                </select>
                <button type="submit"
                    class="rounded-md bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Buscar
                </button>
                @if ($busca !== '' || $ordenacao)
                    <a href="{{ route('home') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-center text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                @endif
            </form>
        </div>

        @if ($resultados !== null)
            @if ($resultados->isEmpty())
                <div class="mt-10 rounded-lg border border-white/10 bg-surface p-10 text-center">
                    <p class="text-sm text-on-surface-muted">Nenhum aplicativo encontrado.</p>
                </div>
            @else
                <div class="app-hub-grid mt-10">
                    @foreach ($resultados as $aplicativo)
                        <x-cartao-aplicativo :aplicativo="$aplicativo" />
                    @endforeach
                </div>
            @endif
        @else
            <section class="mt-12">
                <div class="mb-4">
                    <h2 class="font-display text-xl font-semibold tracking-tight text-white md:text-2xl">Mais baixados</h2>
                    <p class="mt-1 text-sm text-on-surface-muted">Ranking completo de downloads do HUB.</p>
                </div>
                @if ($maisBaixados->isEmpty())
                    <p class="py-10 text-sm text-on-surface-muted">Nenhum aplicativo disponível.</p>
                @else
                    <div class="app-hub-scroll">
                        @foreach ($maisBaixados as $indice => $aplicativo)
                            <x-cartao-aplicativo :aplicativo="$aplicativo" :posicao="$indice + 1" />
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="mt-12">
                <div class="mb-4">
                    <h2 class="font-display text-xl font-semibold tracking-tight text-white md:text-2xl">Todos os aplicativos</h2>
                    <p class="mt-1 text-sm text-on-surface-muted">Todos os aplicativos cadastrados no HUB.</p>
                </div>
                @if ($todosAplicativos->isEmpty())
                    <p class="py-10 text-sm text-on-surface-muted">Nenhum aplicativo disponível.</p>
                @else
                    <div class="app-hub-scroll">
                        @foreach ($todosAplicativos as $aplicativo)
                            <x-cartao-aplicativo :aplicativo="$aplicativo" />
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
    </section>
@endsection
