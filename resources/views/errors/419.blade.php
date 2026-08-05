@extends('layouts.guest')

@section('titulo', 'Sessão expirada')

@section('content')
    <div class="text-center">
        <p class="font-display text-6xl font-bold text-primary">419</p>
        <h2 class="mt-4 font-display text-xl font-semibold text-white">Sessão expirada</h2>
        <p class="mt-2 text-sm text-on-surface-muted">
            Sua sessão expirou por inatividade. Entre novamente para continuar.
        </p>
        <a href="{{ route('login') }}" class="mt-6 inline-block rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
            Fazer login novamente
        </a>
    </div>
@endsection
