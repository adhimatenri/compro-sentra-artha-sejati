@extends('layouts.app')

@section('title', 'Tentang Kami — CV Sentra Artha Sejati')
@section('meta_description', 'Mengenal profil, sejarah berdirinya CV Sentra Artha Sejati (2026), Visi & Misi, nilai perusahaan, struktur tim, serta kesiapan legalitas pengadaan B2B.')

@section('content')

    {{-- 1. PROFIL LENGKAP & SEJARAH SINGKAT PERUSAHAAN --}}
    <section class="py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                {{-- Kolom Kiri: Narasi Sejarah & Latar Belakang --}}
                <div class="lg:col-span-7 space-y-5">
                    <x-section-header
                        align="justify"
                        eyebrow="Latar Belakang & Perjalanan"
                        title="Hadir Menjawab Kebutuhan Pengadaan B2B Modern"
                        class="mb-4"
                    />

                    @foreach ($about['history'] as $paragraph)
                        <p class="text-base text-slate-600 leading-relaxed">
                            {{ $paragraph }}
                        </p>
                    @endforeach

                    {{-- Highlight Info Ringkas --}}
                    <div class="pt-4 grid grid-cols-3 gap-4 border-t border-slate-200">
                        <div>
                            <p class="text-2xl font-extrabold text-brand-navy">2026</p>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Tahun Berdiri</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-brand-navy">B2B</p>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Fokus Kemitraan</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-brand-gold">100%</p>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Komitmen SLA</p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Foto Operasional / Kolaborasi Tim --}}
                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-md bg-slate-100 aspect-[4/3]">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&fm=webp&w=800&q=80"
                             alt="Tim manajemen dan operasional CV Sentra Artha Sejati"
                             loading="lazy"
                             width="800"
                             height="600"
                             class="w-full h-full object-cover">

                        <div class="absolute bottom-4 left-4 right-4 bg-brand-navy/95 text-white px-4 py-3 rounded-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-brand-gold">Standar Kerja Profesional</p>
                            <p class="text-xs text-slate-200 mt-0.5">Terstruktur mulai dari proses RFQ hingga serah terima dokumen BAST.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 2. VISI & MISI PERUSAHAAN --}}
    <section class="py-16 lg:py-20 bg-slate-50 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Arah & Tujuan"
                title="Visi & Misi Perusahaan"
                subtitle="Landasan komitmen kami dalam memberikan pelayanan terbaik bagi setiap mitra kerja sama."
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

                {{-- Kartu Visi (Navy Card) --}}
                <div class="lg:col-span-5 bg-brand-navy text-white rounded-2xl p-8 sm:p-10 flex flex-col justify-between shadow-sm">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-brand-gold/20 text-brand-gold flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-gold">
                            Visi Kami
                        </span>
                        <h3 class="text-2xl font-extrabold mt-2 leading-snug">
                            Menjadi Mitra Pengadaan Terpercaya
                        </h3>
                        <p class="mt-4 text-base text-slate-200 leading-relaxed">
                            "{{ $about['vision'] }}"
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/15 text-xs text-slate-300">
                        CV Sentra Artha Sejati — Est. 2026
                    </div>
                </div>

                {{-- Kartu Misi (White Card) --}}
                <div class="lg:col-span-7 bg-white rounded-2xl p-8 sm:p-10 border border-slate-200 shadow-xs">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-gold">
                        Misi Kami
                    </span>
                    <h3 class="text-2xl font-extrabold text-brand-navy mt-2">
                        Langkah Nyata Mewujudkan Keunggulan Layanan
                    </h3>

                    <ul class="mt-6 space-y-4">
                        @foreach ($about['missions'] as $index => $mission)
                            <li class="flex items-start gap-3.5">
                                <span class="w-6 h-6 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-sm sm:text-base text-slate-700 leading-relaxed">
                                    {{ $mission }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- 3. NILAI PERUSAHAAN (CORE VALUES) --}}
    <section class="py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Budaya Kerja"
                title="Nilai-Nilai Utama Perusahaan"
                subtitle="Prinsip dasar yang menjadi pedoman setiap anggota tim kami dalam melayani klien dan mitra bisnis."
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($about['coreValues'] as $value)
                    <div class="p-6 rounded-xl border border-slate-200 bg-white hover:border-brand-gold/60 hover:shadow-sm transition">
                        <div class="w-10 h-10 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-extrabold text-brand-navy mb-2">
                            {{ $value['title'] }}
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $value['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. STRUKTUR TIM & DIVISI OPERASIONAL --}}
    <section class="py-16 lg:py-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Organisasi & SDM"
                title="Struktur Tim Operasional"
                subtitle="Pembagian peran yang jelas untuk memastikan setiap tahapan pengadaan berjalan cepat, akurat, dan terdokumentasi."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($about['teamStructure'] as $team)
                    <div class="bg-white p-6 sm:p-7 rounded-xl border border-slate-200 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-brand-navy text-white flex items-center justify-center shrink-0 font-extrabold text-sm">
                            {{ strtoupper(substr($team['role'], 0, 2)) }}
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-brand-gold">
                                {{ $team['division'] }}
                            </span>
                            <h3 class="text-lg font-extrabold text-brand-navy mt-0.5">
                                {{ $team['role'] }}
                            </h3>
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                {{ $team['focus'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. KESIAPAN LEGALITAS VENDOR (AVL) & CTA --}}
    <section class="py-16 lg:py-20 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Kepatuhan & Administrasi B2B"
                title="Legalitas &amp; Kesiapan Registrasi Vendor"
                subtitle="Kami melengkapi seluruh persyaratan legalitas badan usaha untuk memudahkan proses verifikasi vendor (Approved Vendor List) di perusahaan Anda."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                @foreach ($about['legalDocuments'] as $doc)
                    <div class="p-6 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 text-[11px] font-bold uppercase">
                                {{ $doc['status'] }}
                            </span>
                            <svg class="w-5 h-5 text-brand-navy" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-extrabold text-brand-navy">
                            {{ $doc['name'] }}
                        </h3>
                        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                            {{ $doc['detail'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Bottom CTA Banner --}}
            <div class="bg-brand-navy rounded-2xl px-6 py-10 sm:px-12 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white">
                        Membutuhkan Salinan Dokumen Legalitas untuk Pendaftaran Vendor?
                    </h2>
                    <p class="text-sm text-slate-300 mt-1.5">
                        Hubungi tim administrasi kami untuk mendapatkan paket <span class="italic">Company Profile</span> dan kelengkapan dokumen registrasi vendor resmi.
                    </p>
                </div>
                <div class="shrink-0">
                    <x-button href="{{ url('/contact') }}" variant="primary" size="lg">
                        Minta Dokumen Vendor
                    </x-button>
                </div>
            </div>
        </div>
    </section>

@endsection