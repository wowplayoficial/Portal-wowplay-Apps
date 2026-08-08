@extends('layouts.app')

@section('titulo', $aplicativo->nome)

@section('content')
    @php
        $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
    @endphp

    <section class="mx-auto w-full max-w-5xl pb-12">
        {{-- Passo 1 do fluxo de download: aplicativo escolhido; o usuário
             escolhe a plataforma para seguir para o método (passo 2). --}}
        <div class="mt-6 flex justify-center">
            <x-stepper :passoAtual="2" />
        </div>

        <div class="mt-8 flex flex-col items-center gap-5 text-center md:flex-row md:justify-center md:gap-6">
            @if ($icone)
                <img src="{{ route('imagens.exibir', $icone) }}" alt="Ícone de {{ $aplicativo->nome }}"
                    class="h-20 w-20 flex-none rounded-lg border border-white/10 bg-surface object-cover object-center shadow-lg md:h-28 md:w-28">
            @endif
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-semibold tracking-tight text-white md:text-5xl">{{ $aplicativo->nome }}</h1>
                <div class="mt-2 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-sm text-on-surface-muted">
                    <span>Versão {{ $aplicativo->versao }}</span>
                    <span>Atualizado em {{ $aplicativo->data_atualizacao->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap justify-center gap-2">
            @foreach ($aplicativo->categorias as $categoria)
                <span class="rounded bg-surface-high px-3 py-1 text-xs font-semibold text-on-surface">{{ $categoria->nome }}</span>
            @endforeach
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-3">
            <aside class="space-y-6">
                {{-- Escolha da plataforma (passo 2 do stepper): cada plataforma
                     compatível leva à tela de métodos de download (passo 3). --}}
                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <h3 class="font-display text-base font-semibold text-white">Escolha a plataforma</h3>
                    <p class="mt-1 text-sm text-on-surface-muted">Selecione a plataforma para ver os métodos de download.</p>

                    @if ($aplicativo->linksDownload->isEmpty())
                        <p class="mt-3 text-sm text-on-surface-muted">Nenhum método de download disponível para este aplicativo.</p>
                    @else
                        <div class="mt-3 grid gap-2">
                            @foreach ($aplicativo->plataformas as $plataforma)
                                @php
                                    $plataformaTemLinks = $aplicativo->linksDownload->contains('plataforma_id', $plataforma->id);
                                @endphp
                                <a href="{{ route('catalogo.stepper.metodo', [$aplicativo, $plataforma]) }}"
                                    class="flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary {{ $plataformaTemLinks ? '' : 'pointer-events-none opacity-50' }}">
                                    {{ $plataforma->nome }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 border-t border-white/10 pt-4">
                        <form method="POST" action="{{ route('catalogo.baixar.direto', $aplicativo) }}">
                            @csrf
                            <button type="submit"
                                class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                    <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                                    <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                                </svg>
                                Download direto
                            </button>
                        </form>
                        <p class="mt-2 text-center text-xs text-on-surface-muted">Baixa pelo primeiro método disponível, sem etapas.</p>
                    </div>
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
                        class="mt-3 flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Enviar problema
                    </a>
                </div>
            </aside>

            <div class="lg:col-span-2">
                <h2 class="font-display text-lg font-semibold text-white">Sobre o aplicativo</h2>
                <div class="conteudo-markdown mt-4">
                    {!! $descricaoHtml !!}
                </div>
            </div>
        </div>
    </section>
@endsection
