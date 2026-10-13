@extends('layouts.app')

@section('titulo', $aplicativo->nome)

@section('content')
    @php
        $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');

        // Extrai o ID do YouTube para exibição do player incorporado caso exista
        $youtubeEmbedUrl = null;
        if (!empty($aplicativo->link_youtube)) {
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $aplicativo->link_youtube, $matches)) {
                $youtubeEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $matches[1];
            }
        }
    @endphp

    <section class="mx-auto w-full max-w-5xl space-y-8 pb-16">
        {{-- Stepper de Download (Passo 2: Plataforma) --}}
        <div class="flex justify-center">
            <x-stepper :passoAtual="2" />
        </div>

        {{-- Cabeçalho do Aplicativo --}}
        <div class="flex flex-col items-center gap-5 rounded-2xl border border-white/10 bg-surface-container-low/90 p-6 text-center backdrop-blur-md md:flex-row md:items-center md:text-left">
            <div class="flex h-24 w-24 flex-none items-center justify-center overflow-hidden rounded-2xl border border-white/15 bg-surface-highest shadow-2xl p-2">
                @if ($icone)
                    <img src="{{ route('imagens.exibir', $icone) }}" alt="Ícone de {{ $aplicativo->nome }}" class="h-full w-full object-contain object-center block">
                @else
                    <span class="flex h-full w-full items-center justify-center text-center font-display text-4xl font-bold text-primary-soft/60 leading-none">{{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}</span>
                @endif
            </div>

            <div class="min-w-0 flex-1">
                <h1 class="font-display text-3xl font-bold tracking-tight text-white md:text-4xl">{{ $aplicativo->nome }}</h1>
                
                <div class="mt-2 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs text-on-surface-muted md:justify-start">
                    <span class="rounded bg-white/5 px-2 py-0.5 font-semibold text-white">Versão {{ $aplicativo->versao }}</span>
                    <span>Atualizado em {{ $aplicativo->data_atualizacao->format('d/m/Y') }}</span>
                </div>

                <div class="mt-3 flex flex-wrap justify-center gap-1.5 md:justify-start">
                    @foreach ($aplicativo->categorias as $categoria)
                        <span class="rounded-md border border-white/10 bg-surface-highest/80 px-2.5 py-0.5 text-xs font-semibold text-on-surface">{{ $categoria->nome }}</span>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-none flex-col gap-2">
                <form method="POST" action="{{ route('catalogo.baixar.direto', $aplicativo) }}" target="_blank" rel="noopener">
                    @csrf
                    <button type="submit" class="app-btn app-btn-primario px-6 py-2.5 shadow-lg shadow-primary/20">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                            <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                        </svg>
                        <span>Download direto</span>
                    </button>
                </form>

                <a href="{{ route('relatos.criar', $aplicativo) }}" class="app-btn app-btn-secundario text-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 text-error">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <span>Relatar problema</span>
                </a>
            </div>
        </div>

        {{-- Passo 2: Escolha da Plataforma --}}
        <div class="rounded-2xl border border-white/10 bg-surface-container-low p-6 md:p-8">
            <div class="text-center">
                <h2 class="font-display text-2xl font-bold tracking-tight text-white">Escolha a plataforma</h2>
                <p class="mt-1 text-sm text-on-surface-muted">Selecione onde deseja instalar para acessar os métodos de download disponíveis.</p>
            </div>

            @if ($aplicativo->linksDownload->isEmpty())
                <div class="mt-6 rounded-xl border border-white/5 bg-surface-highest/50 p-6 text-center">
                    <p class="text-sm text-on-surface-muted">Nenhum método de download disponível para este aplicativo.</p>
                </div>
            @else
                <div class="mt-6 flex flex-wrap justify-center gap-4">
                    @forelse ($aplicativo->plataformas as $plataforma)
                        @php
                            $plataformaTemLinks = $aplicativo->linksDownload->contains('plataforma_id', $plataforma->id);
                        @endphp
                        <a href="{{ route('catalogo.stepper.metodo', [$aplicativo, $plataforma]) }}"
                            class="plataforma-cartao {{ $plataformaTemLinks ? '' : 'is-desabilitado' }}">
                            <span class="plataforma-cartao-icone">
                                @if ($plataforma->temIcone())
                                    <img src="{{ route('plataformas.icone', $plataforma) }}" alt="Ícone de {{ $plataforma->nome }}">
                                @else
                                    <span>{{ strtoupper(substr($plataforma->nome, 0, 1)) }}</span>
                                @endif
                            </span>
                            <span class="plataforma-cartao-nome">{{ $plataforma->nome }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-on-surface-muted">Nenhuma plataforma vinculada a este aplicativo.</p>
                    @endforelse
                </div>
            @endif
        </div>

        {{-- SEÇÃO DE VÍDEO TUTORIAL & DEMONSTRAÇÃO --}}
        @if ($aplicativo->link_youtube || $aplicativo->link_google_drive)
            <div class="rounded-2xl border border-white/10 bg-surface-container-low p-6 md:p-8">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between border-b border-white/10 pb-4">
                    <div>
                        <h2 class="font-display text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6 text-primary">
                                <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15ZM10.5 8.75l5.25 3.25-5.25 3.25V8.75Z" />
                            </svg>
                            Vídeo Tutorial & Demonstração
                        </h2>
                        <p class="text-sm text-on-surface-muted">Assista ao tutorial de instalação e demonstração do aplicativo.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @if ($aplicativo->link_youtube)
                            <a href="{{ $aplicativo->link_youtube }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#cc181e] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e62117] shadow-lg shadow-red-900/20">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                                    <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>
                                </svg>
                                Abrir no YouTube
                            </a>
                        @endif

                        @if ($aplicativo->link_google_drive)
                            <a href="{{ $aplicativo->link_google_drive }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/5 px-4 py-2 text-xs font-semibold text-white transition hover:border-primary hover:bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-blue-400">
                                    <path d="M12.01 1.99 4.5 15h4.5l7.5-13.01h-4.49zm7.5 13.01L15.75 8H8.25l3.75 7h7.51zM3.75 16.5l3.75 6.5h15l-3.75-6.5h-15z"/>
                                </svg>
                                Google Drive
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Player incorporado se for vídeo do YouTube --}}
                @if ($youtubeEmbedUrl)
                    <div class="mt-6 aspect-video w-full overflow-hidden rounded-2xl border border-white/10 bg-black shadow-2xl">
                        <iframe src="{{ $youtubeEmbedUrl }}" title="Tutorial {{ $aplicativo->nome }}"
                            class="h-full w-full" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>
                @endif
            </div>
        @endif

        {{-- Sobre o Aplicativo (Descrição Formatada) --}}
        @if (!empty($descricaoHtml))
            <div class="rounded-2xl border border-white/10 bg-surface-container-low p-6 md:p-8">
                <h2 class="font-display text-2xl font-bold tracking-tight text-white">Sobre o aplicativo</h2>
                <div class="conteudo-markdown mt-4 text-on-surface leading-relaxed">
                    {!! $descricaoHtml !!}
                </div>
            </div>
        @endif
    </section>
@endsection
