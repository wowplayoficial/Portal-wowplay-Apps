@props(['passoAtual' => 1])

@php
    $passos = [
        1 => 'Aplicativo',
        2 => 'Plataforma',
        3 => 'Método',
    ];
@endphp

{{-- Indicador de passos do fluxo de download (stepper): Aplicativo →
     Plataforma → Método. O passo atual recebe destaque; os passos anteriores
     são marcados como concluídos. --}}
<ol {{ $attributes->merge(['class' => 'flex items-center gap-2 md:gap-3']) }}>
    @foreach ($passos as $numero => $nome)
        @php
            $concluido = $numero < $passoAtual;
            $atual = $numero === $passoAtual;
        @endphp
        <li class="flex items-center gap-2 md:gap-3">
            <div class="flex items-center gap-2">
                <span @class([
                    'flex h-7 w-7 flex-none items-center justify-center rounded-full text-xs font-bold transition',
                    'bg-primary text-white' => $atual,
                    'bg-surface-highest text-on-surface' => $concluido,
                    'border border-white/20 text-on-surface-muted' => ! $atual && ! $concluido,
                ])>
                    @if ($concluido)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                        </svg>
                    @else
                        {{ $numero }}
                    @endif
                </span>
                <span @class([
                    'text-xs font-semibold transition md:text-sm',
                    'text-white' => $atual,
                    'text-on-surface' => $concluido,
                    'text-on-surface-muted' => ! $atual && ! $concluido,
                ])>
                    {{ $nome }}
                </span>
            </div>

            @if (! $loop->last)
                <span class="h-px w-6 bg-white/20 md:w-10"></span>
            @endif
        </li>
    @endforeach
</ol>
