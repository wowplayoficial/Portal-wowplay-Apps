@extends('layouts.app')

@section('titulo', 'Enviar problema')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('catalogo.detalhe', $aplicativo) }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Enviar problema</h1>
        </div>

        <div class="mt-8 max-w-2xl">
            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 flex-none items-center justify-center rounded-lg border border-white/10 bg-surface-high font-display text-base font-bold text-primary-soft">
                        {{ mb_strtoupper(mb_substr($aplicativo->nome, 0, 1)) }}
                    </span>
                    <div>
                        <p class="font-semibold text-on-surface">{{ $aplicativo->nome }}</p>
                        <p class="text-xs text-on-surface-muted">Versão {{ $aplicativo->versao }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('relatos.enviar', $aplicativo) }}" class="mt-6 space-y-5">
                    @csrf

                    <div class="space-y-2">
                        <label for="descricao" class="block text-sm font-semibold text-on-surface">Descrição do problema</label>
                        <textarea id="descricao" name="descricao" rows="6" required placeholder="Descreva o problema encontrado no aplicativo..."
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('descricao') ? 'border-error/70' : 'border-outline/50' }}">{{ old('descricao') }}</textarea>
                        @error('descricao')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit"
                            class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                            Enviar problema
                        </button>
                        <a href="{{ route('catalogo.detalhe', $aplicativo) }}" class="rounded-md border border-white/20 px-6 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
