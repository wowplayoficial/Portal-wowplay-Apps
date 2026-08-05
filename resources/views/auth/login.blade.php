@extends('layouts.guest')

@section('titulo', 'Entrar')

@section('content')
    <h2 class="font-display text-xl font-semibold text-white">Entrar</h2>
    <p class="mt-1 text-sm text-on-surface-muted">Acesse com seu e-mail e senha.</p>

    <form method="POST" action="{{ route('login.entrar') }}" class="mt-6 space-y-5">
        @csrf

        <x-ui.input
            name="email"
            type="email"
            label="E-mail"
            placeholder="seu@email.com"
            autocomplete="email"
            :autofocus="true"
            required
        />

        <x-ui.input
            name="senha"
            type="password"
            label="Senha"
            placeholder="••••••••"
            autocomplete="current-password"
            required
        />

        <button type="submit" class="w-full rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
            Entrar
        </button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('senha.esqueci') }}" class="text-primary-soft transition hover:text-primary">Esqueci minha senha</a>
    </p>
@endsection
