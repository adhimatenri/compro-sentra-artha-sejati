@extends('layouts.app')

@section('title', 'CV Sentra Artha Sejati — Solusi Pengadaan Barang & Jasa B2B Terpercaya')
@section('meta_description', 'Mitra strategis pengadaan barang (general supplier) dan jasa B2B di Indonesia. Legalitas resmi, harga kompetitif, dan pengiriman tepat waktu.')

@section('content')

    {{-- 1. HERO SECTION --}}
    <section class="relative bg-white overflow-hidden border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-14 lg:pt-20 lg:pb-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                {{-- Kolom Kiri: Copywriting & Primary CTA --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200">
                        <span class="w-2 h-2 rounded-full bg-brand-gold"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-navy">
                            Mitra Pengadaan B2B Terpercaya
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-navy tracking-tight leading-[1.12] uppercase">
                        Solusi Pengadaan Barang &amp; Jasa
                        <span class="block text-brand-gold mt-1">Tepat Waktu &amp; Transparan</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        <strong>CV Sentra Artha Sejati</strong> mendukung kelancaran rantai pasok dan operasional perusahaan Anda melalui penyediaan perangkat kerja, perlengkapan industri, serta jasa teknis dengan standar kualitas terjamin.
                    </p>

                    {{-- CTA Buttons --}}
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <x-button href="{{ url('/contact') }}" variant="primary" size="lg">
                            Ajukan Penawaran (RFQ)
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </x-button>

                        <x-button href="{{ url('/services') }}" variant="outline" size="lg">
                            Eksplorasi Layanan
                        </x-button>
                    </div>
                </div>

                {{-- Kolom Kanan: Hero Visual WebP --}}
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-lg bg-slate-100 aspect-[4/3]">
                        <img src="{{ asset('images/home/hero-logistics.webp') }}"
                             alt="Operasional logistik dan pengadaan barang B2B CV Sentra Artha Sejati"
                             width="800"
                             height="600"
                             fetchpriority="high"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                             class="w-full h-full object-cover">

                        {{-- Fallback Visual jika file WebP belum diletakkan di public/images/home/ --}}
                        <div style="display: none;" class="w-full h-full flex-col items-center justify-center p-8 text-center bg-gradient-to-br from-slate-100 to-slate-200">
                            <div class="w-16 h-16 rounded-2xl bg-brand-navy text-white flex items-center justify-center mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                            </div>
                            <p class="font-bold text-brand-navy text-sm">CV Sentra Artha Sejati — Supply &amp; Procurement</p>
                            <p class="text-xs text-slate-500 mt-1">Letakkan aset <code>public/images/home/hero-logistics.webp</code></p>
                        </div>

                        {{-- Floating Credibility Badge --}}
                        <div class="absolute bottom-4 left-4 right-4 sm:right-auto bg-white/95 backdrop-blur-xs border border-slate-200 rounded-xl px-4 py-3 shadow-md flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-brand-navy uppercase">Terdaftar Resmi &amp; Siap AVL</p>
                                <p class="text-[11px] text-slate-600">Dokumen legalitas lengkap untuk administrasi vendor B2B</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4 Trust Badges Strip (Above the Fold) --}}
            <div class="mt-12 pt-8 border-t border-slate-200 grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-brand-navy">Legalitas Terverifikasi</p>
                        <p class="text-xs text-slate-500">Akta, NIB &amp; NPWP Resmi</p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-brand-navy">Respons Cepat &lt; 24 Jam</p>
                        <p class="text-xs text-slate-500">Estimasi Penawaran Akurat</p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-brand-navy">Pengiriman Terjadwal</p>
                        <p class="text-xs text-slate-500">Komitmen Ketepatan SLA</p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-brand-navy">Layanan Custom B2B</p>
                        <p class="text-xs text-slate-500">Disesuaikan Spesifikasi Klien</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. PREVIEW LAYANAN UTAMA --}}
    <section class="py-16 lg:py-20 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Lingkup Layanan Kami"
                title="Solusi Pengadaan Terpadu untuk Bisnis Anda"
                subtitle="Kami melayani pengadaan barang maupun jasa operasional dengan standar kualitas terkurasi untuk mendukung kelancaran setiap divisi perusahaan Anda."
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($services as $service)
                    <x-service-card
                        :title="$service['title']"
                        :description="$service['description']"
                        :image="$service['image']"
                        :href="url('/services' . $service['anchor'])"
                        cta-label="Detail Spesifikasi"
                    />
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <x-button href="{{ url('/services') }}" variant="outline" size="md">
                    Lihat Seluruh Kategori Layanan
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </x-button>
            </div>
        </div>
    </section>

    {{-- 3. RINGKASAN PROFIL PERUSAHAAN & KEUNGGULAN (VALUE PROPOSITION) --}}
    <section class="py-16 lg:py-20 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                {{-- Kolom Kiri: Profil & Checklist Keunggulan --}}
                <div class="lg:col-span-6 space-y-6">
                    <x-section-header
                        align="left"
                        eyebrow="Mengapa Memilih Kami"
                        title="Mitra Pengadaan B2B yang Dapat Anda Andalkan"
                        subtitle="Didirikan pada tahun 2026, CV Sentra Artha Sejati hadir menjawab tantangan pengadaan modern melalui proses yang akuntabel, responsif, dan berorientasi pada ketepatan spesifikasi."
                        class="mb-6"
                    />

                    <ul class="space-y-3.5">
                        @foreach ($valuePropositions as $point)
                            <li class="flex items-start gap-3">
                                <span class="w-5 h-5 rounded-full bg-brand-gold/15 text-brand-gold flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </span>
                                <span class="text-sm sm:text-base text-slate-700 leading-snug">{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="pt-3">
                        <x-button href="{{ url('/about') }}" variant="navy" size="md">
                            Pelajari Profil Perusahaan
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </x-button>
                    </div>
                </div>

                {{-- Kolom Kanan: Cakupan Wilayah & Foto Operasional --}}
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 bg-slate-50 p-5 rounded-2xl border border-slate-200">

                        {{-- Kartu Cakupan Wilayah --}}
                        <div class="sm:col-span-5 bg-white p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-brand-gold">
                                    Jangkauan Distribusi
                                </p>
                                <h3 class="text-lg font-extrabold text-brand-navy mt-1 leading-snug">
                                    Jabodetabek &amp; Nasional
                                </h3>
                                <ul class="mt-4 space-y-2">
                                    @foreach ($serviceAreas as $area)
                                        <li class="flex items-center gap-2 text-xs font-medium text-slate-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-brand-gold"></span>
                                            {{ $area }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-6 pt-3 border-t border-slate-100">
                                <p class="text-[11px] text-slate-500">
                                    Dukungan pengiriman terjadwal langsung ke kantor maupun gudang klien.
                                </p>
                            </div>
                        </div>

                        {{-- Foto Kantor / Fasilitas Operasional WebP --}}
                        <div class="sm:col-span-7 rounded-xl overflow-hidden border border-slate-200 bg-slate-200 min-h-[260px]">
                            <img src="{{ asset('images/home/office-facility.webp') }}"
                                 alt="Kantor operasional dan manajemen pengadaan CV Sentra Artha Sejati"
                                 loading="lazy"
                                 width="600"
                                 height="450"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                 class="w-full h-full object-cover">

                            <div style="display: none;" class="w-full h-full flex-col items-center justify-center p-6 text-center bg-slate-100">
                                <p class="text-xs font-bold text-brand-navy">Fasilitas &amp; Kantor Operasional</p>
                                <p class="text-[11px] text-slate-500 mt-1"><code>public/images/home/office-facility.webp</code></p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 4. PITA KOMITMEN OPERASIONAL (FULL-WIDTH NAVY STATS BAR) --}}
    <section class="bg-brand-navy py-12 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div class="space-y-1">
                    <p class="text-3xl sm:text-4xl font-extrabold text-brand-gold">100%</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-white">Kepatuhan Legalitas</p>
                    <p class="text-xs text-slate-300">Siap registrasi vendor korporat</p>
                </div>

                <div class="space-y-1">
                    <p class="text-3xl sm:text-4xl font-extrabold text-brand-gold">&lt; 24 Jam</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-white">Respons Penawaran</p>
                    <p class="text-xs text-slate-300">Estimasi harga cepat &amp; transparan</p>
                </div>

                <div class="space-y-1">
                    <p class="text-3xl sm:text-4xl font-extrabold text-brand-gold">2 Divisi</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-white">Barang &amp; Jasa</p>
                    <p class="text-xs text-slate-300">Solusi pengadaan satu pintu</p>
                </div>

                <div class="space-y-1">
                    <p class="text-3xl sm:text-4xl font-extrabold text-brand-gold">SLA</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-white">Jaminan Ketepatan</p>
                    <p class="text-xs text-slate-300">Kontrol kualitas sebelum serah terima</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. BOTTOM CTA BANNER --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-brand-navy rounded-2xl px-6 py-12 sm:px-12 sm:py-14 flex flex-col lg:flex-row items-center justify-between gap-8 shadow-lg">
                <div class="text-center lg:text-left max-w-2xl space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Siap Mengajukan Permintaan Penawaran (RFQ)?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Kirimkan daftar kebutuhan barang atau jasa perusahaan Anda. Tim kami akan segera menyusun proposal penawaran terbaik sesuai spesifikasi dan jadwal Anda.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-4 shrink-0">
                    <x-button href="{{ url('/contact') }}" variant="primary" size="lg">
                        Kirim Permintaan Penawaran
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </x-button>
                </div>
            </div>
        </div>
    </section>

@endsection