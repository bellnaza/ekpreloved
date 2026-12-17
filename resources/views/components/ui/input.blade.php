@props(['label', 'name', 'type' => 'text', 'hint' => null, 'value' => null])
@php $id = $attributes->get('id', $name); $error = $errors->first($name); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->except(['class', 'id'])->merge(['rows' => 4, 'class' => 'w-full rounded-2xl border bg-white px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-brand-50 '.($error ? 'border-danger' : 'border-chalk focus:border-blush')]) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->except(['class', 'id'])->merge(['class' => 'h-12 w-full rounded-2xl border bg-white px-4 text-base focus:outline-none focus:ring-2 focus:ring-brand-50 '.($error ? 'border-danger' : 'border-chalk focus:border-blush')]) }}>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-danger">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-ink-muted">{{ $hint }}</p>
    @endif
</div>
