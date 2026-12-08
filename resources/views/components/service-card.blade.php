@props([
    'title',
    'description',
    'image' => null,
    'href' => null,
    'ctaLabel' => 'Ajukan Penawaran',
])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md hover:border-brand-navy/30 transition-all duration-200 flex flex-col']) }}>
    {{-- Top Image Area --}}
    <div class="relative h-44 bg-slate-100 overflow-hidden">
        @if ($image)
            <img src="{{ $image }}"
                 alt="{{ $title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </div>
        @endif
    </div>

    {{-- Overlapping Circular Navy Icon --}}
    <div class="relative px-6 pt-8 pb-6 flex-grow flex flex-col text-center">
        <div class="w-13 h-13 rounded-full bg-brand-navy text-white border-4 border-white shadow-sm flex items-center justify-center mx-auto -mt-14 mb-4 group-hover:bg-brand-gold transition-colors duration-200">
            @if (isset($icon))
                {{ $icon }}
            @else
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
            @endif
        </div>

        <h3 class="text-base font-extrabold text-brand-navy uppercase tracking-tight mb-2">
            {{ $title }}
        </h3>

        <p class="text-sm text-slate-600 leading-relaxed flex-grow">
            {{ $description }}
        </p>

        @if ($href)
            <div class="mt-5 pt-4 border-t border-slate-100">
                <a href="{{ $href }}" class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-brand-navy hover:text-brand-gold transition">
                    {{ $ctaLabel }}
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        @endif
    </div>
</div>