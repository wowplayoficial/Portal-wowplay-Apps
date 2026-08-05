<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Acesso') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-on-surface antialiased">
    <div class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md space-y-8">
            <div class="flex flex-col items-center gap-4">
                <img src="{{ asset(config('config.configuracoes_padrao.logo')) }}" alt="{{ config('app.name') }}" class="h-14 w-auto">
                <h1 class="font-display text-2xl font-semibold tracking-tight text-white">{{ config('app.name') }}</h1>
            </div>

            <div class="rounded-lg border border-white/10 bg-surface p-8 shadow-2xl">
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

            <p class="text-center text-xs text-on-surface-muted">Ambiente interno da organização</p>
        </div>
    </div>
</body>
</html>
