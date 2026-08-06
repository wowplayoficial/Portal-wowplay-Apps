@extends('layouts.app')

@section('titulo', $aplicativo->nome)

@section('content')
    @php
        $capa = $aplicativo->imagens->firstWhere('tipo', 'capa');
        $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
        $galeria = $aplicativo->imagens->where('tipo', 'galeria')->sortBy('ordem');
    @endphp

    {{-- Hero com capa e gradiente escuro (elevação do DESIGN) --}}
    <section class="relative mt-6 overflow-hidden rounded-lg border border-white/10">
        <div class="relative h-56 md:h-80">
            @if ($capa)
                <img src="{{ route('imagens.exibir', $capa) }}" alt="{{ $aplicativo->nome }}"
                    class="absolute inset-0 h-full w-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-background via-background/60 to-transparent"></div>
        </div>
    </section>

    <section class="pb-12">
        <div class="-mt-10 flex flex-col gap-5 md:flex-row md:items-end md:gap-6">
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
            </aside>
        </div>

        @if ($galeria->isNotEmpty())
            <div class="mt-10">
                <h2 class="font-display text-lg font-semibold text-white">Galeria</h2>
                <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($galeria as $imagem)
                        <a href="{{ route('imagens.exibir', $imagem) }}" target="_blank" rel="noopener noreferrer"
                            class="group overflow-hidden rounded-md border border-white/10 transition hover:border-primary/50">
                            <img src="{{ route('imagens.exibir', $imagem) }}" alt="Galeria de {{ $aplicativo->nome }}"
                                class="aspect-video w-full object-cover transition duration-300 group-hover:scale-105">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
