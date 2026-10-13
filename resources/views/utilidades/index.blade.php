@extends('layouts.app')

@section('titulo', 'Utilidades')

@section('content')
<div class="space-y-8">
    {{-- Cabeçalho da Página --}}
    <div class="border-b border-white/10 pb-6">
        <div class="flex flex-col gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 border border-primary/25 px-3 py-1 text-xs font-semibold text-primary-soft">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                    </svg>
                    Acessos Rápidos & Utilitários
                </span>
            </div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-white md:text-4xl">
                Utilidades
            </h1>
            <p class="max-w-3xl text-sm text-on-surface-muted md:text-base">
                Acesse seus painéis de gerenciamento e conheça os aplicativos e players web suportados.
            </p>
        </div>
    </div>

    {{-- Barra de Controle: Abas (Tabs) e Busca Rápida --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        {{-- Abas Interativas --}}
        <div class="inline-flex rounded-xl bg-surface-high/80 p-1 border border-white/10" role="tablist">
            <button type="button" 
                    onclick="selecionarAba('aplicativo')" 
                    id="tab-aplicativo" 
                    class="tab-btn rounded-lg px-4 py-2 text-xs md:text-sm font-bold transition-all duration-200 bg-primary text-white shadow-lg shadow-primary/20">
                Aplicativos ({{ $aplicativos->count() }})
            </button>
            <button type="button" 
                    onclick="selecionarAba('painel')" 
                    id="tab-painel" 
                    class="tab-btn rounded-lg px-4 py-2 text-xs md:text-sm font-semibold text-on-surface-muted hover:text-white transition-all duration-200">
                Painéis ({{ $paineis->count() }})
            </button>
            <button type="button" 
                    onclick="selecionarAba('todos')" 
                    id="tab-todos" 
                    class="tab-btn rounded-lg px-4 py-2 text-xs md:text-sm font-semibold text-on-surface-muted hover:text-white transition-all duration-200">
                Todos ({{ $todasUtilidades->count() }})
            </button>
        </div>

        {{-- Campo de Busca Instantânea --}}
        <div class="relative w-full sm:w-80">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-on-surface-muted">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                </svg>
            </div>
            <input type="text" 
                   id="input-busca-utilidades" 
                   oninput="filtrarCards()"
                   placeholder="Buscar aplicativo ou painel..." 
                   class="w-full rounded-xl border border-white/10 bg-surface-high/90 py-2.5 pl-10 pr-4 text-sm text-white placeholder:text-on-surface-muted/60 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary transition-all">
        </div>
    </div>

    {{-- Grid de Cards de Utilidades --}}
    <div id="grid-utilidades" class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
        @forelse ($todasUtilidades as $item)
            <article class="card-utilidade group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#181818]/90 p-4 transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:bg-[#1f1f1f] hover:shadow-xl hover:shadow-black/60"
                     data-tipo="{{ $item->tipo }}"
                     data-titulo="{{ mb_strtolower($item->titulo) }}">
                
                {{-- Badge de Tipo (sutil no canto superior direito) --}}
                <div class="absolute right-3 top-3">
                    <span class="rounded-md border px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider {{ $item->tipo === 'painel' ? 'border-amber-500/30 bg-amber-500/10 text-amber-300' : 'border-blue-500/30 bg-blue-500/10 text-blue-300' }}">
                        {{ $item->tipo === 'painel' ? 'Painel' : 'App' }}
                    </span>
                </div>

                {{-- Corpo Superior com Ícone e Título --}}
                <div class="flex flex-col items-center pt-2 text-center">
                    <div class="mb-3 flex h-20 w-20 items-center justify-center overflow-hidden rounded-2xl border border-white/10 bg-surface-highest/80 p-2 shadow-inner transition-transform group-hover:scale-105 md:h-24 md:w-24">
                        @if ($item->temImagem())
                            <img src="{{ $item->urlImagem() }}" 
                                 alt="{{ $item->titulo }}" 
                                 class="h-full w-full object-contain object-center"
                                 loading="lazy">
                        @else
                            <div class="flex h-full w-full items-center justify-center rounded-xl bg-gradient-to-br from-white/10 to-white/5 font-display text-2xl font-black text-primary-soft shadow-inner">
                                {{ mb_strtoupper(mb_substr($item->titulo, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <h3 class="font-display text-sm font-bold text-white transition-colors group-hover:text-primary md:text-base line-clamp-1" title="{{ $item->titulo }}">
                        {{ $item->titulo }}
                    </h3>

                    @if ($item->descricao)
                        <p class="mt-1 text-xs text-on-surface-muted line-clamp-2" title="{{ $item->descricao }}">
                            {{ $item->descricao }}
                        </p>
                    @endif
                </div>

                {{-- Botão de Ação Inferior --}}
                <div class="mt-4 pt-2 border-t border-white/5 w-full">
                    <a href="{{ $item->url }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="app-btn app-btn-primario app-btn-shine w-full py-2 px-3 text-xs font-bold rounded-xl flex items-center justify-center gap-1.5 shadow-md shadow-primary/20">
                        <span>{{ $item->tipo === 'painel' ? 'Acessar painel' : 'Abrir aplicativo' }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 flex-none opacity-80 group-hover:translate-x-0.5 transition-transform">
                            <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h4a.75.75 0 0 1 0 1.5h-4Z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-white/10 bg-surface/50 p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto h-12 w-12 text-on-surface-muted/40">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <p class="mt-4 text-base font-semibold text-white">Nenhuma utilidade cadastrada</p>
                <p class="mt-1 text-sm text-on-surface-muted">Novos aplicativos e painéis aparecerão aqui em breve.</p>
            </div>
        @endforelse
    </div>

    {{-- Mensagem quando a busca/filtro não encontrar resultados --}}
    <div id="busca-vazia" class="hidden rounded-2xl border border-white/10 bg-surface/50 p-12 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto h-12 w-12 text-on-surface-muted/40">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <p class="mt-4 text-base font-semibold text-white">Nenhum resultado encontrado</p>
        <p class="mt-1 text-sm text-on-surface-muted">Tente ajustar o termo da sua pesquisa ou trocar de aba.</p>
    </div>
</div>

<script>
    let abaSelecionada = 'aplicativo';

    function selecionarAba(tipo) {
        abaSelecionada = tipo;

        // Atualizar estilos dos botões das abas
        const tabs = ['aplicativo', 'painel', 'todos'];
        tabs.forEach(t => {
            const btn = document.getElementById('tab-' + t);
            if (btn) {
                if (t === tipo) {
                    btn.className = 'tab-btn rounded-lg px-4 py-2 text-xs md:text-sm font-bold transition-all duration-200 bg-primary text-white shadow-lg shadow-primary/20';
                } else {
                    btn.className = 'tab-btn rounded-lg px-4 py-2 text-xs md:text-sm font-semibold text-on-surface-muted hover:text-white transition-all duration-200';
                }
            }
        });

        filtrarCards();
    }

    function filtrarCards() {
        const input = document.getElementById('input-busca-utilidades');
        const termo = input ? input.value.trim().toLowerCase() : '';
        const cards = document.querySelectorAll('.card-utilidade');
        const emptyState = document.getElementById('busca-vazia');
        let visiveis = 0;

        cards.forEach(card => {
            const cardTipo = card.getAttribute('data-tipo');
            const cardTitulo = card.getAttribute('data-titulo') || '';

            const matchTipo = (abaSelecionada === 'todos') || (cardTipo === abaSelecionada);
            const matchBusca = (termo === '') || cardTitulo.includes(termo);

            if (matchTipo && matchBusca) {
                card.style.display = 'flex';
                visiveis++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visiveis > 0 || cards.length === 0);
        }
    }

    // Inicializa na aba padrão
    document.addEventListener('DOMContentLoaded', () => {
        selecionarAba('aplicativo');
    });
</script>
@endsection
