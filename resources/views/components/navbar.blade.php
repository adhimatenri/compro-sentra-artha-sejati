<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- Brand Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-lg bg-brand-navy flex items-center justify-center text-white font-extrabold text-lg tracking-tight group-hover:bg-brand-navy-light transition">
                    SA
                </div>
                <div class="flex flex-col">
                    <span class="text-brand-navy font-extrabold text-base sm:text-lg leading-tight tracking-tight uppercase">
                        Sentra Artha Sejati
                    </span>
                    <span class="text-[11px] font-medium text-slate-500 tracking-wider uppercase">
                        Procurement &amp; General Supply
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex items-center space-x-8" aria-label="Navigasi Utama">
                @php
                    $navItems = [
                        ['label' => 'Home', 'url' => url('/'), 'active' => request()->is('/')],
                        ['label' => 'About Us', 'url' => url('/about'), 'active' => request()->is('about')],
                        ['label' => 'Services', 'url' => url('/services'), 'active' => request()->is('services')],
                        ['label' => 'Contact', 'url' => url('/contact'), 'active' => request()->is('contact')],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       class="text-sm font-semibold transition-colors duration-200 py-1 border-b-2 {{ $item['active'] ? 'text-brand-navy border-brand-gold' : 'text-slate-600 border-transparent hover:text-brand-navy' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Desktop Primary CTA --}}
            <div class="hidden md:flex items-center">
                <x-button href="{{ url('/contact') }}" variant="primary" size="sm">
                    Minta Penawaran
                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </x-button>
            </div>

            {{-- Mobile Hamburger Button --}}
            <div class="flex items-center md:hidden">
                <button @click="mobileOpen = !mobileOpen"
                        type="button"
                        class="inline-flex items-center justify-center p-2 rounded-lg text-slate-700 hover:text-brand-navy hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-navy"
                        aria-controls="mobile-menu"
                        :aria-expanded="mobileOpen.toString()">
                    <span class="sr-only">Buka menu utama</span>
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         x-cloak
         id="mobile-menu"
         class="md:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-2 shadow-lg">

        @foreach ($navItems as $item)
            <a href="{{ $item['url'] }}"
               class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ $item['active'] ? 'bg-slate-100 text-brand-navy border-l-4 border-brand-gold' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-navy' }}">
                {{ $item['label'] }}
            </a>
        @endforeach

        <div class="pt-3 border-t border-slate-100">
            <x-button href="{{ url('/contact') }}" variant="primary" class="w-full justify-center">
                Minta Penawaran (RFQ)
            </x-button>
        </div>
    </div>
</header>