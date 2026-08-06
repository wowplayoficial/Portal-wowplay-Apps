@extends('layouts.app')

@section('titulo', $aplicativo->nome)

@section('content')
    @php
        $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
        $galeria = $aplicativo->imagens->where('tipo', 'galeria')->sortBy('ordem');
    @endphp

    <section class="pb-12">
        <div class="mt-6 flex flex-col gap-5 md:flex-row md:items-center md:gap-6">
            @if ($icone)
                <img src="{{ route('imagens.exibir', $icone) }}" alt="Ícone de {{ $aplicativo->nome }}"
                    class="h-20 w-20 flex-none rounded-lg border border-white/10 bg-surface object-contain p-1.5 shadow-lg md:h-28 md:w-28">
            @endif
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-semibold tracking-tight text-white md:text-5xl">{{ $aplicativo->nome }}</h1>
                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-on-surface-muted">
                    <span>{{ $aplicativo->desenvolvedor }}</span>
                    <span>Versão {{ $aplicativo->versao }}</span>
                    <span>Atualizado em {{ $aplicativo->data_atualizacao->format('d/m/Y') }}</span>
                    @if ($aplicativo->tamanho_arquivo)
                        <span>{{ $aplicativo->tamanho_arquivo }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            @foreach ($aplicativo->categorias as $categoria)
                <span class="rounded bg-surface-high px-3 py-1 text-xs font-semibold text-on-surface">{{ $categoria->nome }}</span>
            @endforeach
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="font-display text-lg font-semibold text-white">Sobre o aplicativo</h2>
                <div class="conteudo-markdown mt-4">
                    {!! $descricaoHtml !!}
                </div>

                @if ($aplicativo->observacoes)
                    <div class="mt-8 rounded-lg border border-white/10 bg-surface p-5">
                        <h3 class="font-display text-base font-semibold text-white">Observações</h3>
                        <p class="mt-2 whitespace-pre-line text-sm text-on-surface-muted">{{ $aplicativo->observacoes }}</p>
                    </div>
                @endif
            </div>

            <aside class="space-y-6">
                {{-- Fluxo de download (FSD seções 12, 13 e 14): seleção de
                     plataforma e métodos ativos; o registro ocorre antes do
                     redirecionamento para o link externo. --}}
                <div class="rounded-lg border border-white/10 bg-surface p-5" data-baixar-grupos>
                    <h3 class="font-display text-base font-semibold text-white">Baixar</h3>

                    @if ($aplicativo->linksDownload->isEmpty())
                        <p class="mt-3 text-sm text-on-surface-muted">Nenhum método de download disponível para esta plataforma.</p>
                    @else
                        @php
                            $plataformaPadrao = $aplicativo->plataformas->first(
                                fn ($plataforma) => $aplicativo->linksDownload->contains('plataforma_id', $plataforma->id)
                            )?->id;
                        @endphp
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($aplicativo->plataformas as $plataforma)
                                <input type="radio" name="plataforma-baixar" value="{{ $plataforma->id }}"
                                    id="plataforma-baixar-{{ $plataforma->id }}" data-baixar-plataforma
                                    @checked($plataforma->id === $plataformaPadrao)
                                    class="peer sr-only">
                                <label for="plataforma-baixar-{{ $plataforma->id }}"
                                    class="cursor-pointer rounded-md border border-outline/50 px-3 py-2 text-xs font-semibold text-on-surface-muted transition peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white hover:border-primary/60">
                                    {{ $plataforma->nome }}
                                </label>
                            @endforeach
                        </div>

                        @foreach ($aplicativo->plataformas as $plataforma)
                            @php
                                $linksDaPlataforma = $aplicativo->linksDownload
                                    ->where('plataforma_id', $plataforma->id)
                                    ->values();
                            @endphp
                            <div class="mt-3 space-y-2" data-baixar-painel="{{ $plataforma->id }}">
                                @forelse ($linksDaPlataforma as $link)
                                    <form method="POST" action="{{ route('catalogo.baixar', $aplicativo) }}">
                                        @csrf
                                        <input type="hidden" name="plataforma_id" value="{{ $plataforma->id }}">
                                        <input type="hidden" name="link_id" value="{{ $link->id }}">
                                        <button type="submit"
                                            class="flex w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                                            Baixar — {{ $link->rotuloMetodo() }}
                                        </button>
                                    </form>
                                @empty
                                    <p class="text-sm text-on-surface-muted">Nenhum método de download disponível para esta plataforma.</p>
                                @endforelse
                            </div>
                        @endforeach

                        <p class="mt-4 text-xs text-on-surface-muted">Ao confirmar, você será direcionado ao link externo do aplicativo.</p>
                    @endif
                </div>

                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h3 class="font-display text-base font-semibold text-white">Compatibilidade</h3>
                    <ul class="mt-3 space-y-2 text-sm text-on-surface-muted">
                        @forelse ($aplicativo->plataformas as $plataforma)
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 flex-none rounded-full bg-primary"></span>
                                {{ $plataforma->nome }}
                            </li>
                        @empty
                            <li>Nenhuma plataforma informada.</li>
                        @endforelse
                    </ul>
                </div>

                @if ($aplicativo->link_youtube || $aplicativo->link_google_drive)
                    <div class="rounded-lg border border-white/10 bg-surface p-5">
                        <h3 class="font-display text-base font-semibold text-white">Demonstração</h3>
                        <div class="mt-3 space-y-2">
                            @if ($aplicativo->link_youtube)
                                <a href="{{ $aplicativo->link_youtube }}" target="_blank" rel="noopener noreferrer"
                                    class="flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
                                    Assistir no YouTube
                                </a>
                            @endif
                            @if ($aplicativo->link_google_drive)
                                <a href="{{ $aplicativo->link_google_drive }}" target="_blank" rel="noopener noreferrer"
                                    class="flex items-center gap-2 rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                                    Abrir no Google Drive
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Envio de problema (FSD seções 12, 13 e 14): o usuário
                     registra um relato vinculado ao aplicativo com status
                     inicial "Aberto". --}}
                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h3 class="font-display text-base font-semibold text-white">Encontrou um problema?</h3>
                    <p class="mt-1 text-sm text-on-surface-muted">Reporte para a equipe acompanhar e resolver.</p>
                    <a href="{{ route('relatos.criar', $aplicativo) }}"
                        class="mt-3 flex items-center justify-center gap-2 rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Enviar problema
                    </a>
                </div>
            </aside>
        </div>

        @if ($galeria->isNotEmpty())
            <div class="mt-10">
                <h2 class="font-display text-lg font-semibold text-white">Galeria</h2>
                <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($galeria as $imagem)
                        <a href="{{ route('imagens.exibir', $imagem) }}" target="_blank" rel="noopener noreferrer"
                            class="flex h-40 w-full max-w-[300px] items-center justify-center overflow-hidden rounded-lg border border-white/10 bg-surface transition hover:border-primary/50">
                            <img src="{{ route('imagens.exibir', $imagem) }}" alt="Galeria de {{ $aplicativo->nome }}"
                                class="block h-full w-full object-cover object-center transition duration-300 group-hover:scale-105">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
