@extends('layouts.app')

@section('titulo', 'Imagens do aplicativo')

@php
    $tipos = [
        \App\Models\ImagemAplicativo::TIPO_ICONE => 'Ícone',
        \App\Models\ImagemAplicativo::TIPO_CAPA => 'Capa',
        \App\Models\ImagemAplicativo::TIPO_GALERIA => 'Galeria',
    ];
    $porTipo = $aplicativo->imagens->groupBy('tipo');
@endphp

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.aplicativos.edit', $aplicativo) }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar ao aplicativo</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Imagens — {{ $aplicativo->nome }}</h1>
        </div>
        <p class="mt-1 text-sm text-on-surface-muted">Envie o ícone, a capa e as imagens da galeria. Formatos JPG, PNG ou WebP, até 5 MB. Cada imagem é redimensionada automaticamente para o padrão do sistema.</p>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <h2 class="font-display text-lg font-semibold text-white">Enviar imagem</h2>
            <form method="POST" action="{{ route('admin.aplicativos.imagens.store', $aplicativo) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-3">
                @csrf

                <div class="space-y-2">
                    <label for="tipo" class="block text-sm font-semibold text-on-surface">Tipo da imagem</label>
                    <select id="tipo" name="tipo" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        @foreach ($tipos as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('tipo') === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>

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

                <div class="flex items-end md:col-span-3">
                    <button type="submit" class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Enviar imagem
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

        <div class="mt-8 space-y-10">
            @foreach ($tipos as $valor => $rotulo)
                @php
                    $imagens = $porTipo->get($valor, collect());
                @endphp

                <div>
                    <h2 class="font-display text-xl font-semibold text-white">{{ $rotulo }}</h2>

                    @if ($imagens->isEmpty())
                        <p class="mt-2 text-sm text-on-surface-muted">Nenhuma imagem do tipo {{ strtolower($rotulo) }} enviada.</p>
                    @else
                        <div class="app-hub-grid mt-4">
                            @foreach ($imagens->sortBy('ordem') as $imagem)
                                <div>
                                    @php
                                        $proporcao = app(\App\Services\ImagemService::class)->proporcao($imagem);
                                    @endphp
                                    <div style="aspect-ratio: {{ $proporcao ?? '1 / 1' }}"
                                        class="group relative block w-40 overflow-hidden rounded-lg border border-white/10 bg-surface-highest transition duration-300 hover:border-primary/50">
                                        <img src="{{ route('imagens.exibir', $imagem) }}" alt="{{ $aplicativo->nome }}" loading="lazy"
                                            class="absolute inset-0 h-full w-full object-cover object-center transition duration-300 group-hover:scale-105">
                                    </div>
                                    <div class="flex items-center justify-between gap-2 pt-3">
                                        <span class="text-xs text-on-surface-muted">Ordem {{ $imagem->ordem }}</span>
                                        <form method="POST" action="{{ route('admin.imagens.destroy', $imagem) }}" onsubmit="return confirm('Remover esta imagem?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex min-h-[44px] min-w-[44px] items-center justify-center text-xs font-semibold text-error transition hover:text-error/70">Remover</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endsection
