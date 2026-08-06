@extends('layouts.app')

@section('titulo', 'Responder relato')

@section('content')
    @php
        $statusAtual = $relato->status;
        $statusValidos = collect(\App\Models\RelatoProblema::ordemStatus())
            ->filter(fn ($ordem, $valor) => $relato->podeAvancarPara($valor))
            ->keys();
    @endphp

    <section class="py-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.relatos.index') }}" class="text-sm font-semibold text-on-surface-muted transition hover:text-white">&larr; Voltar</a>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-white">Responder relato</h1>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="rounded-lg border border-white/10 bg-surface p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-display text-lg font-semibold text-white">{{ $relato->aplicativo->nome }}</p>
                            <p class="mt-0.5 text-xs text-on-surface-muted">
                                Reportado por {{ $relato->usuario->nome }} em {{ $relato->created_at->format('d/m/Y \à\s H:i') }}
                            </p>
                        </div>
                        <span class="rounded bg-white/10 px-2.5 py-1 text-xs font-semibold text-on-surface">
                            Status atual: {{ $relato->rotuloStatus() }}
                        </span>
                    </div>

                    <div class="mt-5 whitespace-pre-line text-sm text-on-surface">
                        {!! nl2br(e($relato->descricao)) !!}
                    </div>

                    @if ($relato->resposta)
                        <div class="mt-5 rounded-md border border-white/10 bg-surface-high p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-muted">Resposta anterior</p>
                            <div class="mt-2 whitespace-pre-line text-sm text-on-surface">{{ $relato->resposta }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <form method="POST" action="{{ route('admin.relatos.atualizar', $relato) }}" class="rounded-lg border border-white/10 bg-surface p-6">
                    @csrf
                    @method('PUT')

                    <h2 class="font-display text-lg font-semibold text-white">Resposta e status</h2>

                    <div class="mt-5 space-y-2">
                        <label for="status" class="block text-sm font-semibold text-on-surface">Status</label>
                        <select id="status" name="status" required
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('status') ? 'border-error/70' : 'border-outline/50' }}">
                            @foreach (\App\Models\RelatoProblema::rotulosStatus() as $valor => $rotulo)
                                @if ($statusValidos->contains($valor))
                                    <option value="{{ $valor }}" @selected(old('status', $statusAtual) === $valor)>{{ $rotulo }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                        @if ($statusValidos->count() === 1)
                            <p class="text-xs text-on-surface-muted">O relato está no status final da sequência.</p>
                        @endif
                    </div>

                    <div class="mt-5 space-y-2">
                        <label for="resposta" class="block text-sm font-semibold text-on-surface">Resposta ao usuário</label>
                        <textarea id="resposta" name="resposta" rows="6" placeholder="Opcional: informe ao usuário o andamento ou a solução..."
                            class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $errors->has('resposta') ? 'border-error/70' : 'border-outline/50' }}">{{ old('resposta', $relato->resposta) }}</textarea>
                        @error('resposta')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <button type="submit"
                            class="rounded-md bg-primary px-6 py-2.5 text-sm font-bold text-white transition hover:bg-primary-soft hover:text-on-primary focus:outline-none focus:ring-2 focus:ring-primary/40">
                            Salvar
                        </button>
                        <a href="{{ route('admin.relatos.index') }}" class="rounded-md border border-white/20 px-6 py-2.5 text-sm font-semibold text-on-surface transition hover:border-primary hover:text-primary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
