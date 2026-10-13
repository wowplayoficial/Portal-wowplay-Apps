@props(['aplicativo', 'posicao' => null])

@php
    $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
@endphp

<article {{ $attributes->merge(['class' => 'group relative flex flex-col h-full rounded-xl border border-white/10 bg-surface-container/70 p-4 transition-all duration-300 hover:-translate-y-1 hover:border-primary/50 hover:bg-surface-container hover:shadow-[0_8px_30px_rgba(229,9,20,0.25)] text-center items-center justify-between']) }}>
    @if ($posicao !== null)
        <span class="absolute left-3 top-3 z-10 rounded bg-primary px-2 py-0.5 font-display text-xs font-bold text-white shadow-lg ring-1 ring-white/20">
            {{ $posicao }}º
        </span>
    @endif

    {{-- Link e corpo do card centralizados --}}
    <a href="{{ route('catalogo.detalhe', $aplicativo) }}" aria-label="{{ $aplicativo->nome }}"
        class="app-card-link flex flex-col items-center justify-center text-center w-full outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg">
        
        <div class="app-card-icone mx-auto flex h-16 w-16 flex-none items-center justify-center overflow-hidden rounded-2xl bg-surface-highest border border-white/10 shadow-inner group-hover:border-primary/40 transition-colors p-1">
            @if ($icone)
                <img src="{{ route('imagens.exibir', $icone) }}" alt="{{ $aplicativo->nome }}" loading="lazy" class="h-full w-full object-contain object-center block">
            @else
                <span class="flex h-full w-full items-center justify-center text-center font-display text-2xl font-bold text-primary-soft/60 leading-none">{{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}</span>
            @endif
        </div>

        <h3 class="app-card-nome mt-3 w-full text-center truncate font-display text-base font-semibold text-white transition group-hover:text-primary" title="{{ $aplicativo->nome }}">
            {{ $aplicativo->nome }}
        </h3>

        <div class="app-card-categorias mt-1.5 flex min-h-[22px] w-full flex-wrap items-center justify-center text-center gap-1">
            @forelse ($aplicativo->categorias->take(2) as $categoria)
                <span class="truncate rounded bg-surface-highest px-1.5 py-0.5 text-[10px] font-medium text-on-surface-muted border border-white/5">{{ $categoria->nome }}</span>
            @empty
                <span class="text-[10px] text-transparent select-none">-</span>
            @endforelse
        </div>

        <p class="app-card-versao mt-1 w-full text-center text-[11px] text-on-surface-muted">
            Versão {{ $aplicativo->versao }}
        </p>
    </a>

    {{-- Ações alinhadas uniformemente no rodapé do card --}}
    <div class="mt-auto flex flex-col gap-2 pt-4 w-full">
        <div class="app-card-acoes flex flex-col gap-2 w-full">
            <form method="POST" action="{{ route('catalogo.baixar.direto', $aplicativo) }}" target="_blank" rel="noopener" class="w-full">
                @csrf
                <button type="submit" title="Baixar pelo primeiro método disponível"
                    class="app-btn app-btn-primario w-full flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                        <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                        <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                    </svg>
                    <span class="truncate">Download direto</span>
                </button>
            </form>

            <a href="{{ route('catalogo.detalhe', $aplicativo) }}" title="Escolher plataforma e método"
                class="app-btn app-btn-secundario w-full flex items-center justify-center gap-2">
                <span class="truncate">Escolher opção</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                    <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75Zm0 10.5a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5a.75.75 0 0 1-.75-.75ZM2 10a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>

        <a href="{{ route('relatos.criar', $aplicativo) }}" title="Relatar um problema deste aplicativo"
            class="app-btn app-btn-secundario app-btn-relato w-full text-[11px] py-1.5 min-h-[36px] flex items-center justify-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 flex-none text-error/80">
                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <span class="truncate">Relatar problema</span>
        </a>
    </div>
</article>
