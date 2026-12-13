@extends('layouts.app')

@section('title', 'Layanan Pengadaan Barang & Jasa — CV Sentra Artha Sejati')
@section('meta_description', 'Daftar lengkap layanan pengadaan barang (IT, ATK, K3, kemasan logistik) dan jasa operasional B2B CV Sentra Artha Sejati beserta alur kerja sama RFQ.')

@section('content')

    {{-- 1. PAGE HEADER & QUICK CATEGORY ANCHORS --}}
    <section class="bg-slate-50 border-b border-slate-200 py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-4" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-brand-navy transition">Home</a>
                <span>/</span>
                <span class="text-brand-gold">Services</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl">
                    <p class="text-xs font-extrabold uppercase tracking-[0.15em] text-brand-gold mb-2">
                        Katalog Layanan B2B
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-navy tracking-tight leading-tight">
                        Layanan Pengadaan Barang &amp; Jasa
                    </h1>
                    <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                        Solusi pengadaan satu pintu (<span class="italic">one-stop procurement</span>) dengan spesifikasi terkurasi, dukungan prinsipal resmi, dan komitmen pengiriman tepat waktu.
                    </p>
                </div>

                {{-- Anchor Navigation Pills --}}
                <div class="flex flex-wrap gap-2.5 shrink-0">
                    <a href="#barang" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-xs font-bold text-brand-navy hover:border-brand-gold hover:text-brand-gold transition">
                        01. Pengadaan Barang
                    </a>
                    <a href="#jasa" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-xs font-bold text-brand-navy hover:border-brand-gold hover:text-brand-gold transition">
                        02. Pengadaan Jasa
                    </a>
                    <a href="#alur-kerja" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-xs font-bold text-brand-navy hover:border-brand-gold hover:text-brand-gold transition">
                        03. Alur Kerja Sama
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. KATEGORI I: PENGADAAN BARANG (GENERAL SUPPLY) --}}
    <section id="barang" class="py-16 lg:py-20 bg-white scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                align="left"
                eyebrow="Divisi 01 — General Supply"
                title="Pengadaan Barang Operasional &amp; Industri"
                subtitle="Penyediaan berbagai kebutuhan fisik kantor, perangkat teknologi, hingga perlengkapan keselamatan kerja dan logistik dengan standar mutu terjamin."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach ($catalog['goods'] as $item)
                    <x-service-card
                        :title="$item['title']"
                        :description="$item['description']"
                        :image="$item['image']"
                        :specs="$item['specs']"
                        :href="url('/contact?layanan=' . urlencode($item['title']))"
                        cta-label="Minta Penawaran Item"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. KATEGORI II: PENGADAAN JASA & DUKUNGAN TEKNIS --}}
    <section id="jasa" class="py-16 lg:py-20 bg-slate-50 border-y border-slate-200 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                align="left"
                eyebrow="Divisi 02 — Technical &amp; Operational Services"
                title="Pengadaan Jasa &amp; Pemeliharaan"
                subtitle="Dukungan tenaga teknis terampil dan manajemen pelaksanaan kegiatan untuk menjaga kelancaran fasilitas maupun agenda korporat Anda."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($catalog['services'] as $service)
                    <x-service-card
                        :title="$service['title']"
                        :description="$service['description']"
                        :image="$service['image']"
                        :specs="$service['specs']"
                        :href="url('/contact?layanan=' . urlencode($service['title']))"
                        cta-label="Konsultasi Kebutuhan Jasa"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. ALUR KERJA SAMA PENGADAAN (B2B WORKFLOW) --}}
    <section id="alur-kerja" class="py-16 lg:py-20 bg-white scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Transparan &amp; Terstandar"
                title="Alur Kerja Sama Pengadaan (RFQ ke BAST)"
                subtitle="Empat tahapan sistematis yang dirancang untuk memudahkan proses administrasi tim procurement dan keuangan perusahaan Anda."
            />

            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($workflow as $flow)
                    <li class="relative bg-slate-50 rounded-2xl p-6 sm:p-7 border border-slate-200 flex flex-col">
                        <div class="flex items-center justify-between mb-5">
                            <span class="w-11 h-11 rounded-xl bg-brand-navy text-brand-gold font-extrabold text-base flex items-center justify-center">
                                {{ $flow['step'] }}
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Tahap {{ $flow['step'] }}
                            </span>
                        </div>

                        <h3 class="text-lg font-extrabold text-brand-navy mb-2">
                            {{ $flow['title'] }}
                        </h3>

                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $flow['description'] }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 5. BOTTOM CTA BANNER (CUSTOM RFQ) --}}
    <section class="pb-16 lg:pb-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-brand-navy rounded-2xl px-6 py-12 sm:px-12 flex flex-col lg:flex-row items-center justify-between gap-8 shadow-lg">
                <div class="text-center lg:text-left max-w-2xl space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-brand-gold">
                        Kebutuhan Spesifikasi Khusus?
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white">
                        Kirimkan Daftar Kebutuhan (BoQ / RFQ) Anda
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Belum menemukan kategori barang atau jasa spesifik di atas? Tim sourcing kami siap membantu mencarikan produk sesuai spesifikasi teknis perusahaan Anda.
                    </p>
                </div>

                <div class="shrink-0">
                    <x-button href="{{ url('/contact') }}" variant="primary" size="lg">
                        Ajukan Penawaran Sekarang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </x-button>
                </div>
            </div>
        </div>
    </section>

@endsection