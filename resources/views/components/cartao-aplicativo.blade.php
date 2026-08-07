@props(['aplicativo', 'posicao' => null])

@php
    $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
    $capa = $aplicativo->imagens->firstWhere('tipo', 'capa');
    $imagemExibida = $icone ?? $capa;
    $proporcao = $imagemExibida ? app(\App\Services\ImagemService::class)->proporcao($imagemExibida) : null;
@endphp

<article {{ $attributes->merge(['class' => 'group relative']) }}>
    <a href="{{ route('catalogo.detalhe', $aplicativo) }}" aria-label="{{ $aplicativo->nome }}"
        style="aspect-ratio: {{ $proporcao ?? '1 / 1' }}"
        class="relative block w-40 overflow-hidden rounded-lg border border-white/10 bg-surface-highest transition duration-300 hover:border-primary/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/60">
        @if ($icone)
            <img src="{{ route('imagens.exibir', $icone) }}" alt="{{ $aplicativo->nome }}" loading="lazy"
                class="absolute inset-0 h-full w-full object-cover object-center transition duration-300 group-hover:scale-105">
        @elseif ($capa)
            <img src="{{ route('imagens.exibir', $capa) }}" alt="{{ $aplicativo->nome }}" loading="lazy"
                class="absolute inset-0 h-full w-full object-cover object-center transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center rounded-lg bg-gradient-to-br from-surface-high to-surface-highest">
                <span class="font-display text-4xl font-bold text-primary-soft/50">{{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}</span>
            </div>
        @endif
    </a>

    <div class="pt-3">
        <h3 class="app-card-nome">{{ $aplicativo->nome }}</h3>
        <div class="app-card-categorias">
            @foreach ($aplicativo->categorias->take(2) as $categoria)
                <span class="rounded bg-surface-highest px-1.5 py-0.5 text-[11px] font-medium text-on-surface-muted">{{ $categoria->nome }}</span>
            @endforeach
        </div>
        <p class="app-card-versao">Versão {{ $aplicativo->versao }}</p>
    </div>

    @if ($posicao !== null)
        <span class="absolute left-2 top-2 rounded bg-primary px-2 py-0.5 font-display text-sm font-bold text-white shadow-lg">
            {{ $posicao }}º
        </span>
    @endif
</article>
