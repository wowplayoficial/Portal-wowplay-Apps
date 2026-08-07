@extends('layouts.app')

@section('titulo', 'Usuários')

@section('content')
    <section class="py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Usuários</h1>
                <p class="mt-1 text-sm text-on-surface-muted">Gerencie os acessos da organização ao HUB.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.usuarios.exportar', $filtros) }}" class="inline-flex items-center justify-center rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Exportar CSV
                </a>
                <a href="{{ route('admin.usuarios.create') }}" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Novo usuário
                </a>
            </div>
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-5">
            <form method="GET" action="{{ route('admin.usuarios.index') }}" class="grid gap-4 md:grid-cols-4">
                <div class="space-y-2">
                    <label for="busca" class="block text-sm font-semibold text-on-surface">Buscar por nome ou e-mail</label>
                    <input id="busca" type="text" name="busca" value="{{ old('busca', $filtros['busca'] ?? '') }}" placeholder="Nome ou e-mail"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>
                <div class="space-y-2">
                    <label for="perfil" class="block text-sm font-semibold text-on-surface">Perfil</label>
                    <select id="perfil" name="perfil"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        <option value="usuario" @selected(($filtros['perfil'] ?? '') === 'usuario')>Usuário</option>
                        <option value="administrador" @selected(($filtros['perfil'] ?? '') === 'administrador')>Administrador</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="">Todos</option>
                        <option value="ativo" @selected(($filtros['status'] ?? '') === 'ativo')>Ativo</option>
                        <option value="inativo" @selected(($filtros['status'] ?? '') === 'inativo')>Inativo</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Filtrar
                    </button>
                    <a href="{{ route('admin.usuarios.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>

        @if ($usuarios->isEmpty())
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum usuário encontrado.</p>
            </div>
        @else
            <div class="mt-8 overflow-x-auto rounded-lg border border-white/10 bg-surface">
                <table class="min-w-full divide-y divide-white/10 text-sm">
                    <thead class="bg-surface-high">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-on-surface-muted">
                            <th class="px-4 py-3">Nome</th>
                            <th class="px-4 py-3">E-mail</th>
                            <th class="px-4 py-3">Perfil</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($usuarios as $usuario)
                            <tr class="transition hover:bg-surface-high/60">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-on-surface">{{ $usuario->nome }}</p>
                                    @if ($usuario->id === Auth::id())
                                        <p class="text-xs text-primary-soft">Você</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-on-surface-muted">{{ $usuario->email }}</td>
                                <td class="px-4 py-3">
                                    @if ($usuario->perfil === 'administrador')
                                        <span class="rounded bg-primary/15 px-2 py-0.5 text-xs font-semibold text-primary-soft">Administrador</span>
                                    @else
                                        <span class="rounded bg-white/10 px-2 py-0.5 text-xs font-semibold text-on-surface-muted">Usuário</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($usuario->status === 'ativo')
                                        <span class="rounded bg-green-500/15 px-2 py-0.5 text-xs font-semibold text-green-300">Ativo</span>
                                    @else
                                        <span class="rounded bg-white/10 px-2 py-0.5 text-xs font-semibold text-on-surface-muted">Inativo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2 text-xs font-semibold">
                                        <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="text-primary-soft transition hover:text-primary">Editar</a>
                                        <a href="{{ route('admin.usuarios.redefinir-senha', $usuario) }}" class="text-on-surface-muted transition hover:text-white">Redefinir senha</a>

                                        @if ($usuario->id !== Auth::id())
                                            @if ($usuario->status === 'ativo')
                                                <form method="POST" action="{{ route('admin.usuarios.status', $usuario) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="inativo">
                                                    <button type="submit" class="text-amber-300 transition hover:text-amber-200">Desativar</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.usuarios.status', $usuario) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="ativo">
                                                    <button type="submit" class="text-green-300 transition hover:text-green-200">Ativar</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}" onsubmit="return confirm('Excluir este usuário? O registro será preservado no histórico.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-error transition hover:text-error/70">Excluir</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $usuarios->links() }}
            </div>
        @endif
    </section>
@endsection
