@extends('layouts.app')

@section('titulo', $aplicativo->nome)

@section('content')
    @php
        $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
        $links = $aplicativo->linksDownload->values();
    @endphp

    <section class="mx-auto w-full max-w-3xl pb-12">
        {{-- Passo 3 do fluxo de download: o método (meio de download) é
             escolhido aqui; o registro do download acontece na confirmação
             (POST), antes do redirecionamento para o link externo. --}}
        <div class="mt-6 flex justify-center">
            <x-stepper :passoAtual="3" />
        </div>

        <div class="mt-8 flex flex-col items-center gap-4 text-center">
            @if ($icone)
                <img src="{{ route('imagens.exibir', $icone) }}" alt="Ícone de {{ $aplicativo->nome }}"
                    class="h-16 w-16 flex-none rounded-lg border border-white/10 bg-surface object-cover object-center shadow-lg md:h-20 md:w-20">
            @endif
            <div class="min-w-0">
                <h1 class="font-display text-2xl font-semibold tracking-tight text-white md:text-3xl">{{ $aplicativo->nome }}</h1>
                <p class="mt-1 text-sm text-on-surface-muted">Versão {{ $aplicativo->versao }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <div class="text-center">
                <h2 class="font-display text-xl font-semibold text-white">Escolha o método de download</h2>
                <p class="mt-1 text-sm text-on-surface-muted">Selecione o método para baixar {{ $aplicativo->nome }}.</p>
                <span class="mt-3 inline-flex items-center gap-2 rounded-md border border-primary/50 bg-primary/10 px-3 py-1.5 text-xs font-semibold text-primary-soft">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    {{ $plataforma->nome }}
                </span>
            </div>

            @if ($links->isEmpty())
                <p class="mt-6 text-center text-sm text-on-surface-muted">Nenhum método de download disponível para esta plataforma.</p>
            @else
                <div class="mt-6 flex flex-wrap justify-center gap-4">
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

                <p class="mt-5 text-center text-xs text-on-surface-muted">Ao confirmar, o download abre em uma nova aba.</p>
            @endif

            <div class="mt-6 flex justify-center border-t border-white/10 pt-4">
                <a href="{{ route('catalogo.detalhe', $aplicativo) }}"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-md border border-white/20 px-4 py-2 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                        <path fill-rule="evenodd" d="M7.793 2.232a.75.75 0 0 1-.025 1.06L3.622 7.25h10.003a5.375 5.375 0 0 1 0 10.75H10.75a.75.75 0 0 1 0-1.5h2.875a3.875 3.875 0 0 0 0-7.75H3.622l4.146 3.957a.75.75 0 0 1-1.036 1.085l-5.5-5.25a.75.75 0 0 1 0-1.085l5.5-5.25a.75.75 0 0 1 1.06.025Z" clip-rule="evenodd" />
                    </svg>
                    Trocar plataforma
                </a>
            </div>
        </div>
    </section>
@endsection
