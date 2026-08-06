@extends('layouts.app')

@section('titulo', 'Administração')

@section('content')
    <section class="py-10">
        <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Administração</h1>
        <p class="mt-2 max-w-2xl text-on-surface-muted">
            Painel administrativo do HUB. Gerencie o catálogo e os acessos do sistema.
        </p>

        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('admin.aplicativos.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Aplicativos</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Cadastro, edição, links de download e imagens do catálogo.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <a href="{{ route('admin.usuarios.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Usuários</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Criação, edição, ativação e redefinição de senha dos acessos.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <a href="{{ route('admin.relatos.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Relatos</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Acompanhe problemas reportados, responda e altere o status.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <div class="rounded-lg border border-white/10 bg-surface p-6 opacity-60">
                <h2 class="font-display text-lg font-semibold text-white">Relatórios</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Indicadores e relatório de downloads (próxima fase).</p>
            </div>
        </div>
    </section>
@endsection
