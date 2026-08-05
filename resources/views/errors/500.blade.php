@extends('layouts.guest')

@section('titulo', 'Erro inesperado')

@section('content')
    <div class="text-center">
        <p class="font-display text-6xl font-bold text-primary">500</p>
        <h2 class="mt-4 font-display text-xl font-semibold text-white">Ocorreu um erro inesperado</h2>
        <p class="mt-2 text-sm text-on-surface-muted">
            Não foi possível concluir a operação. Tente novamente em instantes.
        </p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
            Voltar para o início
        </a>
    </div>
@endsection
