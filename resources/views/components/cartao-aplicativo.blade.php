@props(['aplicativo', 'posicao' => null])

@php
    $capa = $aplicativo->imagens->firstWhere('tipo', 'capa');
    $icone = $aplicativo->imagens->firstWhere('tipo', 'icone');
@endphp

<a href="{{ route('catalogo.detalhe', $aplicativo) }}"
    {{ $attributes->merge(['class' => 'group relative block flex-none overflow-hidden rounded-md border border-white/10 bg-surface transition duration-300 hover:z-10 hover:scale-105 hover:border-primary/50 hover:shadow-[0_8px_40px_rgba(0,0,0,0.6)]']) }}>
    @if ($capa)
        <div class="aspect-video overflow-hidden">
            <img src="{{ route('imagens.exibir', $capa) }}" alt="{{ $aplicativo->nome }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        </div>
    @else
        <div class="flex aspect-video items-center justify-center bg-gradient-to-br from-surface-high to-surface-highest p-6">
            @if ($icone)
                <img src="{{ route('imagens.exibir', $icone) }}" alt="{{ $aplicativo->nome }}"
                    class="h-16 w-16 rounded-md object-contain">
            @else
                <span class="font-display text-3xl font-bold text-primary-soft/50">{{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}</span>
            @endif
        </div>
    @endif

    <div class="p-4">
        <h3 class="truncate font-display text-base font-semibold text-white">{{ $aplicativo->nome }}</h3>
        <div class="mt-1.5 flex flex-wrap gap-1">
            @foreach ($aplicativo->categorias->take(2) as $categoria)
                <span class="rounded bg-surface-highest px-1.5 py-0.5 text-[11px] font-medium text-on-surface-muted">{{ $categoria->nome }}</span>
            @endforeach
        </div>
        <p class="mt-1.5 text-xs text-on-surface-muted">Versão {{ $aplicativo->versao }}</p>
    </div>

    @if ($posicao !== null)
        <span class="absolute left-2 top-2 rounded bg-primary px-2 py-0.5 font-display text-sm font-bold text-white shadow-lg">
            {{ $posicao }}º
        </span>
    @endif
</a>
