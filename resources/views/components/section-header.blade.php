@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'center',
])

@php
    $alignment = $align === 'left' ? 'text-left' : 'text-center mx-auto';
@endphp

<div {{ $attributes->merge(['class' => "max-w-3xl mb-12 {$alignment}"]) }}>
    @if ($eyebrow)
        <p class="text-xs font-extrabold uppercase tracking-[0.15em] text-brand-gold mb-2">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-brand-navy tracking-tight leading-tight">
        {{ $title }}
    </h2>

    @if ($subtitle)
        <p class="mt-3.5 text-base text-slate-600 leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>