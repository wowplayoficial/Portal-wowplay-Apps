@extends('layouts.app')

@section('titulo', 'Meus relatos')

@section('content')
    <section class="py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Meus relatos</h1>
                <p class="mt-1 text-sm text-on-surface-muted">Acompanhe os problemas que você reportou e as respostas da equipe.</p>
            </div>
            <a href="{{ route('home') }}" class="rounded-md border border-white/20 px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                Explorar catálogo
            </a>
        </div>

        @if ($relatos->isEmpty())
            <div class="mt-8 rounded-lg border border-white/10 bg-surface p-10 text-center">
                <p class="text-sm text-on-surface-muted">Nenhum relato encontrado.</p>
            </div>
        @else
            <div class="mt-8 space-y-5">
                @foreach ($relatos as $relato)
                    @php
                        $coresStatus = [
                            'aberto' => 'bg-amber-500/15 text-amber-300',
                            'em_analise' => 'bg-blue-500/15 text-blue-300',
                            'resolvido' => 'bg-green-500/15 text-green-300',
                        ];
                        $podeComplementar = $relato->usuario_id === Auth::id() && $relato->status === 'aberto';
                    @endphp
                    <article class="rounded-lg border border-white/10 bg-surface p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <a href="{{ route('catalogo.detalhe', $relato->aplicativo) }}" class="font-display text-lg font-semibold text-white transition hover:text-primary-soft">
                                    {{ $relato->aplicativo->nome }}
                                </a>
                                <p class="mt-0.5 text-xs text-on-surface-muted">Enviado em {{ $relato->created_at->format('d/m/Y \à\s H:i') }}</p>
                            </div>
                            <span class="rounded bg-white/10 px-2.5 py-1 text-xs font-semibold {{ $coresStatus[$relato->status] ?? 'text-on-surface-muted' }}">
                                {{ $relato->rotuloStatus() }}
                            </span>
                        </div>

                        <div class="mt-4 whitespace-pre-line text-sm text-on-surface">
                            {!! nl2br(e($relato->descricao)) !!}
                        </div>

                        @if ($relato->resposta)
                            <div class="mt-4 rounded-md border border-white/10 bg-surface-high p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-muted">Resposta da equipe</p>
                                <div class="mt-2 whitespace-pre-line text-sm text-on-surface">{{ $relato->resposta }}</div>
                                @if ($relato->respondido_em)
                                    <p class="mt-2 text-xs text-on-surface-muted">Respondido em {{ $relato->respondido_em->format('d/m/Y \à\s H:i') }}</p>
                                @endif
                            </div>
                        @endif

                        @if ($podeComplementar)
                            <form method="POST" action="{{ route('relatos.complementar', $relato) }}" class="mt-4 rounded-md border border-dashed border-outline/40 p-4">
                                @csrf
                                <label for="complemento-{{ $relato->id }}" class="block text-sm font-semibold text-on-surface">Complementar descrição</label>
                                <p class="mt-1 text-xs text-on-surface-muted">Você pode acrescentar informações enquanto o relato estiver "Aberto".</p>
                                <textarea id="complemento-{{ $relato->id }}" name="complemento" rows="3" required placeholder="Acrescente detalhes sobre o problema..."
                                    class="mt-3 w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 border-outline/50"></textarea>
                                @error('complemento')
                                    <p class="mt-1 text-xs text-error">{{ $message }}</p>
                                @enderror
                                <button type="submit" class="mt-3 rounded-md bg-primary px-4 py-2 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                                    Complementar relato
                                </button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $relatos->links() }}
            </div>
        @endif
    </section>
@endsection
