@extends('layouts.app')

@section('titulo', $usuario->exists ? 'Editar usuário' : 'Novo usuário')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.usuarios.index') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">
                {{ $usuario->exists ? 'Editar usuário' : 'Novo usuário' }}
            </h1>
        </div>

        <form
            method="POST"
            action="{{ $usuario->exists ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}"
            class="mt-8 space-y-6 max-w-2xl"
        >
            @csrf
            @if ($usuario->exists)
                @method('PUT')
            @endif

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Dados do usuário</h2>
                <div class="mt-5 space-y-5">
                    <div class="space-y-2">
                        <label for="nome" class="block text-sm font-semibold text-on-surface">Nome</label>
                        <input id="nome" type="text" name="nome" value="{{ old('nome', $usuario->nome) }}" placeholder="Nome completo" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('nome') ? 'border-error/70' : 'border-outline/50' }}">
                        @error('nome')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-on-surface">E-mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $usuario->email) }}" placeholder="email@exemplo.com" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('email') ? 'border-error/70' : 'border-outline/50' }}">
                        @error('email')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="perfil" class="block text-sm font-semibold text-on-surface">Perfil</label>
                            <select id="perfil" name="perfil" required
                                class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('perfil') ? 'border-error/70' : 'border-outline/50' }}">
                                <option value="usuario" @selected(old('perfil', $usuario->perfil) === 'usuario')>Usuário</option>
                                <option value="administrador" @selected(old('perfil', $usuario->perfil) === 'administrador')>Administrador</option>
                            </select>
                            @error('perfil')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                            <select id="status" name="status" required
                                class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('status') ? 'border-error/70' : 'border-outline/50' }}">
                                <option value="ativo" @selected(old('status', $usuario->status) === 'ativo')>Ativo</option>
                                <option value="inativo" @selected(old('status', $usuario->status) === 'inativo')>Inativo</option>
                            </select>
                            @error('status')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if ($usuario->id === Auth::id() && $usuario->exists)
                        <p class="rounded-md border border-white/10 bg-surface-high px-4 py-3 text-xs text-on-surface-muted">
                            Você não pode alterar o próprio perfil de administrador nem desativar o próprio usuário.
                        </p>
                    @endif
                </div>
            </div>

            @if (! $usuario->exists)
                <div class="rounded-lg border border-white/10 bg-surface p-6">
                    <h2 class="font-display text-lg font-semibold text-white">Senha inicial</h2>
                    <p class="mt-1 text-xs text-on-surface-muted">A senha será definida pelo administrador e o usuário deverá trocá-la no primeiro acesso.</p>
                    <div class="mt-5 grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="senha" class="block text-sm font-semibold text-on-surface">Senha</label>
                            <input id="senha" type="password" name="senha" placeholder="Mínimo de 8 caracteres" required
                                class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('senha') ? 'border-error/70' : 'border-outline/50' }}">
                            @error('senha')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="senha_confirmation" class="block text-sm font-semibold text-on-surface">Confirmação da senha</label>
                            <input id="senha_confirmation" type="password" name="senha_confirmation" placeholder="Repita a senha" required
                                class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Salvar
                </button>
                <a href="{{ route('admin.usuarios.index') }}" class="rounded-md border border-white/20 px-6 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                    Cancelar
                </a>
            </div>
        </form>
    </section>
@endsection
