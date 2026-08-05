@extends('layouts.guest')

@section('titulo', 'Recuperar senha')

@section('content')
    <h2 class="font-display text-xl font-semibold text-white">Recuperar senha</h2>
    <p class="mt-1 text-sm text-on-surface-muted">
        Informe o e-mail cadastrado e enviaremos um link para redefinir sua senha.
    </p>

    <form method="POST" action="{{ route('senha.esqueci.enviar') }}" class="mt-6 space-y-5">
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

        <button type="submit" class="w-full rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
            Enviar link de recuperação
        </button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="text-primary-soft transition hover:text-primary">Voltar para o login</a>
    </p>
@endsection
