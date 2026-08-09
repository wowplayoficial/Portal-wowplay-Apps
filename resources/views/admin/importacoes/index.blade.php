@extends('layouts.app')

@section('titulo', 'Importação de aplicativos')

@section('content')
    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Importação de aplicativos</h1>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-2">
            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Como importar</h2>
                <p class="mt-3 text-sm leading-relaxed text-on-surface-muted">
                    O arquivo CSV deve seguir o formato do modelo de referência, com as colunas
                    <span class="text-on-surface">nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download</span>.
                </p>
                <ul class="mt-4 space-y-2 text-sm text-on-surface-muted">
                    <li>&bull; Categorias e plataformas por nome, separadas por <span class="text-on-surface">;</span> (TV Box; Fire Stick / Google TV; Computador; Mobile).</li>
                    <li>&bull; Links de download no formato <span class="text-on-surface">plataforma;metodo;url</span> separados por <span class="text-on-surface">|</span>, com método em <span class="text-on-surface">aftv_news</span>, <span class="text-on-surface">ntdown</span>, <span class="text-on-surface">direto</span> ou o valor (chave) de um método personalizado cadastrado.</li>
                    <li>&bull; Data de atualização em <span class="text-on-surface">AAAA-MM-DD</span>; status <span class="text-on-surface">ativo</span> ou <span class="text-on-surface">inativo</span> (vazio usa <span class="text-on-surface">ativo</span>).</li>
                    <li>&bull; Cada linha é validada individualmente; linhas com erro não são importadas e aparecem no relatório com o número da linha e o motivo.</li>
                </ul>
                <a href="{{ route('admin.importacoes.modelo') }}" class="mt-6 inline-flex items-center justify-center rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                    Baixar modelo de referência
                </a>
            </div>

            <div class="rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Enviar arquivo</h2>
                <p class="mt-3 text-sm text-on-surface-muted">
                    Selecione o arquivo CSV (até 5 MB) e confirme a importação.
                </p>

                <form method="POST" action="{{ route('admin.importacoes.importar') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div class="space-y-2">
                        <label for="arquivo" class="block text-sm font-semibold text-on-surface">Arquivo CSV</label>
                        <input id="arquivo" type="file" name="arquivo" accept=".csv,.txt,text/csv"
                            class="block w-full cursor-pointer rounded-md border border-outline/50 bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition file:mr-3 file:cursor-pointer file:rounded file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white focus:border-primary focus:ring-2 focus:ring-primary/30">
                        @error('arquivo')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                        Importar aplicativos
                    </button>
                </form>
            </div>
        </div>

        @if (session('importacao_resultado'))
            @php $erros = session('importacao_resultado'); @endphp
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-6">
                <h2 class="font-display text-lg font-semibold text-white">Resultado da importação</h2>

                @if ($erros === [])
                    <p class="mt-3 text-sm text-on-surface-muted">Nenhuma linha com erro. Todos os aplicativos válidos foram importados.</p>
                @else
                    <p class="mt-3 text-sm text-on-surface-muted">
                        {{ count($erros) }} linha{{ count($erros) === 1 ? '' : 's' }} com erro não {{ count($erros) === 1 ? 'foi importada' : 'foram importadas' }}:
                    </p>
                    <ul class="mt-4 max-h-80 space-y-2 overflow-y-auto rounded-md border border-white/10 bg-surface-high p-4">
                        @foreach ($erros as $linha => $motivo)
                            <li class="text-sm text-on-surface">
                                <span class="font-bold text-primary-soft">Linha {{ $linha }}:</span>
                                {{ $motivo }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    </section>
@endsection
