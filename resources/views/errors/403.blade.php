@extends('layouts.guest')

@section('titulo', 'Acesso negado')

@section('content')
    <div class="text-center">
        <p class="font-display text-6xl font-bold text-primary">403</p>
        <h2 class="mt-4 font-display text-xl font-semibold text-white">Acesso negado</h2>
        <p class="mt-2 text-sm text-on-surface-muted">
            Você não tem permissão para acessar esta área.
        </p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
            Voltar para o início
        </a>
    </div>
@endsection
