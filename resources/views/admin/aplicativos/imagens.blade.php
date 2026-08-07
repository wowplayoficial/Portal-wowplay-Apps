@extends('layouts.app')

@section('titulo', 'Ícone do aplicativo')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.aplicativos.edit', $aplicativo) }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar ao aplicativo</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Ícone — {{ $aplicativo->nome }}</h1>
        </div>
        <p class="mt-1 text-sm text-on-surface-muted">Envie o ícone do aplicativo. Formatos JPG, PNG ou WebP, até 5 MB. O ícone é redimensionado automaticamente para o padrão 320x320 do sistema.</p>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <h2 class="font-display text-lg font-semibold text-white">Enviar ícone</h2>
            <form method="POST" action="{{ route('admin.aplicativos.imagens.store', $aplicativo) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf

                <div class="space-y-2">
                    <label for="imagem" class="block text-sm font-semibold text-on-surface">Arquivo</label>
                    <input id="imagem" type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition file:mr-3 file:rounded file:border-0 file:bg-surface-highest file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="space-y-2">
                    <label for="ordem" class="block text-sm font-semibold text-on-surface">Ordem de exibição</label>
                    <input id="ordem" type="number" min="0" name="ordem" value="{{ old('ordem', 0) }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="flex items-end md:col-span-2">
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
            <h2 class="font-display text-xl font-semibold text-white">Ícones enviados</h2>

            @if ($aplicativo->imagens->isEmpty())
                <p class="mt-2 text-sm text-on-surface-muted">Nenhum ícone enviado.</p>
            @else
                <div class="app-hub-grid mt-4">
                    @foreach ($aplicativo->imagens->sortBy('ordem') as $imagem)
                        <div class="app-card">
                            <div class="app-card-icone">
                                <img src="{{ route('imagens.exibir', $imagem) }}" alt="{{ $aplicativo->nome }}" loading="lazy">
                            </div>
                            <p class="mt-2 text-xs font-semibold text-on-surface-muted">Ordem {{ $imagem->ordem }}</p>
                            <form method="POST" action="{{ route('admin.imagens.destroy', $imagem) }}" onsubmit="return confirm('Remover este ícone?');" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex min-h-[44px] w-full items-center justify-center text-xs font-semibold text-error transition hover:text-error/70">Remover</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
