@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('content')
    <div class="space-y-10">
        {{-- Topo do Catálogo: Título e Filtro de Busca --}}
        <div class="flex flex-col gap-6 rounded-2xl border border-white/10 bg-surface-container-low/80 p-6 backdrop-blur-md lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="font-display text-3xl font-bold tracking-tight text-white md:text-4xl">Catálogo de Aplicativos</h1>
                <p class="mt-1.5 max-w-2xl text-sm text-on-surface-muted">
                    Explore os aplicativos disponíveis no HUB, pesquise por nome ou ordene por ranking de downloads.
                </p>
            </div>

            <form method="GET" action="{{ route('home') }}" class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-72">
                    <input type="text" name="busca" value="{{ $busca }}" placeholder="Buscar aplicativo..."
                        class="w-full rounded-xl border border-white/10 bg-surface-high/90 px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30">
                    @if ($busca)
                        <a href="{{ route('home') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-on-surface-muted hover:text-white">✕</a>
                    @endif
                </div>

                <select name="ordenacao"
                    class="w-full rounded-xl border border-white/10 bg-surface-high/90 px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 sm:w-52">
                    <option value="">Ordenar por</option>
                    <option value="alfa" @selected($ordenacao === 'alfa')>Alfabética A-Z</option>
                    <option value="ranking" @selected($ordenacao === 'ranking')>Mais baixados</option>
                </select>

                <button type="submit"
                    class="rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Buscar
                </button>

                @if ($busca !== '' || $ordenacao)
                    <a href="{{ route('home') }}" class="rounded-xl border border-white/20 px-4 py-2.5 text-center text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                @endif
            </form>
        </div>

        {{-- Exibição de Resultados Filtrados ou Carrosséis da Home --}}
        @if ($resultados !== null)
            {{-- Resultados da Busca / Ordenação em Grade Perfeitamente Alinhada --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold tracking-tight text-white md:text-2xl">
                        Resultados encontrados ({{ $resultados->count() }})
                    </h2>
                </div>

                @if ($resultados->isEmpty())
                    <div class="rounded-2xl border border-white/10 bg-surface-container-low p-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/5 text-on-surface-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-7 w-7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                        <p class="mt-4 text-base font-semibold text-white">Nenhum aplicativo encontrado.</p>
                        <p class="mt-1 text-sm text-on-surface-muted">Tente ajustar o termo de pesquisa ou remover os filtros aplicados.</p>
                        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
                            Ver todos os aplicativos
                        </a>
                    </div>
                @else
                    <div class="app-hub-grid">
                        @foreach ($resultados as $aplicativo)
                            <x-cartao-aplicativo :aplicativo="$aplicativo" />
                        @endforeach
                    </div>
                @endif
            </section>
        @else
            {{-- Carrossel 1: Mais Baixados (Streaming Style) --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between border-b border-white/5 pb-3">
                    <div>
                        <h2 class="font-display text-xl font-bold tracking-tight text-white md:text-2xl flex items-center gap-2">
                            <span class="inline-block h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                            Mais baixados
                        </h2>
                        <p class="text-xs text-on-surface-muted">Ranking dos aplicativos com maior número de downloads no HUB.</p>
                    </div>

                    @if (!$maisBaixados->isEmpty())
                        <div class="hidden items-center gap-2 sm:flex">
                            <button type="button" onclick="rolarCarrossel('carousel-ranking', -1)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white transition hover:border-primary hover:bg-primary/20" title="Rolar para esquerda">
                                ‹
                            </button>
                            <button type="button" onclick="rolarCarrossel('carousel-ranking', 1)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white transition hover:border-primary hover:bg-primary/20" title="Rolar para direita">
                                ›
                            </button>
                        </div>
                    @endif
                </div>

                @if ($maisBaixados->isEmpty())
                    <p class="py-8 text-sm text-on-surface-muted">Nenhum aplicativo disponível no momento.</p>
                @else
                    <div id="carousel-ranking" class="app-hub-scroll">
                        @foreach ($maisBaixados as $indice => $aplicativo)
                            <x-cartao-aplicativo :aplicativo="$aplicativo" :posicao="$indice + 1" />
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Carrossel 2: Todos os Aplicativos --}}
            <section class="space-y-4 pt-4">
                <div class="flex items-center justify-between border-b border-white/5 pb-3">
                    <div>
                        <h2 class="font-display text-xl font-bold tracking-tight text-white md:text-2xl">
                            Todos os aplicativos
                        </h2>
                        <p class="text-xs text-on-surface-muted">Catálogo completo de aplicativos homologados.</p>
                    </div>

                    @if (!$todosAplicativos->isEmpty())
                        <div class="hidden items-center gap-2 sm:flex">
                            <button type="button" onclick="rolarCarrossel('carousel-todos', -1)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white transition hover:border-primary hover:bg-primary/20" title="Rolar para esquerda">
                                ‹
                            </button>
                            <button type="button" onclick="rolarCarrossel('carousel-todos', 1)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white transition hover:border-primary hover:bg-primary/20" title="Rolar para direita">
                                ›
                            </button>
                        </div>
                    @endif
                </div>

                @if ($todosAplicativos->isEmpty())
                    <p class="py-8 text-sm text-on-surface-muted">Nenhum aplicativo disponível.</p>
                @else
                    <div id="carousel-todos" class="app-hub-scroll">
                        @foreach ($todosAplicativos as $aplicativo)
                            <x-cartao-aplicativo :aplicativo="$aplicativo" />
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
    </div>

    {{-- Script auxiliar para os botões de rolagem suave dos carrosséis --}}
    <script>
        function rolarCarrossel(id, direcao) {
            const carrossel = document.getElementById(id);
            if (carrossel) {
                const deslocamento = 300 * direcao;
                carrossel.scrollBy({ left: deslocamento, behavior: 'smooth' });
            }
        }
    </script>
@endsection
