@extends('layouts.guest')

@section('titulo', 'Redefinir senha')

@section('content')
    <h2 class="font-display text-xl font-semibold text-white">Redefinir senha</h2>
    <p class="mt-1 text-sm text-on-surface-muted">Defina uma nova senha para sua conta.</p>

    <form method="POST" action="{{ route('senha.redefinir.salvar') }}" class="mt-6 space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <x-ui.input
            name="email"
            type="email"
            label="E-mail"
            :value="$email ?? ''"
            placeholder="seu@email.com"
            autocomplete="email"
            :autofocus="true"
            required
        />

        <x-ui.input
            name="senha"
            type="password"
            label="Nova senha"
            placeholder="Mínimo 8 caracteres"
            autocomplete="new-password"
            minlength="8"
            required
        />

        <x-ui.input
            name="senha_confirmation"
            type="password"
            label="Confirmar nova senha"
            placeholder="Repita a nova senha"
            autocomplete="new-password"
            required
        />

        <button type="submit" class="w-full rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
            Salvar nova senha
        </button>
    </form>
@endsection
