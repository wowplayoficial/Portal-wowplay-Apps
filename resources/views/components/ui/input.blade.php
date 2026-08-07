@props([
    'name' => '',
    'type' => 'text',
    'label' => null,
    'value' => '',
    'placeholder' => '',
    'autofocus' => false,
    'required' => false,
    'minlength' => null,
    'min' => null,
    'max' => null,
    'autocomplete' => null,
])

@php
    $id = $attributes->get('id') ?? $name;
    $erro = $errors->first($name);
@endphp

<div class="space-y-2">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-on-surface">{{ $label }}</label>
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if ($autofocus) autofocus @endif
        @if ($required) required @endif
        @if ($minlength) minlength="{{ $minlength }}" @endif
        @if ($min !== null) min="{{ $min }}" @endif
        @if ($max !== null) max="{{ $max }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        class="w-full rounded-md border bg-surface-high px-4 py-2.5 text-sm text-on-surface outline-none transition placeholder:text-on-surface-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/30 {{ $erro ? 'border-error/70' : 'border-outline/50' }}"
    >

    @if ($erro)
        <p class="text-xs text-error">{{ $erro }}</p>
    @endif
</div>
