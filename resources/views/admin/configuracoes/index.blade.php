@extends('layouts.app')

@section('titulo', 'Configurações')

@section('content')
    @inject('configuracoes', 'App\Services\ConfiguracoesService')

    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Configurações</h1>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <form method="POST" action="{{ route('admin.configuracoes.salvar') }}" class="rounded-lg border border-white/10 bg-surface p-6">
                @csrf
                @method('PUT')

                <h2 class="font-display text-lg font-semibold text-white">Informações gerais</h2>
                <p class="mt-1 text-sm text-on-surface-muted">Valores refletem no sistema imediatamente após salvar.</p>

                <div class="mt-6 space-y-5">
                    <x-ui.input
                        name="nome_sistema"
                        label="Nome do sistema"
                        :value="$valores['nome_sistema'] ?? ''"
                        placeholder="HUB de Aplicativos"
                        required
                    />

                    <x-ui.input
                        name="email_contato"
                        type="email"
                        label="E-mail de contato"
                        :value="$valores['email_contato'] ?? ''"
                        placeholder="contato@organizacao.com"
                    />

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input
                            name="tempo_sessao"
                            type="number"
                            label="Tempo de sessão (minutos)"
                            :value="$valores['tempo_sessao'] ?? ''"
                            min="1"
                            max="1440"
                            required
                        />

                        <x-ui.input
                            name="limite_tentativas_login"
                            type="number"
                            label="Limite de tentativas de login"
                            :value="$valores['limite_tentativas_login'] ?? ''"
                            min="1"
                            max="100"
                            required
                        />
                    </div>

                    <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Salvar configurações
                    </button>
                </div>
            </form>

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Logo do sistema</h2>
                <p class="mt-1 text-sm text-on-surface-muted">JPG, PNG ou WebP, até 5 MB. O arquivo fica em armazenamento protegido.</p>

                <div class="mt-6 flex items-center gap-4">
                    <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-md border border-white/10 bg-surface-high p-2">
                        <img src="{{ $configuracoes->urlLogo() }}" alt="Logo atual" class="max-h-full w-auto max-w-full object-contain">
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-on-surface">Logo atual</p>
                        <p class="mt-0.5 text-xs text-on-surface-muted">
                            @if ($temLogoPersonalizada)
                                Personalizada (enviada pelo administrador)
                            @else
                                Padrão da instalação
                            @endif
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.configuracoes.logo.enviar') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                    @csrf

                    <div class="space-y-2">
                        <label for="logo" class="block text-sm font-semibold text-on-surface">Nova logo</label>
                        <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition file:mr-3 file:rounded-md file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50">
                        @error('logo')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                            Enviar logo
                        </button>

                        @if ($temLogoPersonalizada)
                            <form method="POST" action="{{ route('admin.configuracoes.logo.remover') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md border border-white/20 px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:border-error hover:text-error focus:outline-none focus:ring-2 focus:ring-error/40">
                                    Restaurar logo padrão
                                </button>
                            </form>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
