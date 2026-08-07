@extends('layouts.app')

@section('titulo', 'Links de download')

@section('content')
    <section class="py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <a href="{{ route('admin.aplicativos.edit', $aplicativo) }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar ao aplicativo</a>
                <h1 class="mt-1 font-display text-3xl font-semibold tracking-tight text-white">Links de download — {{ $aplicativo->nome }}</h1>
            </div>
        </div>

        @if ($linkParaEditar)
            <div class="mt-8 rounded-lg border border-primary/40 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Editar link</h2>
                <form method="POST" action="{{ route('admin.links.update', $linkParaEditar) }}" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="editar-plataforma" class="block text-sm font-semibold text-on-surface">Plataforma</label>
                        <select id="editar-plataforma" name="plataforma_id" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                            @foreach ($plataformas as $plataforma)
                                <option value="{{ $plataforma->id }}" @selected(old('plataforma_id', $linkParaEditar->plataforma_id) == $plataforma->id)>{{ $plataforma->nome }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="editar-metodo" class="block text-sm font-semibold text-on-surface">Método</label>
                        <select id="editar-metodo" name="metodo" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                            @foreach (\App\Models\LinkDownload::rotulosMetodos() as $valor => $rotulo)
                                <option value="{{ $valor }}" @selected(old('metodo', $linkParaEditar->metodo) === $valor)>{{ $rotulo }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label for="editar-url" class="block text-sm font-semibold text-on-surface">URL</label>
                        <input id="editar-url" type="url" name="url" value="{{ old('url', $linkParaEditar->url) }}" placeholder="https://..." required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>

                    <div class="space-y-2">
                        <label for="editar-status" class="block text-sm font-semibold text-on-surface">Status</label>
                        <select id="editar-status" name="status"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                            <option value="ativo" @selected(old('status', $linkParaEditar->status) === 'ativo')>Ativo</option>
                            <option value="inativo" @selected(old('status', $linkParaEditar->status) === 'inativo')>Inativo</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="editar-ordem" class="block text-sm font-semibold text-on-surface">Ordem</label>
                        <input id="editar-ordem" type="number" min="0" name="ordem" value="{{ old('ordem', $linkParaEditar->ordem) }}"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary">
                            Salvar alterações
                        </button>
                        <a href="{{ route('admin.aplicativos.links', $aplicativo) }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        @endif

        <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
            <h2 class="font-display text-lg font-semibold text-white">Novo link</h2>
            <form method="POST" action="{{ route('admin.aplicativos.links.store', $aplicativo) }}" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                @csrf

                <div class="space-y-2">
                    <label for="plataforma" class="block text-sm font-semibold text-on-surface">Plataforma</label>
                    <select id="plataforma" name="plataforma_id" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        @foreach ($plataformas as $plataforma)
                            <option value="{{ $plataforma->id }}" @selected(old('plataforma_id', $novoLink->plataforma_id) == $plataforma->id)>{{ $plataforma->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="metodo" class="block text-sm font-semibold text-on-surface">Método</label>
                    <select id="metodo" name="metodo" required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        @foreach (\App\Models\LinkDownload::rotulosMetodos() as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('metodo', $novoLink->metodo) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label for="url" class="block text-sm font-semibold text-on-surface">URL</label>
                    <input id="url" type="url" name="url" value="{{ old('url') }}" placeholder="https://..." required
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        <option value="ativo" @selected(old('status', $novoLink->status) === 'ativo')>Ativo</option>
                        <option value="inativo" @selected(old('status', $novoLink->status) === 'inativo')>Inativo</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="ordem" class="block text-sm font-semibold text-on-surface">Ordem</label>
                    <input id="ordem" type="number" min="0" name="ordem" value="{{ old('ordem', 0) }}"
                        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Adicionar link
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

        @if ($links->isEmpty())
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum link cadastrado para este aplicativo.</p>
            </div>
        @else
            <div class="mt-8 rounded-lg border border-white/10 bg-surface">
                <div class="border-b border-white/10 px-6 py-4">
                    <p class="text-sm text-on-surface-muted">
                        Arraste as linhas pelas alças <span class="text-on-surface">⠿</span> para reordenar os links. A ordem é salva automaticamente.
                    </p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10 text-sm">
                        <thead class="bg-surface-high">
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-on-surface-muted">
                                <th class="w-10 px-4 py-3"></th>
                                <th class="px-4 py-3">Plataforma</th>
                                <th class="px-4 py-3">Método</th>
                                <th class="px-4 py-3">URL</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="lista-links" class="divide-y divide-white/10" data-reordenar-url="{{ route('admin.aplicativos.links.reordenar', $aplicativo) }}">
                            @foreach ($links as $link)
                                <tr class="transition hover:bg-surface-high/60" data-link-id="{{ $link->id }}">
                                    <td class="cursor-grab px-4 py-3 text-on-surface-muted select-none active:cursor-grabbing" data-link-handle title="Arrastar para reordenar" aria-label="Arrastar para reordenar">
                                        <span class="pointer-events-none inline-block text-lg leading-none">⠿</span>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface">{{ $link->plataforma?->nome }}</td>
                                    <td class="px-4 py-3 text-on-surface-muted">{{ $link->rotuloMetodo() }}</td>
                                    <td class="max-w-[260px] truncate px-4 py-3 text-on-surface-muted">{{ $link->url }}</td>
                                    <td class="px-4 py-3">
                                        @if ($link->status === 'ativo')
                                            <span class="rounded bg-green-500/15 px-2 py-0.5 text-xs font-semibold text-green-300">Ativo</span>
                                        @else
                                            <span class="rounded bg-white/10 px-2 py-0.5 text-xs font-semibold text-on-surface-muted">Inativo</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap items-center justify-end gap-2 text-xs font-semibold">
                                            <a href="{{ route('admin.aplicativos.links', ['aplicativo' => $aplicativo, 'editar' => $link->id]) }}" class="text-primary-soft transition hover:text-primary">Editar</a>

                                            @if ($link->status === 'ativo')
                                                <form method="POST" action="{{ route('admin.links.status', $link) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="inativo">
                                                    <button type="submit" class="text-amber-300 transition hover:text-amber-200">Desativar</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.links.status', $link) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="ativo">
                                                    <button type="submit" class="text-green-300 transition hover:text-green-200">Ativar</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.links.destroy', $link) }}" onsubmit="return confirm('Excluir este link?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-error transition hover:text-error/70">Excluir</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
