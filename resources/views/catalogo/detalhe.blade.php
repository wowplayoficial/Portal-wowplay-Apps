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

        {{-- Passo 2 do fluxo: escolha da plataforma em destaque, com os ícones
             das plataformas centralizados (FSD seção 11). --}}
        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <div class="text-center">
                <h2 class="font-display text-xl font-semibold text-white">Escolha a plataforma</h2>
                <p class="mt-1 text-sm text-on-surface-muted">Selecione a plataforma para ver os métodos de download.</p>
            </div>

            @if ($aplicativo->linksDownload->isEmpty())
                <p class="mt-6 text-center text-sm text-on-surface-muted">Nenhum método de download disponível para este aplicativo.</p>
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

            <div class="mt-6 border-t border-white/10 pt-5">
                <form method="POST" action="{{ route('catalogo.baixar.direto', $aplicativo) }}" target="_blank" rel="noopener" class="flex justify-center">
                    @csrf
                    <button type="submit"
                        class="flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                            <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                        </svg>
                        Download direto
                    </button>
                </form>
                <p class="mt-2 text-center text-xs text-on-surface-muted">Baixa pelo método "direto" cadastrado, sem etapas.</p>
            </div>
        </div>
    </section>
@endsection
