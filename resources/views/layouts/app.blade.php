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
    <div class="min-h-screen">
        {{-- Cabeçalho fixo com blur (elevação L2 do DESIGN) --}}
        <header class="fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-black/70 backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-[1920px] items-center justify-between gap-4 px-4 md:px-8 lg:px-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ $configuracoes->urlLogo() }}" alt="{{ config('app.name') }}" class="h-9 w-auto">
                    <span class="font-display text-lg font-bold tracking-tight text-white">{{ config('app.name') }}</span>
                </a>

                <nav class="hidden items-center gap-6 md:flex">
                    <a href="{{ route('home') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">Início</a>
                    <a href="{{ route('relatos.meus') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">Meus relatos</a>
                    @if (Auth::user()->ehAdministrador())
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">Administração</a>
                    @endif
                </nav>

                <div class="flex items-center gap-4">
                    <span class="hidden text-sm text-on-surface-muted sm:inline">{{ Auth::user()->nome }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md border border-white/20 px-4 py-1.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="pt-16">
            <div class="mx-auto max-w-[1920px] px-4 md:px-8 lg:px-16">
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
</body>
</html>
