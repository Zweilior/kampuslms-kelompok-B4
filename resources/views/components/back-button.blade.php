@props([
    'href' => url()->previous(),
    'label' => 'Kembali',
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'back-button']) }}>
    <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
    <span>{{ $label }}</span>
</a>
