@props(['aplicativo', 'posicao' => null])

@php
    $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
@endphp

<article {{ $attributes->merge(['class' => 'group relative']) }}>
    <a href="{{ route('catalogo.detalhe', $aplicativo) }}" aria-label="{{ $aplicativo->nome }}"
        class="app-card-link">
        <div class="app-card-icone">
            @if ($icone)
                <img src="{{ route('imagens.exibir', $icone) }}" alt="{{ $aplicativo->nome }}" loading="lazy">
            @else
                <span class="font-display text-2xl font-bold text-primary-soft/50">{{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}</span>
            @endif
        </div>

        <h3 class="app-card-nome">{{ $aplicativo->nome }}</h3>

        <div class="app-card-categorias">
            @foreach ($aplicativo->categorias->take(2) as $categoria)
                <span class="truncate rounded bg-surface-highest px-1.5 py-0.5 text-[10px] font-medium text-on-surface-muted">{{ $categoria->nome }}</span>
            @endforeach
        </div>

        <p class="app-card-versao">Versão {{ $aplicativo->versao }}</p>
    </a>

    <div class="app-card-acoes">
        <form method="POST" action="{{ route('catalogo.baixar.direto', $aplicativo) }}" target="_blank" rel="noopener" class="min-w-0 flex-1">
            @csrf
            <button type="submit" title="Baixar pelo primeiro método disponível"
                class="app-btn app-btn-primario">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 flex-none">
                    <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                    <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                </svg>
                <span class="truncate">Download direto</span>
            </button>
        </form>

        <a href="{{ route('catalogo.detalhe', $aplicativo) }}" title="Escolher plataforma e método"
            class="app-btn app-btn-secundario min-w-0 flex-1">
            <span class="truncate">Escolher opção</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 flex-none">
                <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75Zm0 10.5a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5a.75.75 0 0 1-.75-.75ZM2 10a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
            </svg>
        </a>
    </div>

    <a href="{{ route('relatos.criar', $aplicativo) }}" title="Relatar um problema deste aplicativo"
        class="app-btn app-btn-secundario app-btn-relato">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 flex-none">
            <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
        </svg>
        <span class="truncate">Relatar problema</span>
    </a>

    @if ($posicao !== null)
        <span class="absolute left-2 top-2 rounded bg-primary px-2 py-0.5 font-display text-sm font-bold text-white shadow-lg">
            {{ $posicao }}º
        </span>
    @endif
</article>
