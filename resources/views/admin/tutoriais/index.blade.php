@extends('layouts.app')

@section('titulo', 'Vídeos Tutoriais')

@section('content')
    @php
        $ehAdmin = Auth::user()?->ehAdministrador() ?? false;
        $rotaBase = $ehAdmin ? 'admin.tutoriais.index' : 'tutoriais.index';
    @endphp

    <section class="mx-auto max-w-6xl py-6 space-y-8">
        {{-- Cabeçalho da Página --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-white/10 pb-5">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-white flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/20 text-primary border border-primary/30 shadow-[0_0_15px_rgba(229,9,20,0.3)]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6">
                            <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h8.25a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3H4.5ZM19.94 18.75l-2.69-2.69V7.94l2.69-2.69c.944-.945 2.56-.276 2.56 1.06v11.38c0 1.336-1.616 2.005-2.56 1.06Z" />
                        </svg>
                    </span>
                    Central de Vídeos Tutoriais
                </h1>
                <p class="mt-1 text-sm text-on-surface-muted">
                    {{ $ehAdmin ? 'Cadastre links de vídeo de várias plataformas (YouTube, Google Drive, Vimeo, Loom, Dailymotion, MP4) e assista no player central.' : 'Assista aos vídeos tutoriais e orientações passo a passo das plataformas suportadas.' }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="rounded-xl border border-white/10 bg-surface px-4 py-2 text-xs font-semibold text-white">
                    Total disponível: <strong class="text-primary">{{ $tutoriais->count() }}</strong>
                </span>
            </div>
        </div>

        {{-- Flash de Mensagens --}}
        @if (session('sucesso'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm font-medium text-emerald-300 flex items-center gap-3 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 flex-none text-emerald-400">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('sucesso') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm font-medium text-red-300 space-y-1">
                @foreach ($errors->all() as $erro)
                    <p>• {{ $erro }}</p>
                @endforeach
            </div>
        @endif

        {{-- ========================================================
             PLAYER CENTRAL DE VÍDEO TUTORIAL (REDUZIDO PELA METADE, CENTRALIZADO)
        ======================================================== --}}
        <div class="mx-auto w-full max-w-2xl relative overflow-hidden rounded-2xl border border-white/10 bg-[#0a0a0a] shadow-[0_20px_70px_rgba(0,0,0,0.9)]">
            @if ($tutorialSelecionado)
                @php
                    $tipoMidia = $tutorialSelecionado->tipoMidia();
                @endphp

                {{-- Barra Superior do Player --}}
                <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-white/10 bg-[#141414]/95 px-4 py-3 sm:px-5 sm:py-3.5 backdrop-blur-md">
                    <div class="flex items-center gap-3">
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-lg font-bold text-white">{{ $tutorialSelecionado->titulo }}</h2>
                                
                                {{-- Badge do Provedor de Vídeo --}}
                                <span class="rounded px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider 
                                    {{ $tipoMidia === 'youtube' ? 'bg-red-600/20 text-red-400 border border-red-500/30' : '' }}
                                    {{ $tipoMidia === 'drive' ? 'bg-blue-600/20 text-blue-400 border border-blue-500/30' : '' }}
                                    {{ $tipoMidia === 'vimeo' ? 'bg-sky-600/20 text-sky-400 border border-sky-500/30' : '' }}
                                    {{ $tipoMidia === 'loom' ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : '' }}
                                    {{ $tipoMidia === 'dailymotion' ? 'bg-amber-600/20 text-amber-400 border border-amber-500/30' : '' }}
                                    {{ $tipoMidia === 'video_html5' ? 'bg-emerald-600/20 text-emerald-400 border border-emerald-500/30' : '' }}
                                    {{ $tipoMidia === 'iframe' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : '' }}">
                                    ● {{ $tutorialSelecionado->nomePlataformaVideo() }}
                                </span>

                                @if ($tutorialSelecionado->plataforma_dispositivo)
                                    <span class="rounded bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        {{ $tutorialSelecionado->plataforma_dispositivo }}
                                    </span>
                                @endif

                                @if ($ehAdmin)
                                    <span class="rounded px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $tutorialSelecionado->status === 'ativo' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                        {{ $tutorialSelecionado->status }}
                                    </span>
                                @endif
                            </div>

                            @if ($tutorialSelecionado->descricao)
                                <p class="text-xs text-on-surface-muted mt-0.5">{{ $tutorialSelecionado->descricao }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ $tutorialSelecionado->url }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-white transition hover:border-primary hover:bg-primary/10">
                            <span>Abrir Link Original</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                                <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h4a.75.75 0 0 1 0 1.5h-4Z" clip-rule="evenodd" />
                                <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06 1.06L17 4.06v3.69a.75.75 0 0 0 1.5 0v-5.5a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0 0 1.5h3.69l-9.746 9.753Z" clip-rule="evenodd" />
                            </svg>
                        </a>

                        @if ($ehAdmin)
                            <a href="{{ route('admin.tutoriais.index', ['editar' => $tutorialSelecionado->id, 'tutorial_id' => $tutorialSelecionado->id]) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-surface px-3 py-1.5 text-xs font-semibold text-white hover:border-primary hover:text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                                    <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                </svg>
                                <span>Editar</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Player Central (16:9) --}}
                <div class="relative aspect-video w-full bg-black flex items-center justify-center">
                    @if ($tutorialSelecionado->isHtml5Video())
                        <video controls class="h-full w-full object-contain bg-black" src="{{ $tutorialSelecionado->embedUrl() }}">
                            Seu navegador não suporta reprodução direta deste formato de vídeo.
                        </video>
                    @elseif ($tutorialSelecionado->embedUrl())
                        <iframe id="player-central" src="{{ $tutorialSelecionado->embedUrl() }}" title="{{ $tutorialSelecionado->titulo }}"
                            class="h-full w-full border-0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    @else
                        <div class="flex flex-col items-center justify-center p-8 text-center max-w-md">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/5 border border-white/10 text-primary mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-8 w-8">
                                    <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15ZM10.5 8.75l5.25 3.25-5.25 3.25V8.75Z" />
                                </svg>
                            </div>
                            <h3 class="font-display text-lg font-bold text-white">{{ $tutorialSelecionado->titulo }}</h3>
                            <p class="mt-1 text-xs text-on-surface-muted mb-4">
                                Clique no botão abaixo para abrir o vídeo diretamente no provedor:
                            </p>
                            <a href="{{ $tutorialSelecionado->url }}" target="_blank" rel="noopener noreferrer"
                                class="app-btn app-btn-primario px-5 py-2 text-xs flex items-center gap-2">
                                <span>Acessar Vídeo Externo</span>
                            </a>
                        </div>
                    @endif
                </div>
            @else
                {{-- Estado Vazio Inicial --}}
                <div class="flex flex-col items-center justify-center p-16 text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white/5 border border-white/10 text-on-surface-muted/50 mb-4 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-10 w-10 text-primary/70">
                            <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15ZM10.5 8.75l5.25 3.25-5.25 3.25V8.75Z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white">Nenhum vídeo tutorial disponível</h3>
                    <p class="mt-2 text-sm text-on-surface-muted max-w-md">
                        {{ $ehAdmin ? 'Insira o link de qualquer vídeo tutorial no formulário abaixo para iniciar a reprodução no player central.' : 'Nenhum vídeo tutorial ativo cadastrado no momento.' }}
                    </p>
                </div>
            @endif
        </div>

        {{-- ========================================================
             FORMULÁRIO DE CADASTRO MANUAL (APENAS ADMINISTRADORES)
        ======================================================== --}}
        @if ($ehAdmin)
            <div class="rounded-2xl border border-white/10 bg-surface p-6 sm:p-8 shadow-xl">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-white/10 pb-4 mb-6 gap-3">
                    <div>
                        <h3 class="font-display text-xl font-bold text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 text-primary">
                                <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                            </svg>
                            {{ $tutorialParaEditar ? 'Editar Vídeo Tutorial' : 'Cadastrar Vídeo Tutorial' }}
                        </h3>
                        <p class="text-xs text-on-surface-muted mt-0.5">
                            Aceita links de vídeos do **YouTube**, **Google Drive**, **Vimeo**, **Loom**, **Dailymotion** ou links diretos **MP4/WebM**.
                        </p>
                    </div>

                    @if ($tutorialParaEditar)
                        <a href="{{ route('admin.tutoriais.index', ['tutorial_id' => $tutorialParaEditar->id]) }}"
                            class="text-xs font-semibold text-on-surface-muted hover:text-white flex items-center gap-1">
                            <span>&times; Cancelar Edição</span>
                        </a>
                    @endif
                </div>

                <form method="POST" action="{{ $tutorialParaEditar ? route('admin.tutoriais.update', $tutorialParaEditar) : route('admin.tutoriais.store') }}" class="space-y-5">
                    @csrf
                    @if ($tutorialParaEditar)
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        {{-- Título do Tutorial --}}
                        <div class="space-y-1.5 md:col-span-2">
                            <label for="titulo" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                                Título do Vídeo Tutorial <span class="text-primary">*</span>
                            </label>
                            <input id="titulo" type="text" name="titulo" value="{{ old('titulo', $tutorialParaEditar?->titulo) }}" required
                                placeholder="Ex.: Como Configurar DNS e Instalar no TV Box / Fire Stick"
                                class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white placeholder-on-surface-muted/50 outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        {{-- Plataforma de Dispositivo --}}
                        <div class="space-y-1.5">
                            <label for="plataforma_dispositivo" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                                Dispositivo / Plataforma
                            </label>
                            <select id="plataforma_dispositivo" name="plataforma_dispositivo"
                                class="w-full rounded-xl border border-white/10 bg-surface-high px-3.5 py-2.5 text-sm text-white outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                                @foreach ($plataformasDisponiveis as $plat)
                                    <option value="{{ $plat }}" @selected(old('plataforma_dispositivo', $tutorialParaEditar?->plataforma_dispositivo ?? 'Geral / Todas') === $plat)>
                                        {{ $plat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Link do Vídeo (Múltiplas Plataformas) --}}
                        <div class="space-y-1.5 md:col-span-2">
                            <label for="url" class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-primary">
                                <span class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                                        <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h8.25a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3H4.5ZM19.94 18.75l-2.69-2.69V7.94l2.69-2.69c.944-.945 2.56-.276 2.56 1.06v11.38c0 1.336-1.616 2.005-2.56 1.06Z" />
                                    </svg>
                                    Link do Vídeo (URL de Qualquer Plataforma) <span class="text-primary">*</span>
                                </span>
                                <span class="text-[11px] text-on-surface-muted lowercase font-normal">YouTube, Drive, Vimeo, Loom, MP4...</span>
                            </label>
                            <input id="url" type="url" name="url" value="{{ old('url', $tutorialParaEditar?->url) }}" required
                                placeholder="Cole aqui o link do YouTube, Google Drive, Vimeo, Loom ou vídeo direto MP4..."
                                class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white placeholder-on-surface-muted/50 outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        {{-- Status --}}
                        <div class="space-y-1.5">
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                                Status
                            </label>
                            <select id="status" name="status"
                                class="w-full rounded-xl border border-white/10 bg-surface-high px-3.5 py-2.5 text-sm text-white outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                                <option value="ativo" @selected(old('status', $tutorialParaEditar?->status ?? 'ativo') === 'ativo')>Ativo (Visível)</option>
                                <option value="inativo" @selected(old('status', $tutorialParaEditar?->status) === 'inativo')>Inativo (Oculto)</option>
                            </select>
                        </div>

                        {{-- Descrição Opcional --}}
                        <div class="space-y-1.5 md:col-span-3">
                            <label for="descricao" class="block text-xs font-bold uppercase tracking-wider text-on-surface-muted">
                                Descrição / Instruções Adicionais (Opcional)
                            </label>
                            <textarea id="descricao" name="descricao" rows="2"
                                placeholder="Orientações complementares ou resumo do passo a passo demonstrado no vídeo..."
                                class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white placeholder-on-surface-muted/50 outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">{{ old('descricao', $tutorialParaEditar?->descricao) }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="submit" class="app-btn app-btn-primario px-6 py-2.5 text-sm flex items-center gap-2 shadow-lg shadow-primary/20">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $tutorialParaEditar ? 'Atualizar Vídeo Tutorial' : 'Salvar Vídeo Tutorial' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- ========================================================
             LISTAGEM DE VÍDEOS TUTORIAIS COM FILTROS
        ======================================================== --}}
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h3 class="font-display text-lg font-bold text-white flex items-center gap-2">
                    <span>Todos os Vídeos Tutoriais</span>
                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs text-on-surface-muted">{{ $tutoriais->count() }}</span>
                </h3>

                {{-- Filtros de Busca e Dispositivo --}}
                <form method="GET" action="{{ route($rotaBase) }}" class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <input type="text" name="busca" value="{{ $busca }}" placeholder="Buscar tutorial..."
                            class="rounded-lg border border-white/10 bg-surface-high px-3 py-1.5 pl-8 text-xs text-white placeholder-on-surface-muted/60 outline-none focus:border-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="absolute left-2.5 top-2 h-3.5 w-3.5 text-on-surface-muted">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                        </svg>
                    </div>

                    <select name="dispositivo" onchange="this.form.submit()"
                        class="rounded-lg border border-white/10 bg-surface-high px-3 py-1.5 text-xs text-white outline-none focus:border-primary">
                        <option value="todos" @selected($filtroDispositivo === '' || $filtroDispositivo === 'todos')>Todos os Dispositivos</option>
                        @foreach ($plataformasDisponiveis as $plat)
                            <option value="{{ $plat }}" @selected($filtroDispositivo === $plat)>{{ $plat }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="app-btn app-btn-primario px-3 py-1.5 text-xs">Filtrar</button>
                    @if ($busca !== '' || ($filtroDispositivo !== '' && $filtroDispositivo !== 'todos'))
                        <a href="{{ route($rotaBase) }}" class="app-btn app-btn-secundario px-2.5 py-1.5 text-xs">Limpar</a>
                    @endif
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($tutoriais as $t)
                    @php
                        $estaEmReproducao = $tutorialSelecionado && $tutorialSelecionado->id === $t->id;
                        $midia = $t->tipoMidia();
                    @endphp

                    <div class="group relative flex flex-col justify-between rounded-2xl border p-4 transition-all duration-300 {{ $estaEmReproducao ? 'border-primary bg-primary/10 shadow-[0_0_25px_rgba(229,9,20,0.3)] ring-2 ring-primary/40' : 'border-white/10 bg-surface hover:border-white/20 hover:bg-surface-high' }}">
                        {{-- Capa/Thumbnail e Clique para Reproduzir --}}
                        <a href="{{ route($rotaBase, ['tutorial_id' => $t->id, 'busca' => $busca, 'dispositivo' => $filtroDispositivo]) }}" class="block w-full">
                            <div class="relative aspect-video w-full overflow-hidden rounded-xl bg-black border border-white/10 shadow-inner">
                                <img src="{{ $t->thumbnailUrl() }}" alt="{{ $t->titulo }}" loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                
                                {{-- Overlay Play --}}
                                <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white shadow-xl shadow-primary/50">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-6 w-6 ml-0.5">
                                            <path d="M6.3 2.84A1.5 1.5 0 0 0 4 4.11v11.78a1.5 1.5 0 0 0 2.3 1.27l9.344-5.891a1.5 1.5 0 0 0 0-2.538L6.3 2.841Z" />
                                        </svg>
                                    </span>
                                </div>

                                {{-- Tag do Provedor na Imagem --}}
                                <div class="absolute bottom-2 right-2 rounded bg-black/80 px-2 py-0.5 text-[10px] font-bold text-white backdrop-blur">
                                    {{ $t->nomePlataformaVideo() }}
                                </div>

                                @if ($estaEmReproducao)
                                    <div class="absolute top-2 left-2 rounded-md bg-primary px-2 py-0.5 text-[10px] font-bold text-white shadow-lg">
                                        ▶ Reproduzindo
                                    </div>
                                @endif
                            </div>

                            <div class="mt-3 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="rounded bg-white/10 px-1.5 py-0.5 text-[10px] font-medium text-white/80">
                                        {{ $t->plataforma_dispositivo ?: 'Geral' }}
                                    </span>
                                </div>
                                <h4 class="font-display text-sm font-bold text-white line-clamp-2 {{ $estaEmReproducao ? 'text-primary' : 'group-hover:text-primary' }}">
                                    {{ $t->titulo }}
                                </h4>
                                @if ($t->descricao)
                                    <p class="text-xs text-on-surface-muted line-clamp-2">{{ $t->descricao }}</p>
                                @endif
                            </div>
                        </a>

                        {{-- Rodapé do Card com Ações Administrativas --}}
                        @if ($ehAdmin)
                            <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-3">
                                <form method="POST" action="{{ route('admin.tutoriais.status', $t) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Clique para alternar status"
                                        class="rounded px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider transition {{ $t->status === 'ativo' ? 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20' : 'bg-red-500/10 text-red-400 hover:bg-red-500/20' }}">
                                        {{ $t->status }}
                                    </button>
                                </form>

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.tutoriais.index', ['editar' => $t->id, 'tutorial_id' => $t->id]) }}"
                                        class="text-xs text-on-surface-muted hover:text-white font-medium">
                                        Editar
                                    </a>

                                    <form method="POST" action="{{ route('admin.tutoriais.destroy', $t) }}" onsubmit="return confirm('Deseja realmente remover este vídeo tutorial?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-400 hover:text-red-300 font-medium">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-white/10 bg-surface p-10 text-center text-sm text-on-surface-muted">
                        Nenhum vídeo tutorial cadastrado ou encontrado com os filtros selecionados.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
