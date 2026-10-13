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

        {{-- Seção de Backup Completo do Sistema --}}
        <div id="backup" class="mt-10 rounded-xl border border-white/10 bg-surface p-6 md:p-8 shadow-xl">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-white/10 pb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/20 text-primary border border-primary/30">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                                <path fill-rule="evenodd" d="M10 1c-1.828 0-3.623.149-5.371.435a.75.75 0 0 0-.629.74v10.323c0 .385.29.704.673.744a42.92 42.92 0 0 0 5.327.435c1.828 0 3.623-.149 5.371-.435a.75.75 0 0 0 .629-.74V2.175a.75.75 0 0 0-.673-.744A42.92 42.92 0 0 0 10 1ZM3.75 15.5a.75.75 0 0 1 .75-.75h11a.75.75 0 0 1 0 1.5h-11a.75.75 0 0 1-.75-.75Zm0 3a.75.75 0 0 1 .75-.75h11a.75.75 0 0 1 0 1.5h-11a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <h2 class="font-display text-2xl font-bold tracking-tight text-white">Backup Completo do Sistema</h2>
                    </div>
                    <p class="mt-1 text-sm text-on-surface-muted">
                        Exportação e restauração integral contendo configurações, banco de dados e todos os arquivos de imagem, ícones e logos.
                    </p>
                </div>

                {{-- Indicadores Rápidos --}}
                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="rounded-lg border border-white/10 bg-surface-high px-3 py-2 text-center">
                        <span class="block font-bold text-white text-base">{{ $estatisticasBackup['total_aplicativos'] ?? 0 }}</span>
                        <span class="text-on-surface-muted">Aplicativos</span>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-surface-high px-3 py-2 text-center">
                        <span class="block font-bold text-white text-base">{{ $estatisticasBackup['total_utilidades'] ?? 0 }}</span>
                        <span class="text-on-surface-muted">Utilidades</span>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-surface-high px-3 py-2 text-center">
                        <span class="block font-bold text-white text-base">{{ $estatisticasBackup['total_tutoriais'] ?? 0 }}</span>
                        <span class="text-on-surface-muted">Tutoriais</span>
                    </div>
                    <div class="rounded-lg border border-primary/30 bg-primary/10 px-3 py-2 text-center">
                        <span class="block font-bold text-primary text-base">{{ $estatisticasBackup['total_arquivos'] ?? 0 }}</span>
                        <span class="text-primary-soft">Mídias ({{ $estatisticasBackup['tamanho_total_formatado'] ?? '0 B' }})</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-8 lg:grid-cols-2">
                {{-- Painel de Exportação / Download --}}
                <div class="flex flex-col justify-between rounded-xl border border-white/10 bg-surface-high/60 p-6">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-display text-lg font-bold text-white flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-primary">
                                    <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v10.638l3.96-4.158a.75.75 0 1 1 1.08 1.04l-5.25 5.5a.75.75 0 0 1-1.08 0l-5.25-5.5a.75.75 0 1 1 1.08-1.04l3.96 4.158V3.75A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                                </svg>
                                Exportar Backup Completo
                            </h3>
                            <span class="rounded bg-primary/20 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-primary border border-primary/30">
                                Recomendado
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-on-surface-muted">
                            Gera um arquivo <strong class="text-white">.ZIP</strong> seguro com o banco de dados integral e todas as imagens (ícones dos apps, logos de utilidades e logo do sistema).
                        </p>

                        <div class="mt-4 space-y-2 rounded-lg bg-surface-container/60 p-3 text-xs text-on-surface-muted border border-white/5">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-primary flex-none">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                </svg>
                                <span>Configurações globais, nome do sistema, tempo de sessão e logos</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-primary flex-none">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                </svg>
                                <span>Aplicativos, links de download, plataformas e categorias</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-primary flex-none">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                </svg>
                                <span>Utilidades, painéis, vídeos tutoriais e histórico de downloads</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-primary flex-none">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                </svg>
                                <span>Todas as {{ $estatisticasBackup['total_arquivos'] ?? 0 }} imagens físicas armazenadas em storage protegido</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/10 space-y-3">
                        <a href="{{ route('admin.configuracoes.backup.download') }}"
                            class="app-btn app-btn-primario app-btn-shine w-full py-3 px-4 text-sm font-bold rounded-lg flex items-center justify-center gap-2 shadow-lg shadow-primary/20">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 flex-none">
                                <path fill-rule="evenodd" d="M10 2.5a.75.75 0 0 1 .75.75v7.69l2.72-2.72a.75.75 0 1 1 1.06 1.06l-4 4a.75.75 0 0 1-1.06 0l-4-4a.75.75 0 1 1 1.06-1.06l2.72 2.72V3.25A.75.75 0 0 1 10 2.5ZM3.5 14.25a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 0 1.5H4.25a.75.75 0 0 1-.75-.75Zm0 2.5a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 0 1.5H4.25a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                            </svg>
                            Baixar Backup Completo (.zip)
                        </a>

                        <div class="text-center">
                            <a href="{{ route('admin.configuracoes.backup.download-json') }}"
                                class="inline-flex items-center gap-1.5 text-xs text-on-surface-muted hover:text-white transition">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5 text-white/50">
                                    <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 0 0 3 3.5v13A1.5 1.5 0 0 0 4.5 18h11a1.5 1.5 0 0 0 1.5-1.5V7.621a1.5 1.5 0 0 0-.44-1.06l-4.12-4.122A1.5 1.5 0 0 0 11.378 2H4.5Zm2.25 8.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Zm0 3a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Z" clip-rule="evenodd" />
                                </svg>
                                Baixar apenas dados relacionais (.json)
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Painel de Restauração --}}
                <div class="flex flex-col justify-between rounded-xl border border-white/10 bg-surface-high/60 p-6">
                    <form method="POST" action="{{ route('admin.configuracoes.backup.restaurar') }}" enctype="multipart/form-data" class="flex flex-col h-full justify-between"
                        onsubmit="return confirm('ATENÇÃO: A restauração substituirá os dados e mídias atuais pelo conteúdo deste arquivo de backup.\n\nDeseja realmente continuar?');">
                        @csrf

                        <div>
                            <h3 class="font-display text-lg font-bold text-white flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-secondary">
                                    <path fill-rule="evenodd" d="M10 17a.75.75 0 0 1-.75-.75V5.612L5.29 9.77a.75.75 0 0 1-1.08-1.04l5.25-5.5a.75.75 0 0 1 1.08 0l5.25 5.5a.75.75 0 1 1-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0 1 10 17Z" clip-rule="evenodd" />
                                </svg>
                                Restaurar Backup do Sistema
                            </h3>
                            <p class="mt-2 text-sm text-on-surface-muted">
                                Envie um pacote completo <strong class="text-white">.ZIP</strong> (com banco e mídias) ou um arquivo <strong class="text-white">.JSON</strong> de dados previamente exportado.
                            </p>

                            {{-- Aviso de Segurança --}}
                            <div class="mt-4 rounded-lg border border-secondary/30 bg-secondary-container/20 p-3.5 text-xs text-on-secondary-container">
                                <div class="flex items-start gap-2.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-secondary flex-none mt-0.5">
                                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                                    </svg>
                                    <p>
                                        A restauração substituirá integralmente os dados do banco e os arquivos de mídia pelo conteúdo do backup. Recomendamos baixar um backup prévio antes.
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 space-y-4">
                                <div class="space-y-1.5">
                                    <label for="arquivo_backup" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                                        Arquivo de Backup (.zip ou .json)
                                    </label>
                                    <input id="arquivo_backup" type="file" name="arquivo" accept=".zip,.json,application/zip,application/json" required
                                        class="w-full rounded-md border bg-surface px-3 py-2 text-xs text-on-surface outline-none transition file:mr-3 file:rounded-md file:border-0 file:bg-white/10 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-on-surface focus:border-primary border-outline/50">
                                    @error('arquivo')
                                        <p class="text-xs text-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-start gap-2.5 pt-1">
                                    <input type="checkbox" id="confirmacao" name="confirmacao" value="1" required
                                        class="mt-1 h-4 w-4 rounded border-white/20 bg-surface-highest text-primary focus:ring-primary/40 focus:ring-offset-0">
                                    <label for="confirmacao" class="text-xs text-on-surface-muted select-none cursor-pointer">
                                        Estou ciente e autorizo a restauração dos dados e imagens a partir deste backup.
                                    </label>
                                </div>
                                @error('confirmacao')
                                    <p class="text-xs text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-white/10">
                            <button type="submit"
                                class="app-btn app-btn-secundario app-btn-shine w-full py-3 px-4 text-sm font-bold rounded-lg flex items-center justify-center gap-2 border border-secondary/40 text-secondary hover:bg-secondary/10 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 flex-none">
                                    <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.451a.75.75 0 0 0 0-1.5H4.5a.75.75 0 0 0-.75.75v3.75a.75.75 0 0 0 1.5 0v-2.197l.551.55a7 7 0 1 0 1.637-8.083.75.75 0 0 0-1.127.99 5.5 5.5 0 0 1 8.001 3.585Z" clip-rule="evenodd" />
                                </svg>
                                Restaurar Backup
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
