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
                <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach ($resultados as $aplicativo)
                        <x-cartao-aplicativo :aplicativo="$aplicativo" class="w-full" />
                    @endforeach
                </div>
            @endif
        @else
            <x-carrossel titulo="Mais baixados" descricao="Ranking completo de downloads do HUB.">
                @forelse ($maisBaixados as $indice => $aplicativo)
                    <x-cartao-aplicativo :aplicativo="$aplicativo" :posicao="$indice + 1" class="w-60 sm:w-72" />
                @empty
                    <p class="py-10 text-sm text-on-surface-muted">Nenhum aplicativo disponível.</p>
                @endforelse
            </x-carrossel>

            @foreach ($categorias as $categoria)
                @if ($categoria->aplicativos->isEmpty())
                    @continue
                @endif
                <x-carrossel :titulo="$categoria->nome">
                    @foreach ($categoria->aplicativos as $aplicativo)
                        <x-cartao-aplicativo :aplicativo="$aplicativo" class="w-60 sm:w-72" />
                    @endforeach
                </x-carrossel>
            @endforeach
        @endif
    </section>
@endsection
