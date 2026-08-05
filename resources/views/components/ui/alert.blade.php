@props(['tipo' => 'erro', 'mensagem' => null])

@php
    $estilos = [
        'erro' => 'border-error/50 bg-error/10 text-error',
        'sucesso' => 'border-green-500/50 bg-green-500/10 text-green-300',
        'aviso' => 'border-amber-500/50 bg-amber-500/10 text-amber-300',
    ];
@endphp

@if ($mensagem)
    <div class="mb-5">
        <div role="alert" class="{{ $estilos[$tipo] ?? $estilos['erro'] }} rounded-md border px-4 py-3 text-sm font-medium">
            {{ $mensagem }}
        </div>
    </div>
@endif
