@extends('layouts.app')

@section('titulo', 'Gerenciar Utilidades')

@section('content')
<div class="space-y-8">
    {{-- Cabeçalho da Página --}}
    <div class="flex flex-col gap-4 border-b border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-white sm:text-3xl flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/20 text-primary border border-primary/30 shadow-[0_0_15px_rgba(229,9,20,0.3)]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                    </svg>
                </span>
                Gerenciamento de Utilidades
            </h1>
            <p class="mt-1 text-sm text-on-surface-muted">
                Cadastre e gerencie os links diretos para aplicativos web, players e painéis do sistema.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('utilidades.index') }}" target="_blank" class="app-btn app-btn-secundario px-4 py-2 text-xs font-bold flex items-center gap-2">
                <span>Ver Catálogo Público</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                    <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h4a.75.75 0 0 1 0 1.5h-4Z" clip-rule="evenodd" />
                    <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>

    {{-- Erros de validação --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm font-medium text-red-300 space-y-1">
            @foreach ($errors->all() as $erro)
                <p>• {{ $erro }}</p>
            @endforeach
        </div>
    @endif

    {{-- Formulário de Cadastro / Edição --}}
    <div class="rounded-2xl border border-white/10 bg-surface p-6 sm:p-8 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-white/10 pb-4 mb-6 gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 text-primary">
                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                    </svg>
                    {{ $utilidadeParaEditar ? 'Editar Utilidade' : 'Cadastrar Nova Utilidade' }}
                </h2>
                <p class="text-xs text-on-surface-muted mt-0.5">
                    Preencha as informações do aplicativo ou painel para exibição no catálogo.
                </p>
            </div>

            @if ($utilidadeParaEditar)
                <a href="{{ route('admin.utilidades.index') }}" class="text-xs font-semibold text-on-surface-muted hover:text-white flex items-center gap-1">
                    <span>&times; Cancelar Edição</span>
                </a>
            @endif
        </div>

        <form method="POST" 
              action="{{ $utilidadeParaEditar ? route('admin.utilidades.update', $utilidadeParaEditar) : route('admin.utilidades.store') }}" 
              enctype="multipart/form-data" 
              class="space-y-5">
            @csrf
            @if ($utilidadeParaEditar)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Título --}}
                <div class="space-y-1.5 md:col-span-2">
                    <label for="titulo" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                        Nome / Título <span class="text-primary">*</span>
                    </label>
                    <input id="titulo" type="text" name="titulo" value="{{ old('titulo', $utilidadeParaEditar?->titulo) }}" required
                           placeholder="Ex.: Ibo Player Pro, BOB Player, Painel VIP..."
                           class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white placeholder-on-surface-muted/50 outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                {{-- Tipo --}}
                <div class="space-y-1.5">
                    <label for="tipo" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                        Tipo <span class="text-primary">*</span>
                    </label>
                    <select id="tipo" name="tipo" required
                            class="w-full rounded-xl border border-white/10 bg-surface-high px-3.5 py-2.5 text-sm text-white outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="aplicativo" @selected(old('tipo', $utilidadeParaEditar?->tipo ?? 'aplicativo') === 'aplicativo')>Aplicativo (Player Web)</option>
                        <option value="painel" @selected(old('tipo', $utilidadeParaEditar?->tipo) === 'painel')>Painel (Servidor / Gestão)</option>
                    </select>
                </div>

                {{-- URL de Acesso --}}
                <div class="space-y-1.5 md:col-span-2">
                    <label for="url" class="block text-xs font-bold uppercase tracking-wider text-primary">
                        Link de Acesso (URL) <span class="text-primary">*</span>
                    </label>
                    <input id="url" type="url" name="url" value="{{ old('url', $utilidadeParaEditar?->url) }}" required
                           placeholder="https://exemplo.com/login"
                           class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white placeholder-on-surface-muted/50 outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                {{-- Ordem --}}
                <div class="space-y-1.5">
                    <label for="ordem" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                        Ordem de Exibição
                    </label>
                    <input id="ordem" type="number" name="ordem" value="{{ old('ordem', $utilidadeParaEditar?->ordem ?? 0) }}" min="0"
                           class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                {{-- Status --}}
                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                        Status <span class="text-primary">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-white/10 bg-surface-high px-3.5 py-2.5 text-sm text-white outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="ativo" @selected(old('status', $utilidadeParaEditar?->status ?? 'ativo') === 'ativo')>Ativo (Visível)</option>
                        <option value="inativo" @selected(old('status', $utilidadeParaEditar?->status) === 'inativo')>Inativo (Oculto)</option>
                    </select>
                </div>

                {{-- Imagem / Logo Upload --}}
                <div class="space-y-1.5 md:col-span-2">
                    <label for="imagem" class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                        Logo / Ícone (JPG, PNG ou WebP até 5 MB)
                    </label>
                    <div class="flex items-center gap-4">
                        @if ($utilidadeParaEditar && $utilidadeParaEditar->temImagem())
                            <div class="flex h-12 w-12 flex-none items-center justify-center overflow-hidden rounded-xl border border-white/15 bg-black/40 p-1">
                                <img src="{{ $utilidadeParaEditar->urlImagem() }}" alt="{{ $utilidadeParaEditar->titulo }}" class="h-full w-full object-contain">
                            </div>
                        @endif
                        <input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp"
                               class="w-full rounded-xl border border-white/10 bg-surface-high px-3 py-2 text-xs text-on-surface file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-white hover:file:bg-white/20">
                    </div>
                </div>

                {{-- Descrição / Observações Opcionais --}}
                <div class="space-y-1.5 md:col-span-3">
                    <label for="descricao" class="block text-xs font-bold uppercase tracking-wider text-on-surface-muted">
                        Descrição Breve (Opcional)
                    </label>
                    <input id="descricao" type="text" name="descricao" value="{{ old('descricao', $utilidadeParaEditar?->descricao) }}"
                           placeholder="Ex.: Player oficial para ativações e upload de playlist..."
                           class="w-full rounded-xl border border-white/10 bg-surface-high px-4 py-2.5 text-sm text-white placeholder-on-surface-muted/50 outline-none transition focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-white/5">
                <button type="submit" class="app-btn app-btn-primario app-btn-shine px-6 py-2.5 text-sm flex items-center gap-2 shadow-lg shadow-primary/20">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $utilidadeParaEditar ? 'Atualizar Utilidade' : 'Salvar Utilidade' }}</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Listagem de Utilidades Cadastradas --}}
    <div class="space-y-4">
        {{-- Filtros de Busca --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-display text-lg font-bold text-white flex items-center gap-2">
                <span>Itens Cadastrados</span>
                <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-xs text-on-surface-muted">{{ $utilidades->total() }}</span>
            </h2>

            <form method="GET" action="{{ route('admin.utilidades.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="busca" value="{{ $busca }}" placeholder="Buscar por nome ou URL..."
                       class="rounded-lg border border-white/10 bg-surface-high px-3 py-1.5 text-xs text-white placeholder-on-surface-muted/60 outline-none focus:border-primary">

                <select name="tipo" onchange="this.form.submit()"
                        class="rounded-lg border border-white/10 bg-surface-high px-3 py-1.5 text-xs text-white outline-none focus:border-primary">
                    <option value="">Todos os Tipos</option>
                    <option value="aplicativo" @selected($filtroTipo === 'aplicativo')>Aplicativos</option>
                    <option value="painel" @selected($filtroTipo === 'painel')>Painéis</option>
                </select>

                <select name="status" onchange="this.form.submit()"
                        class="rounded-lg border border-white/10 bg-surface-high px-3 py-1.5 text-xs text-white outline-none focus:border-primary">
                    <option value="">Todos os Status</option>
                    <option value="ativo" @selected($filtroStatus === 'ativo')>Ativos</option>
                    <option value="inativo" @selected($filtroStatus === 'inativo')>Inativos</option>
                </select>

                <button type="submit" class="app-btn app-btn-primario px-3 py-1.5 text-xs font-bold">Filtrar</button>
                @if ($busca !== '' || $filtroTipo !== '' || $filtroStatus !== '')
                    <a href="{{ route('admin.utilidades.index') }}" class="app-btn app-btn-secundario px-2.5 py-1.5 text-xs">Limpar</a>
                @endif
            </form>
        </div>

        {{-- Tabela de Utilidades --}}
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-surface shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-on-surface">
                    <thead class="border-b border-white/10 bg-surface-high/50 text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Logo</th>
                            <th scope="col" class="px-5 py-3.5">Nome / Título</th>
                            <th scope="col" class="px-5 py-3.5">Tipo</th>
                            <th scope="col" class="px-5 py-3.5">Link de Acesso</th>
                            <th scope="col" class="px-5 py-3.5 text-center">Ordem</th>
                            <th scope="col" class="px-5 py-3.5 text-center">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($utilidades as $item)
                            <tr class="transition-colors hover:bg-white/[0.02]">
                                {{-- Logo --}}
                                <td class="px-5 py-3.5">
                                    <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl border border-white/10 bg-[#121212] p-1">
                                        @if ($item->temImagem())
                                            <img src="{{ $item->urlImagem() }}" alt="{{ $item->titulo }}" class="h-full w-full object-contain">
                                        @else
                                            <span class="font-display text-xs font-bold text-primary-soft">
                                                {{ mb_strtoupper(mb_substr($item->titulo, 0, 2)) }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Nome --}}
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-white">{{ $item->titulo }}</div>
                                    @if ($item->descricao)
                                        <div class="text-xs text-on-surface-muted line-clamp-1">{{ $item->descricao }}</div>
                                    @endif
                                </td>

                                {{-- Tipo --}}
                                <td class="px-5 py-3.5">
                                    <span class="rounded-md border px-2 py-0.5 text-xs font-bold {{ $item->tipo === 'painel' ? 'border-amber-500/30 bg-amber-500/10 text-amber-300' : 'border-blue-500/30 bg-blue-500/10 text-blue-300' }}">
                                        {{ $item->rotuloTipo() }}
                                    </span>
                                </td>

                                {{-- Link --}}
                                <td class="px-5 py-3.5">
                                    <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1.5 text-xs text-primary-soft hover:underline max-w-xs truncate">
                                        <span class="truncate">{{ $item->url }}</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 flex-none">
                                            <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h4a.75.75 0 0 1 0 1.5h-4Z" clip-rule="evenodd" />
                                            <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </td>

                                {{-- Ordem --}}
                                <td class="px-5 py-3.5 text-center font-mono text-xs text-on-surface-muted">
                                    {{ $item->ordem }}
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-3.5 text-center">
                                    <form method="POST" action="{{ route('admin.utilidades.status', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="Clique para alternar status"
                                                class="rounded px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider transition {{ $item->status === 'ativo' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/25' : 'bg-red-500/15 text-red-400 border border-red-500/30 hover:bg-red-500/25' }}">
                                            {{ $item->rotuloStatus() }}
                                        </button>
                                    </form>
                                </td>

                                {{-- Ações --}}
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.utilidades.index', ['editar' => $item->id, 'busca' => $busca, 'tipo' => $filtroTipo, 'status' => $filtroStatus]) }}"
                                           class="text-xs font-semibold text-on-surface-muted hover:text-white">
                                            Editar
                                        </a>

                                        <form method="POST" action="{{ route('admin.utilidades.destroy', $item) }}" onsubmit="return confirm('Deseja realmente excluir esta utilidade?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-400 hover:text-red-300">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-on-surface-muted">
                                    Nenhuma utilidade cadastrada ou encontrada com os filtros informados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($utilidades->hasPages())
                <div class="border-t border-white/10 px-5 py-4">
                    {{ $utilidades->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
