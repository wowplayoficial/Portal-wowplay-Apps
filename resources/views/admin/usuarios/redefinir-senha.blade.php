@extends('layouts.app')

@section('titulo', 'Redefinir senha')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.usuarios.index') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Redefinir senha</h1>
        </div>

        <p class="mt-3 max-w-2xl text-sm text-on-surface-muted">
            Defina uma nova senha para <span class="font-semibold text-on-surface">{{ $usuario->nome }}</span>
            ({{ $usuario->email }}). O usuário deverá trocá-la no próximo acesso.
        </p>

        <form method="POST" action="{{ route('admin.usuarios.redefinir-senha.salvar', $usuario) }}" class="mt-8 max-w-2xl space-y-6">
            @csrf
            @method('PATCH')

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="senha" class="block text-sm font-semibold text-on-surface">Nova senha</label>
                        <input id="senha" type="password" name="senha" placeholder="Mínimo de 8 caracteres" required autofocus
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('senha') ? 'border-error/70' : 'border-outline/50' }}">
                        @error('senha')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="senha_confirmation" class="block text-sm font-semibold text-on-surface">Confirmação da nova senha</label>
                        <input id="senha_confirmation" type="password" name="senha_confirmation" placeholder="Repita a senha" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Redefinir senha
                </button>
                <a href="{{ route('admin.usuarios.index') }}" class="rounded-md border border-white/20 px-6 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                    Cancelar
                </a>
            </div>
        </form>
    </section>
@endsection
