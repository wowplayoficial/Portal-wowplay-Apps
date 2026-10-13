@extends('layouts.app')

@section('titulo', 'Administração')

@section('content')
    <section class="py-10">
        <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Administração</h1>
        <p class="mt-2 max-w-2xl text-on-surface-muted">
            Painel administrativo do HUB. Acompanhe os indicadores e gerencie o catálogo e os acessos do sistema.
        </p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <p class="text-sm font-semibold uppercase tracking-wider text-on-surface-muted">Aplicativos</p>
                <p class="mt-2 font-display text-4xl font-semibold text-white">{{ $totalAplicativos }}</p>
                <p class="mt-1 text-xs text-on-surface-muted">cadastrados no catálogo</p>
            </div>

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <p class="text-sm font-semibold uppercase tracking-wider text-on-surface-muted">Usuários</p>
                <p class="mt-2 font-display text-4xl font-semibold text-white">{{ $totalUsuarios }}</p>
                <p class="mt-1 text-xs text-on-surface-muted">acessos da organização</p>
            </div>

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <p class="text-sm font-semibold uppercase tracking-wider text-on-surface-muted">Downloads</p>
                <p class="mt-2 font-display text-4xl font-semibold text-white">{{ $totalDownloads }}</p>
                <p class="mt-1 text-xs text-on-surface-muted">registrados no histórico</p>
            </div>
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-display text-lg font-semibold text-white">Aplicativos mais utilizados</h2>
                <a href="{{ route('admin.relatorios.index') }}" class="text-sm font-semibold text-primary-soft transition hover:text-primary">Ver relatório completo &rarr;</a>
            </div>

            @if ($maisUtilizados->isEmpty())
                <p class="mt-4 text-sm text-on-surface-muted">Nenhum download registrado até o momento.</p>
            @else
                <ol class="mt-4 divide-y divide-white/5">
                    @foreach ($maisUtilizados as $item)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10 font-display text-sm font-semibold text-white">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="text-sm font-semibold text-on-surface">{{ $item->nome }}</span>
                            </div>
                            <span class="text-sm text-on-surface-muted">{{ $item->total }} download{{ $item->total === 1 ? '' : 's' }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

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

            <a href="{{ route('admin.plataformas.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Plataformas</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Ícones exibidos no passo de escolha da plataforma do catálogo.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <a href="{{ route('admin.metodos.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Métodos de download</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Cadastro dos métodos de download exibidos no catálogo (AFTV News, NTDOWN, direto e personalizados).</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <a href="{{ route('admin.relatos.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Relatos</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Acompanhe problemas reportados, responda e altere o status.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <a href="{{ route('admin.relatorios.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Relatórios</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Indicadores, ranking de downloads e histórico completo com filtros.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Acessar &rarr;</span>
            </a>

            <a href="{{ route('admin.importacoes.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Importação</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Importação em massa de aplicativos via CSV, com validação linha a linha.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Acessar &rarr;</span>
            </a>

            <a href="{{ route('admin.configuracoes.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Configurações & Backup</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Nome do sistema, logo, tempo de sessão, tentativas de login e backup completo com imagens.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Gerenciar &rarr;</span>
            </a>

            <a href="{{ route('admin.logs.index') }}" class="group rounded-lg border border-white/10 bg-surface p-6 transition hover:border-primary/50 hover:bg-surface-high">
                <h2 class="font-display text-lg font-semibold text-white">Logs de erros</h2>
                <p class="mt-2 text-sm text-on-surface-muted">Consulta de falhas registradas para diagnóstico, com filtros por nível e período.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-primary-soft transition group-hover:text-primary">Consultar &rarr;</span>
            </a>
        </div>
    </section>
@endsection
