@extends('layouts.guest')

@section('titulo', 'Trocar senha')

@section('content')
    <h2 class="font-display text-xl font-semibold text-white">Troca de senha obrigatória</h2>
    <p class="mt-1 text-sm text-on-surface-muted">
        Por segurança, você deve definir uma nova senha antes de continuar. A troca não pode ser pulada.
    </p>

    <form method="POST" action="{{ route('senha.trocar.salvar') }}" class="mt-6 space-y-5">
        @csrf

        <x-ui.input
            name="senha_atual"
            type="password"
            label="Senha atual"
            placeholder="Senha recebida na instalação"
            autocomplete="current-password"
            :autofocus="true"
            required
        />

        <x-ui.input
            name="nova_senha"
            type="password"
            label="Nova senha"
            placeholder="Mínimo 8 caracteres"
            autocomplete="new-password"
            minlength="8"
            required
        />

        <x-ui.input
            name="nova_senha_confirmation"
            type="password"
            label="Confirmar nova senha"
            placeholder="Repita a nova senha"
            autocomplete="new-password"
            required
        />

        <button type="submit" class="w-full rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
            Salvar e continuar
        </button>
    </form>
@endsection
