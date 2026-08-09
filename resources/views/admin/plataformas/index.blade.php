@extends('layouts.app')

@section('titulo', 'Plataformas')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Plataformas</h1>
        </div>
        <p class="mt-2 max-w-2xl text-sm text-on-surface-muted">
            As plataformas são fixas e semeadas na instalação. Aqui você apenas gerencia o ícone exibido no passo de escolha da plataforma do catálogo.
        </p>

        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($plataformas as $plataforma)
                <div class="rounded-lg border border-white/10 bg-surface p-5">
                    <div class="flex items-center gap-4">
                        @if ($plataforma->temIcone())
                            <img src="{{ route('plataformas.icone', $plataforma) }}" alt="Ícone de {{ $plataforma->nome }}"
                                class="h-14 w-14 flex-none rounded-md border border-white/10 bg-surface-high object-cover object-center">
                        @else
                            <span class="flex h-14 w-14 flex-none items-center justify-center rounded-md bg-surface-high font-display text-2xl font-semibold text-on-surface-muted">
                                {{ strtoupper(substr($plataforma->nome, 0, 1)) }}
                            </span>
                        @endif

                        <div class="min-w-0">
                            <h2 class="truncate font-display text-lg font-semibold text-white">{{ $plataforma->nome }}</h2>
                            <p class="mt-0.5 text-xs text-on-surface-muted">{{ $plataforma->aplicativos_count }} aplicativo{{ $plataforma->aplicativos_count === 1 ? '' : 's' }} compatível(is)</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.plataformas.icone.enviar', $plataforma) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf

                        <div class="space-y-2">
                            <label for="icone-{{ $plataforma->id }}" class="block text-sm font-semibold text-on-surface">Ícone</label>
                            <input id="icone-{{ $plataforma->id }}" type="file" name="icone" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition file:mr-3 file:rounded-md file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                            @error('icone')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                                Enviar ícone
                            </button>

                            @if ($plataforma->temIcone())
                                <button type="submit" form="remover-icone-{{ $plataforma->id }}"
                                    class="rounded-md border border-white/20 px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:border-error hover:text-error focus:outline-none focus:ring-2 focus:ring-error/40">
                                    Remover
                                </button>
                            @endif
                        </div>
                    </form>

                    @if ($plataforma->temIcone())
                        <form id="remover-icone-{{ $plataforma->id }}" method="POST" action="{{ route('admin.plataformas.icone.remover', $plataforma) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-on-surface-muted md:col-span-2 xl:col-span-3">Nenhuma plataforma cadastrada.</p>
            @endforelse
        </div>
    </section>
@endsection
