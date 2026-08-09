@extends('layouts.app')

@section('titulo', 'Métodos de download')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Métodos de download</h1>
        </div>
        <p class="mt-2 max-w-2xl text-sm text-on-surface-muted">
            Cadastre os métodos de download exibidos na escolha de método do catálogo. O valor (chave) é o código armazenado no banco e não deve ser alterado após o cadastro se o método já estiver em uso.
        </p>

        @if ($metodoParaEditar)
            <div class="mt-8 rounded-lg border border-primary/40 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Editar método</h2>
                <form method="POST" action="{{ route('admin.metodos.update', $metodoParaEditar) }}" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="editar-nome" class="block text-sm font-semibold text-on-surface">Nome</label>
                        <input id="editar-nome" type="text" name="nome" value="{{ old('nome', $metodoParaEditar->nome) }}" placeholder="Ex.: Download por MediaFire" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>

                    <div class="space-y-2">
                        <label for="editar-valor" class="block text-sm font-semibold text-on-surface">Valor (chave)</label>
                        <input id="editar-valor" type="text" name="valor" value="{{ old('valor', $metodoParaEditar->valor) }}" placeholder="Ex.: mediafire" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>

                    <div class="space-y-2">
                        <label for="editar-status" class="block text-sm font-semibold text-on-surface">Status</label>
                        <select id="editar-status" name="status"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                            <option value="ativo" @selected(old('status', $metodoParaEditar->status) === 'ativo')>Ativo</option>
                            <option value="inativo" @selected(old('status', $metodoParaEditar->status) === 'inativo')>Inativo</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="editar-ordem" class="block text-sm font-semibold text-on-surface">Ordem</label>
                        <input id="editar-ordem" type="number" min="0" name="ordem" value="{{ old('ordem', $metodoParaEditar->ordem) }}"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>

                    <div class="flex items-end gap-2 md:col-span-2">
                        <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
                            Salvar alterações
                        </button>
                        <a href="{{ route('admin.metodos.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                            Cancelar
                        </a>
                    </div>
                </form>
                @if ($errors->any())
                    <div class="mt-4 space-y-1">
                        @foreach ($errors->all() as $erro)
                            <p class="text-xs text-error">{{ $erro }}</p>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <h2 class="font-display text-lg font-semibold text-white">Novo método</h2>
            <form method="POST" action="{{ route('admin.metodos.store') }}" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                @csrf

                <div class="space-y-2">
                    <label for="nome" class="block text-sm font-semibold text-on-surface">Nome</label>
                    <input id="nome" type="text" name="nome" value="{{ old('nome') }}" placeholder="Ex.: Download por MediaFire" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="space-y-2">
                    <label for="valor" class="block text-sm font-semibold text-on-surface">Valor (chave)</label>
                    <input id="valor" type="text" name="valor" value="{{ old('valor') }}" placeholder="Ex.: mediafire" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="ativo" @selected(old('status', 'ativo') === 'ativo')>Ativo</option>
                        <option value="inativo" @selected(old('status', 'ativo') === 'inativo')>Inativo</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="ordem" class="block text-sm font-semibold text-on-surface">Ordem</label>
                    <input id="ordem" type="number" min="0" name="ordem" value="{{ old('ordem', 0) }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Cadastrar método
                    </button>
                </div>
            </form>
            @if ($errors->any())
                <div class="mt-4 space-y-1">
                    @foreach ($errors->all() as $erro)
                        <p class="text-xs text-error">{{ $erro }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8 rounded-lg border border-white/10 bg-surface">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10 text-sm">
                    <thead class="bg-surface-high">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-on-surface-muted">
                            <th class="px-4 py-3">Ícone</th>
                            <th class="px-4 py-3">Nome</th>
                            <th class="px-4 py-3">Valor</th>
                            <th class="px-4 py-3">Ordem</th>
                            <th class="px-4 py-3">Uso</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($metodos as $metodo)
                            <tr class="transition hover:bg-surface-high/60">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if ($metodo->temIcone())
                                            <img src="{{ route('metodos.icone', $metodo) }}" alt="Ícone de {{ $metodo->nome }}"
                                                class="h-12 w-12 flex-none rounded-md border border-white/10 bg-surface-high object-cover object-center">
                                        @else
                                            <span class="flex h-12 w-12 flex-none items-center justify-center rounded-md bg-surface-high font-display text-lg font-semibold text-on-surface-muted">
                                                {{ strtoupper(mb_substr($metodo->nome, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-on-surface">{{ $metodo->nome }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-on-surface-muted">{{ $metodo->valor }}</td>
                                <td class="px-4 py-3 text-on-surface-muted">{{ $metodo->ordem }}</td>
                                <td class="px-4 py-3 text-on-surface-muted">{{ $metodo->links_download_count }} link{{ $metodo->links_download_count === 1 ? '' : 's' }}</td>
                                <td class="px-4 py-3">
                                    @if ($metodo->status === 'ativo')
                                        <span class="rounded bg-green-500/15 px-2 py-0.5 text-xs font-semibold text-green-300">Ativo</span>
                                    @else
                                        <span class="rounded bg-white/10 px-2 py-0.5 text-xs font-semibold text-on-surface-muted">Inativo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2 text-xs font-semibold">
                                        <a href="{{ route('admin.metodos.index', ['editar' => $metodo->id]) }}" class="text-primary-soft transition hover:text-primary">Editar</a>
                                        <a href="{{ route('admin.metodos.icone', $metodo) }}" class="text-on-surface-muted transition hover:text-white">Ícone</a>

                                        @if ($metodo->status === 'ativo')
                                            <form method="POST" action="{{ route('admin.metodos.status', $metodo) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="inativo">
                                                <button type="submit" class="text-amber-300 transition hover:text-amber-200">Desativar</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.metodos.status', $metodo) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="ativo">
                                                <button type="submit" class="text-green-300 transition hover:text-green-200">Ativar</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.metodos.destroy', $metodo) }}" onsubmit="return confirm('Excluir este método de download?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-error transition hover:text-error/70">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-sm text-on-surface-muted">Nenhum método de download cadastrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
