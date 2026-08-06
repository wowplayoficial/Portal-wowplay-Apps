@props(['titulo', 'descricao' => null])

<section class="mt-12">
    <div class="mb-4 flex items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-semibold tracking-tight text-white md:text-2xl">{{ $titulo }}</h2>
            @if ($descricao)
                <p class="mt-1 text-sm text-on-surface-muted">{{ $descricao }}</p>
            @endif
        </div>
        <div class="hidden shrink-0 items-center gap-2 md:flex">
            <button type="button" data-carrossel-ant aria-label="Rolar para trás"
                class="rounded-full border border-white/20 p-2 text-on-surface transition hover:border-primary hover:text-primary">←</button>
            <button type="button" data-carrossel-prox aria-label="Rolar para frente"
                class="rounded-full border border-white/20 p-2 text-on-surface transition hover:border-primary hover:text-primary">→</button>
        </div>
    </div>

    <div data-carrossel-trilho class="flex gap-2 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        {{ $slot }}
    </div>
</section>
