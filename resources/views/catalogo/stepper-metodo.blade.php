@extends('layouts.app')

@section('titulo', $aplicativo->nome)

@section('content')
    @php
        $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
        $links = $aplicativo->linksDownload->values();

        $youtubeEmbedUrl = null;
        if (!empty($aplicativo->link_youtube)) {
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $aplicativo->link_youtube, $matches)) {
                $youtubeEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $matches[1];
            }
        }
    @endphp

    <section class="mx-auto w-full max-w-4xl space-y-8 pb-16">
        {{-- Passo 3 do fluxo de download: escolha do método --}}
        <div class="flex justify-center">
            <x-stepper :passoAtual="3" />
        </div>

        <div class="flex flex-col items-center gap-4 text-center">
            <div class="flex h-20 w-20 flex-none items-center justify-center overflow-hidden rounded-2xl border border-white/15 bg-surface-highest shadow-2xl p-1.5">
                @if ($icone)
                    <img src="{{ route('imagens.exibir', $icone) }}" alt="Ícone de {{ $aplicativo->nome }}" class="h-full w-full object-contain object-center block">
                @else
                    <span class="flex h-full w-full items-center justify-center text-center font-display text-3xl font-bold text-primary-soft/60 leading-none">{{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}</span>
                @endif
            </div>
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-bold tracking-tight text-white">{{ $aplicativo->nome }}</h1>
                <p class="mt-1 text-sm text-on-surface-muted">Versão {{ $aplicativo->versao }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-surface-container-low p-6 md:p-8">
            <div class="text-center">
                <h2 class="font-display text-2xl font-bold tracking-tight text-white">Escolha o método de download</h2>
                <p class="mt-1 text-sm text-on-surface-muted">Selecione o método para baixar {{ $aplicativo->nome }}.</p>
                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-primary/40 bg-primary/10 px-3.5 py-1 text-xs font-bold text-primary-soft">
                    <span class="h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                    Plataforma: {{ $plataforma->nome }}
                </div>
            </div>

            @if ($links->isEmpty())
                <div class="mt-6 rounded-xl border border-white/5 bg-surface-highest/50 p-6 text-center">
                    <p class="text-sm text-on-surface-muted">Nenhum método de download disponível para esta plataforma.</p>
                </div>
            @else
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @foreach ($links as $link)
                        @php
                            $metodo = $metodos->get($link->metodo);
                            $inicial = mb_strtoupper(mb_substr($link->rotuloMetodo(), 0, 1));
                        @endphp
                        <form method="POST" action="{{ route('catalogo.baixar', $aplicativo) }}" target="_blank" rel="noopener">
                            @csrf
                            <input type="hidden" name="plataforma_id" value="{{ $plataforma->id }}">
                            <input type="hidden" name="link_id" value="{{ $link->id }}">
                            <button type="submit" class="plataforma-cartao" title="Baixar por {{ $link->rotuloMetodo() }}">
                                <span class="plataforma-cartao-icone">
                                    @if ($metodo && $metodo->temIcone())
                                        <img src="{{ route('metodos.icone', $metodo) }}" alt="Ícone de {{ $link->rotuloMetodo() }}">
                                    @else
                                        <span>{{ $inicial }}</span>
                                    @endif
                                </span>
                                <span class="plataforma-cartao-nome">{{ $link->rotuloMetodo() }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>

                <p class="mt-6 text-center text-xs text-on-surface-muted">Ao confirmar, o download será iniciado em uma nova aba.</p>
            @endif

            <div class="mt-8 flex justify-center border-t border-white/10 pt-5">
                <a href="{{ route('catalogo.detalhe', $aplicativo) }}"
                    class="app-btn app-btn-secundario">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                        <path fill-rule="evenodd" d="M7.793 2.232a.75.75 0 0 1-.025 1.06L3.622 7.25h10.003a5.375 5.375 0 0 1 0 10.75H10.75a.75.75 0 0 1 0-1.5h2.875a3.875 3.875 0 0 0 0-7.75H3.622l4.146 3.957a.75.75 0 0 1-1.036 1.085l-5.5-5.25a.75.75 0 0 1 0-1.085l5.5-5.25a.75.75 0 0 1 1.06.025Z" clip-rule="evenodd" />
                    </svg>
                    <span>Trocar plataforma</span>
                </a>
            </div>
        </div>

        {{-- SEÇÃO DE VÍDEO TUTORIAL & DEMONSTRAÇÃO --}}
        @if ($aplicativo->link_youtube || $aplicativo->link_google_drive)
            <div class="rounded-2xl border border-white/10 bg-surface-container-low p-6 md:p-8">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between border-b border-white/10 pb-4">
                    <div>
                        <h2 class="font-display text-xl font-bold tracking-tight text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-primary">
                                <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15ZM10.5 8.75l5.25 3.25-5.25 3.25V8.75Z" />
                            </svg>
                            Vídeo Tutorial de Instalação
                        </h2>
                        <p class="text-xs text-on-surface-muted">Acompanhe o passo a passo em vídeo caso precise de ajuda.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($aplicativo->link_youtube)
                            <a href="{{ $aplicativo->link_youtube }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#cc181e] px-3.5 py-1.5 text-xs font-bold text-white transition hover:bg-[#e62117]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                                    <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>
                                </svg>
                                YouTube
                            </a>
                        @endif

                        @if ($aplicativo->link_google_drive)
                            <a href="{{ $aplicativo->link_google_drive }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/5 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:border-primary hover:bg-primary/10">
                                Google Drive
                            </a>
                        @endif
                    </div>
                </div>

                @if ($youtubeEmbedUrl)
                    <div class="mt-5 aspect-video w-full overflow-hidden rounded-xl border border-white/10 bg-black shadow-xl">
                        <iframe src="{{ $youtubeEmbedUrl }}" title="Tutorial {{ $aplicativo->nome }}"
                            class="h-full w-full" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>
                @endif
            </div>
        @endif
    </section>
@endsection
