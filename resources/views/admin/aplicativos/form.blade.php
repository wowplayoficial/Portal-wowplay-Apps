@extends('layouts.app')

@section('titulo', $aplicativo->exists ? 'Editar aplicativo' : 'Novo aplicativo')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.aplicativos.index') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">
                {{ $aplicativo->exists ? 'Editar aplicativo' : 'Novo aplicativo' }}
            </h1>
        </div>

        <form
            method="POST"
            action="{{ $aplicativo->exists ? route('admin.aplicativos.update', $aplicativo) : route('admin.aplicativos.store') }}"
            class="mt-8 space-y-6"
        >
            @csrf
            @if ($aplicativo->exists)
                @method('PUT')
            @endif

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Informações básicas</h2>
                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div class="space-y-2 md:col-span-2">
                        <label for="nome" class="block text-sm font-semibold text-on-surface">Nome</label>
                        <input id="nome" type="text" name="nome" value="{{ old('nome', $aplicativo->nome) }}" placeholder="Nome do aplicativo" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('nome') ? 'border-error/70' : '' }}">
                        @error('nome')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="versao" class="block text-sm font-semibold text-on-surface">Versão disponível</label>
                        <input id="versao" type="text" name="versao" value="{{ old('versao', $aplicativo->versao) }}" placeholder="Ex.: 1.0.0" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('versao') ? 'border-error/70' : '' }}">
                        @error('versao')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="desenvolvedor" class="block text-sm font-semibold text-on-surface">Desenvolvedor</label>
                        <input id="desenvolvedor" type="text" name="desenvolvedor" value="{{ old('desenvolvedor', $aplicativo->desenvolvedor) }}" placeholder="Nome do desenvolvedor" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('desenvolvedor') ? 'border-error/70' : '' }}">
                        @error('desenvolvedor')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="data_atualizacao" class="block text-sm font-semibold text-on-surface">Data de atualização</label>
                        <input id="data_atualizacao" type="date" name="data_atualizacao" value="{{ old('data_atualizacao', $aplicativo->data_atualizacao?->toDateString()) }}" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('data_atualizacao') ? 'border-error/70' : '' }}">
                        @error('data_atualizacao')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="tamanho_arquivo" class="block text-sm font-semibold text-on-surface">Tamanho do arquivo</label>
                        <input id="tamanho_arquivo" type="text" name="tamanho_arquivo" value="{{ old('tamanho_arquivo', $aplicativo->tamanho_arquivo) }}" placeholder="Ex.: 120 MB"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                        <select id="status" name="status"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                            <option value="ativo" @selected(old('status', $aplicativo->status) === 'ativo')>Ativo</option>
                            <option value="inativo" @selected(old('status', $aplicativo->status) === 'inativo')>Inativo</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="link_youtube" class="block text-sm font-semibold text-on-surface">Link de demonstração (YouTube)</label>
                        <input id="link_youtube" type="url" name="link_youtube" value="{{ old('link_youtube', $aplicativo->link_youtube) }}" placeholder="https://..."
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('link_youtube') ? 'border-error/70' : '' }}">
                        @error('link_youtube')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="link_google_drive" class="block text-sm font-semibold text-on-surface">Link de demonstração (Google Drive)</label>
                        <input id="link_google_drive" type="url" name="link_google_drive" value="{{ old('link_google_drive', $aplicativo->link_google_drive) }}" placeholder="https://..."
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('link_google_drive') ? 'border-error/70' : '' }}">
                        @error('link_google_drive')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label for="descricao" class="block text-sm font-semibold text-on-surface">Descrição</label>
                        <textarea id="descricao" name="descricao" rows="6" placeholder="Descrição do aplicativo (aceita formatação Markdown leve)" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50 {{ $errors->has('descricao') ? 'border-error/70' : '' }}">{{ old('descricao', $aplicativo->descricao) }}</textarea>
                        @error('descricao')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label for="observacoes" class="block text-sm font-semibold text-on-surface">Observações</label>
                        <textarea id="observacoes" name="observacoes" rows="3" placeholder="Informações adicionais (opcional)"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">{{ old('observacoes', $aplicativo->observacoes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Categorias</h2>
                <p class="mt-1 text-xs text-on-surface-muted">Selecione uma ou mais categorias.</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($categorias as $categoria)
                        <label class="flex items-center gap-3 rounded-md border border-white/10 bg-surface-high px-4 py-3 transition hover:border-primary/50">
                            <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                @checked(in_array($categoria->id, old('categorias', $aplicativo->categorias->pluck('id')->all()), true))
                                class="h-4 w-4 rounded accent-primary">
                            <span class="text-sm text-on-surface">{{ $categoria->nome }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categorias')
                    <p class="mt-2 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Plataformas compatíveis</h2>
                <p class="mt-1 text-xs text-on-surface-muted">Selecione uma ou mais plataformas compatíveis.</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($plataformas as $plataforma)
                        <label class="flex items-center gap-3 rounded-md border border-white/10 bg-surface-high px-4 py-3 transition hover:border-primary/50">
                            <input type="checkbox" name="plataformas[]" value="{{ $plataforma->id }}"
                                @checked(in_array($plataforma->id, old('plataformas', $aplicativo->plataformas->pluck('id')->all()), true))
                                class="h-4 w-4 rounded accent-primary">
                            <span class="text-sm text-on-surface">{{ $plataforma->nome }}</span>
                        </label>
                    @endforeach
                </div>
                @error('plataformas')
                    <p class="mt-2 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="acao" value="salvar"
                    class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Salvar
                </button>
                <button type="submit" name="acao" value="imagens"
                    class="rounded-md border border-white/20 px-6 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                    Salvar e gerenciar imagens
                </button>
                <button type="submit" name="acao" value="links"
                    class="rounded-md border border-white/20 px-6 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                    Salvar e gerenciar links
                </button>
            </div>
        </form>
    </section>
@endsection
