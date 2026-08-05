@extends('layouts.app')

@section('titulo', 'Início')

@section('content')
    <section class="py-10">
        <h1 class="font-display text-3xl font-semibold tracking-tight text-white">
            Bem-vindo, {{ Auth::user()->nome }}!
        </h1>
        <p class="mt-2 max-w-2xl text-on-surface-muted">
            Este é o HUB de Aplicativos. O catálogo de aplicativos será disponibilizado nas próximas etapas do projeto.
        </p>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <h2 class="font-display text-lg font-semibold text-white">Estado do sistema</h2>
            <ul class="mt-4 space-y-2 text-sm text-on-surface-muted">
                <li>Perfil de acesso: <span class="text-on-surface">{{ Auth::user()->perfil === 'administrador' ? 'Administrador' : 'Usuário' }}</span></li>
                <li>Você está autenticado e sua sessão está ativa.</li>
            </ul>
        </div>
    </section>
@endsection
