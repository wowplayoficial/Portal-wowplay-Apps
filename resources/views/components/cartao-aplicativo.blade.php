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

    @if ($posicao !== null)
        <span class="absolute left-2 top-2 rounded bg-primary px-2 py-0.5 font-display text-sm font-bold text-white shadow-lg">
            {{ $posicao }}º
        </span>
    @endif
</article>
