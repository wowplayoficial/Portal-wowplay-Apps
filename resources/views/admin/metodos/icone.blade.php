@extends('layouts.app')

@section('titulo', 'Ícone do método de download')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.metodos.index') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar aos métodos</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Ícone — {{ $metodo->nome }}</h1>
        </div>
        <p class="mt-1 text-sm text-on-surface-muted">Envie o ícone do método de download. Formatos JPG, PNG ou WebP, até 5 MB. O ícone é redimensionado automaticamente para o padrão 320x320 do sistema.</p>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <h2 class="font-display text-lg font-semibold text-white">Enviar ícone</h2>
            <form method="POST" action="{{ route('admin.metodos.icone.enviar', $metodo) }}" enctype="multipart/form-data" class="mt-4 grid gap-4">
                @csrf

                <div class="space-y-2">
                    <label for="icone" class="block text-sm font-semibold text-on-surface">Arquivo</label>
                    <input id="icone" type="file" name="icone" accept=".jpg,.jpeg,.png,.webp" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition file:mr-3 file:rounded file:border-0 file:bg-surface-highest file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Enviar ícone
                    </button>
                </div>
            </form>
            @if ($errors->any())
                <div class="mt-4 space-y-1">
                    @foreach ($errors->all() as $erro)
                        <p class="text-xs text-error">{{ $erro }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8">
            <h2 class="font-display text-xl font-semibold text-white">Ícone atual</h2>

            @if ($metodo->temIcone())
                <div class="mt-4 flex flex-col items-center gap-1.5 sm:flex-row sm:gap-4">
                    <img src="{{ route('metodos.icone', $metodo) }}" alt="Ícone de {{ $metodo->nome }}" loading="lazy"
                        class="h-16 w-16 flex-none rounded-lg border border-white/10 object-cover object-center">
                    <form method="POST" action="{{ route('admin.metodos.icone.remover', $metodo) }}" onsubmit="return confirm('Remover este ícone?');" class="flex min-h-[44px] items-center">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-error transition hover:text-error/70">Remover</button>
                    </form>
                </div>
            @else
                <p class="mt-2 text-sm text-on-surface-muted">Nenhum ícone enviado. O método é exibido no catálogo com a inicial do nome.</p>
            @endif
        </div>
    </section>
@endsection
