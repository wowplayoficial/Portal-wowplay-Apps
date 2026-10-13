@inject('configuracoes', 'App\Services\ConfiguracoesService')
<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Início') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-on-surface antialiased">
    <div class="relative min-h-screen">
        {{-- ========================================================
             MENU LATERAL (SIDEBAR) - DESKTOP (FIXO À ESQUERDA)
        ======================================================== --}}
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-white/10 bg-[#161616] backdrop-blur-xl lg:flex">
            {{-- Logo e Nome do Sistema --}}
            <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ $configuracoes->urlLogo() }}" alt="{{ config('app.name') }}" class="h-9 w-auto object-contain transition-transform group-hover:scale-105">
                    <div class="flex flex-col">
                        <span class="font-display text-base font-bold tracking-tight text-white group-hover:text-primary transition-colors line-clamp-1">{{ config('app.name') }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-primary">Portal & Hub</span>
                    </div>
                </a>
            </div>

            {{-- Navegação com rolagem independente --}}
            <div class="flex-1 overflow-y-auto px-3 py-4 app-sidebar-scroll">
                <div class="space-y-6">
                    {{-- Seção Principal --}}
                    <div>
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-on-surface-muted/70">Menu Principal</p>
                        <nav class="mt-2 space-y-1">
                            <a href="{{ route('home') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-all {{ request()->routeIs('home') || request()->routeIs('catalogo.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                    <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z" clip-rule="evenodd" />
                                </svg>
                                <span>Início / Catálogo</span>
                            </a>

                            <a href="{{ route('relatos.meus') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-all {{ request()->routeIs('relatos.meus') || request()->routeIs('relatos.criar') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                    <path fill-rule="evenodd" d="M10 2c-2.236 0-4.43.18-6.57.524C1.993 2.755 1 4.014 1 5.426v5.148c0 1.413.993 2.67 2.43 2.902.848.137 1.705.248 2.57.331v3.443a.75.75 0 0 0 1.28.53l3.58-3.579a.78.78 0 0 1 .527-.224 41.202 41.202 0 0 0 5.183-.5c1.437-.232 2.43-1.49 2.43-2.903V5.426c0-1.413-.993-2.67-2.43-2.902A41.289 41.289 0 0 0 10 2Zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm-6 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                                </svg>
                                <span>Meus relatos</span>
                            </a>

                            <a href="{{ route('tutoriais.index') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-all {{ request()->routeIs('tutoriais.*') || request()->routeIs('admin.tutoriais.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                    <path d="M3.25 4A2.25 2.25 0 0 0 1 6.25v7.5A2.25 2.25 0 0 0 3.25 16h7.5A2.25 2.25 0 0 0 13 13.75v-7.5A2.25 2.25 0 0 0 10.75 4h-7.5ZM14.5 7.424l3.293-2.47A.75.75 0 0 1 19 5.553v8.894a.75.75 0 0 1-1.207.6l-3.293-2.47V7.424Z" />
                                </svg>
                                <span>Vídeos Tutoriais</span>
                            </a>

                            <a href="{{ route('utilidades.index') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition-all {{ request()->routeIs('utilidades.*') || request()->routeIs('admin.utilidades.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                                </svg>
                                <span>Utilidades</span>
                            </a>
                        </nav>
                    </div>

                    {{-- Seção Administrativa (apenas administradores) --}}
                    @if (Auth::user()->ehAdministrador())
                        <div>
                            <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-primary-soft/80">Administração</p>
                            <nav class="mt-2 space-y-1">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path d="M15.5 2A1.5 1.5 0 0 0 14 3.5v13a1.5 1.5 0 0 0 1.5 1.5h1a1.5 1.5 0 0 0 1.5-1.5v-13A1.5 1.5 0 0 0 16.5 2h-1ZM9.5 6A1.5 1.5 0 0 0 8 7.5v9A1.5 1.5 0 0 0 9.5 18h1a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 10.5 6h-1ZM3.5 10A1.5 1.5 0 0 0 2 11.5v5A1.5 1.5 0 0 0 3.5 18h1A1.5 1.5 0 0 0 6 16.5v-5A1.5 1.5 0 0 0 4.5 10h-1Z" />
                                    </svg>
                                    <span>Painel Geral</span>
                                </a>

                                <a href="{{ route('admin.aplicativos.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.aplicativos.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v2.5A2.25 2.25 0 0 0 4.25 9h2.5A2.25 2.25 0 0 0 9 6.75v-2.5A2.25 2.25 0 0 0 6.75 2h-2.5Zm0 9A2.25 2.25 0 0 0 2 13.25v2.5A2.25 2.25 0 0 0 4.25 18h2.5A2.25 2.25 0 0 0 9 15.75v-2.5A2.25 2.25 0 0 0 6.75 11h-2.5Zm9-9A2.25 2.25 0 0 0 11 4.25v2.5A2.25 2.25 0 0 0 13.25 9h2.5A2.25 2.25 0 0 0 18 6.75v-2.5A2.25 2.25 0 0 0 15.75 2h-2.5Zm0 9A2.25 2.25 0 0 0 11 13.25v2.5A2.25 2.25 0 0 0 13.25 18h2.5A2.25 2.25 0 0 0 18 15.75v-2.5A2.25 2.25 0 0 0 15.75 11h-2.5Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Aplicativos</span>
                                </a>

                                <a href="{{ route('admin.plataformas.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.plataformas.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M2 4.25A2.25 2.25 0 0 1 4.25 2h11.5A2.25 2.25 0 0 1 18 4.25v8.5A2.25 2.25 0 0 1 15.75 15h-3.105a3.515 3.515 0 0 0 .605 1.25h1.5a.75.75 0 0 1 0 1.5h-9.5a.75.75 0 0 1 0-1.5h1.5a3.515 3.515 0 0 0 .605-1.25H4.25A2.25 2.25 0 0 1 2 12.75v-8.5Zm14.5 0a.75.75 0 0 0-.75-.75H4.25a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h11.5a.75.75 0 0 0 .75-.75v-8.5Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Plataformas</span>
                                </a>

                                <a href="{{ route('admin.metodos.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.metodos.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                                        <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                                    </svg>
                                    <span>Métodos de Download</span>
                                </a>

                                <a href="{{ route('admin.usuarios.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.usuarios.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 0 0-13.074.003Z" />
                                    </svg>
                                    <span>Usuários</span>
                                </a>

                                <a href="{{ route('admin.relatos.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.relatos.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Relatos de Problemas</span>
                                </a>

                                <a href="{{ route('admin.relatorios.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.relatorios.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M1 2.75A.75.75 0 0 1 1.75 2h16.5a.75.75 0 0 1 0 1.5H18v8.75A2.75 2.75 0 0 1 15.25 15h-1.372l1.44 2.16a.75.75 0 0 1-1.248.832L12.304 15H7.696l-1.766 2.992a.75.75 0 0 1-1.248-.832l1.44-2.16H4.75A2.75 2.75 0 0 1 2 12.25V3.5h-.25A.75.75 0 0 1 1 2.75ZM3.5 3.5v8.75c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25V3.5h-13Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Relatórios</span>
                                </a>

                                <a href="{{ route('admin.importacoes.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.importacoes.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 0 0 3 3.5v13A1.5 1.5 0 0 0 4.5 18h11a1.5 1.5 0 0 0 1.5-1.5V7.621a1.5 1.5 0 0 0-.44-1.06l-4.12-4.122A1.5 1.5 0 0 0 11.378 2H4.5Zm2.25 8.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Zm0 3a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Importação CSV</span>
                                </a>

                                <a href="{{ route('admin.tutoriais.index') ?? '#' }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.tutoriais.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path d="M3.25 4A2.25 2.25 0 0 0 1 6.25v7.5A2.25 2.25 0 0 0 3.25 16h7.5A2.25 2.25 0 0 0 13 13.75v-7.5A2.25 2.25 0 0 0 10.75 4h-7.5ZM14.5 7.424l3.293-2.47A.75.75 0 0 1 19 5.553v8.894a.75.75 0 0 1-1.207.6l-3.293-2.47V7.424Z" />
                                    </svg>
                                    <span>Vídeos Tutoriais</span>
                                </a>

                                <a href="{{ route('admin.utilidades.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.utilidades.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Utilidades</span>
                                </a>

                                <a href="{{ route('admin.configuracoes.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.configuracoes.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 0 1-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 0 1 .947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 0 1 2.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 0 1 2.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 0 1 .947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 0 1-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 0 1-2.287-.947ZM10 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Configurações</span>
                                </a>

                                <a href="{{ route('admin.configuracoes.index') }}#backup"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all text-on-surface-muted hover:bg-white/5 hover:text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M10 1c-1.828 0-3.623.149-5.371.435a.75.75 0 0 0-.629.74v10.323c0 .385.29.704.673.744a42.92 42.92 0 0 0 5.327.435c1.828 0 3.623-.149 5.371-.435a.75.75 0 0 0 .629-.74V2.175a.75.75 0 0 0-.673-.744A42.92 42.92 0 0 0 10 1ZM3.75 15.5a.75.75 0 0 1 .75-.75h11a.75.75 0 0 1 0 1.5h-11a.75.75 0 0 1-.75-.75Zm0 3a.75.75 0 0 1 .75-.75h11a.75.75 0 0 1 0 1.5h-11a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Backup Completo</span>
                                </a>

                                <a href="{{ route('admin.logs.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-all {{ request()->routeIs('admin.logs.*') ? 'bg-primary/20 text-primary border border-primary/40 font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 flex-none">
                                        <path fill-rule="evenodd" d="M10 2a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm-.75 4.75a.75.75 0 0 1 1.5 0v5a.75.75 0 0 1-1.5 0v-5Zm.75 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Logs de Erros</span>
                                </a>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Usuário logado e Logout no rodapé da barra lateral --}}
            <div class="border-t border-white/10 bg-[#121212] p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 flex-none items-center justify-center rounded-xl bg-primary/15 border border-primary/30 font-display text-sm font-bold text-primary shadow-inner">
                        {{ mb_strtoupper(mb_substr(Auth::user()->nome, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-white">{{ Auth::user()->nome }}</p>
                        <span class="inline-block mt-0.5 rounded px-1.5 py-0.2 text-[9px] font-bold uppercase tracking-wider {{ Auth::user()->ehAdministrador() ? 'bg-primary/20 text-primary-soft border border-primary/30' : 'bg-surface-highest text-on-surface-muted' }}">
                            {{ Auth::user()->ehAdministrador() ? 'Administrador' : 'Usuário' }}
                        </span>
                    </div>
                </div>

                <div class="mt-3 flex items-center gap-2">
                    <a href="{{ route('senha.trocar') }}" title="Trocar minha senha" class="flex-1 rounded-lg border border-white/15 px-2.5 py-1.5 text-center text-[11px] font-semibold text-on-surface-muted transition hover:border-white/40 hover:text-white">
                        Senha
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-primary/40 bg-primary/10 px-2.5 py-1.5 text-[11px] font-bold text-primary-soft transition hover:bg-primary hover:text-white">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ========================================================
             MENU LATERAL (SIDEBAR) - MOBILE (DRAWER OFF-CANVAS)
        ======================================================== --}}
        <div id="mobile-sidebar-backdrop" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden" onclick="fecharSidebarMobile()"></div>

        <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#161616] border-r border-white/10 shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ $configuracoes->urlLogo() }}" alt="{{ config('app.name') }}" class="h-8 w-auto">
                    <span class="font-display text-base font-bold text-white">{{ config('app.name') }}</span>
                </a>
                <button type="button" onclick="fecharSidebarMobile()" class="rounded-lg p-2 text-on-surface-muted hover:bg-white/10 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-4 space-y-6 app-sidebar-scroll">
                <div>
                    <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-on-surface-muted/70">Menu Principal</p>
                    <nav class="mt-2 space-y-1">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('home') || request()->routeIs('catalogo.*') ? 'bg-primary text-white' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z" clip-rule="evenodd" />
                            </svg>
                            <span>Início / Catálogo</span>
                        </a>
                        <a href="{{ route('relatos.meus') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('relatos.meus') || request()->routeIs('relatos.criar') ? 'bg-primary text-white' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path fill-rule="evenodd" d="M10 2c-2.236 0-4.43.18-6.57.524C1.993 2.755 1 4.014 1 5.426v5.148c0 1.413.993 2.67 2.43 2.902.848.137 1.705.248 2.57.331v3.443a.75.75 0 0 0 1.28.53l3.58-3.579a.78.78 0 0 1 .527-.224 41.202 41.202 0 0 0 5.183-.5c1.437-.232 2.43-1.49 2.43-2.903V5.426c0-1.413-.993-2.67-2.43-2.902A41.289 41.289 0 0 0 10 2Zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm-6 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                            </svg>
                            <span>Meus relatos</span>
                        </a>
                        <a href="{{ route('tutoriais.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('tutoriais.*') || request()->routeIs('admin.tutoriais.*') ? 'bg-primary text-white' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path d="M3.25 4A2.25 2.25 0 0 0 1 6.25v7.5A2.25 2.25 0 0 0 3.25 16h7.5A2.25 2.25 0 0 0 13 13.75v-7.5A2.25 2.25 0 0 0 10.75 4h-7.5ZM14.5 7.424l3.293-2.47A.75.75 0 0 1 19 5.553v8.894a.75.75 0 0 1-1.207.6l-3.293-2.47V7.424Z" />
                            </svg>
                            <span>Vídeos Tutoriais</span>
                        </a>
                        <a href="{{ route('utilidades.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('utilidades.*') || request()->routeIs('admin.utilidades.*') ? 'bg-primary text-white' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                            </svg>
                            <span>Utilidades</span>
                        </a>
                    </nav>
                </div>

                @if (Auth::user()->ehAdministrador())
                    <div>
                        <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-primary-soft/80">Administração</p>
                        <nav class="mt-2 space-y-1">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Painel Geral</a>
                            <a href="{{ route('admin.aplicativos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.aplicativos.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Aplicativos</a>
                            <a href="{{ route('admin.plataformas.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.plataformas.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Plataformas</a>
                            <a href="{{ route('admin.metodos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.metodos.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Métodos de Download</a>
                            <a href="{{ route('admin.usuarios.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.usuarios.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Usuários</a>
                            <a href="{{ route('admin.relatos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.relatos.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Relatos de Problemas</a>
                            <a href="{{ route('admin.relatorios.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.relatorios.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Relatórios</a>
                            <a href="{{ route('admin.importacoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.importacoes.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Importação CSV</a>
                            <a href="{{ route('admin.tutoriais.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.tutoriais.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Vídeos Tutoriais</a>
                            <a href="{{ route('admin.utilidades.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.utilidades.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Utilidades</a>
                            <a href="{{ route('admin.configuracoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.configuracoes.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Configurações</a>
                            <a href="{{ route('admin.configuracoes.index') }}#backup" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold text-on-surface-muted hover:bg-white/5 hover:text-white">Backup Completo</a>
                            <a href="{{ route('admin.logs.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.logs.*') ? 'bg-primary/20 text-primary font-bold' : 'text-on-surface-muted hover:bg-white/5 hover:text-white' }}">Logs de Erros</a>
                        </nav>
                    </div>
                @endif
            </div>

            <div class="border-t border-white/10 bg-[#121212] p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary/20 font-display text-sm font-bold text-primary">
                        {{ mb_strtoupper(mb_substr(Auth::user()->nome, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-white">{{ Auth::user()->nome }}</p>
                        <span class="text-[10px] text-on-surface-muted">{{ Auth::user()->ehAdministrador() ? 'Administrador' : 'Usuário' }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-primary/40 bg-primary/10 py-1.5 text-xs font-bold text-primary-soft hover:bg-primary hover:text-white">
                        Sair
                    </button>
                </form>
            </div>
        </aside>

        {{-- ========================================================
             CABEÇALHO MOBILE (COM BOTÃO DE ABRIR SIDEBAR)
        ======================================================== --}}
        <header class="fixed inset-x-0 top-0 z-30 flex h-16 items-center justify-between border-b border-white/10 bg-black/80 px-4 backdrop-blur-xl lg:hidden">
            <button type="button" onclick="abrirSidebarMobile()" class="rounded-lg border border-white/10 p-2 text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-primary">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ $configuracoes->urlLogo() }}" alt="{{ config('app.name') }}" class="h-8 w-auto">
                <span class="font-display text-base font-bold text-white">{{ config('app.name') }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md border border-white/20 px-3 py-1 text-xs font-semibold text-on-surface hover:border-primary hover:text-primary">
                    Sair
                </button>
            </form>
        </header>

        {{-- ========================================================
             CONTEÚDO PRINCIPAL (DESLOCADO PARA A DIREITA NO DESKTOP)
        ======================================================== --}}
        <div class="flex min-h-screen flex-col lg:pl-64">
            <main class="flex-1 pt-16 lg:pt-0">
                <div class="mx-auto max-w-[1920px] px-4 py-6 md:px-8 md:py-8 lg:px-12 lg:py-10">
                    @if (session('sucesso'))
                        <x-ui.alert tipo="sucesso" :mensagem="session('sucesso')" />
                    @endif
                    @if (session('erro'))
                        <x-ui.alert tipo="erro" :mensagem="session('erro')" />
                    @endif
                    @if (session('aviso'))
                        <x-ui.alert tipo="aviso" :mensagem="session('aviso')" />
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Script de controle do Drawer Mobile --}}
    <script>
        function abrirSidebarMobile() {
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            const sidebar = document.getElementById('mobile-sidebar');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100');
            sidebar.classList.remove('-translate-x-full');
            document.body.classList.add('overflow-hidden');
        }

        function fecharSidebarMobile() {
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            const sidebar = document.getElementById('mobile-sidebar');
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            sidebar.classList.add('-translate-x-full');
            document.body.classList.remove('overflow-hidden');
        }
    </script>
</body>
</html>
