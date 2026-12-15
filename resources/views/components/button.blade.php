@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center font-bold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 cursor-pointer';

    $variants = [
        'primary' => 'bg-brand-gold text-white hover:bg-brand-gold-hover focus:ring-brand-gold shadow-sm',
        'navy' => 'bg-brand-navy text-white hover:bg-brand-navy-light focus:ring-brand-navy shadow-sm',
        'outline' => 'border-2 border-brand-navy text-brand-navy bg-white hover:bg-brand-navy hover:text-white focus:ring-brand-navy',
        'ghost' => 'text-brand-navy hover:bg-slate-100 focus:ring-slate-300',
    ];

    $sizes = [
        'sm' => 'px-4 py-2 text-xs uppercase tracking-wider',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-7 py-3.5 text-base',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif