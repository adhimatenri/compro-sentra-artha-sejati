@extends('layouts.app')

@section('title', 'Hubungi Kami & Permintaan Penawaran (RFQ) — CV Sentra Artha Sejati')
@section('meta_description', 'Hubungi CV Sentra Artha Sejati untuk pengajuan penawaran harga (RFQ), pendaftaran vendor, atau konsultasi pengadaan barang dan jasa B2B.')

@section('content')


    {{-- 1. INFORMASI KONTAK & FORMULIR RFQ --}}
    <section class="py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

                {{-- Kolom Kiri (5 Kolom): Kartu Informasi Kontak, Quick WhatsApp & Komitmen B2B --}}
                <div class="lg:col-span-5 space-y-6">
                    <div style="padding: 2rem"; class="bg-slate-50 rounded-2xl p-7 sm:p-8 border border-slate-200 space-y-6">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-gold">
                                Kantor & Operasional
                            </span>
                            <h2 class="text-xl font-extrabold text-brand-navy mt-1">
                                {{ $contact['companyName'] }}
                            </h2>
                        </div>

                        <ul class="space-y-5 text-sm">
                            {{-- Alamat --}}
                            <li class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-brand-navy text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">Alamat Kantor</p>
                                    <p class="text-slate-600 mt-0.5 leading-relaxed">{{ $contact['address'] }}</p>
                                </div>
                            </li>

                            {{-- Email --}}
                            <li class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-brand-navy text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">Email Resmi (RFQ & Vendor)</p>
                                    <a href="mailto:{{ $contact['email'] }}" class="text-brand-gold font-semibold hover:underline mt-0.5 inline-block break-all">
                                        {{ $contact['email'] }}
                                    </a>
                                </div>
                            </li>

                            {{-- Telepon / WhatsApp --}}
                            <li class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-brand-navy text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">Telepon &amp; WhatsApp Business</p>
                                    <p class="text-slate-600 mt-0.5">{{ $contact['phone'] }}</p>
                                </div>
                            </li>
                        </ul>

                        {{-- Direct WhatsApp Action Button (Fixed High-Contrast) --}}
                        <div class="pt-4 border-t border-slate-200">
                            <a href="https://wa.me/{{ $contact['whatsappNumber'] }}?text={{ urlencode($contact['whatsappMessage']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               style="background-color: #15803D;"
                               class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl hover:opacity-90 text-white font-bold text-sm transition shadow-sm">
                                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                                </svg>
                                Chat Langsung via WhatsApp B2B
                            </a>
                        </div>
                    </div>
                

                    {{-- Kartu Tambahan Penyeimbang: Standar Respons & Kelengkapan Dokumen --}}
                    <div class="bg-brand-navy text-white rounded-2xl p-6 sm:p-7 space-y-3 shadow-sm">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-brand-gold">
                            Standar Layanan Klien
                        </p>
                        <h3 class="text-lg font-extrabold leading-snug">
                            Estimasi Penawaran Resmi &lt; 24 Jam Kerja
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            Setiap permintaan RFQ akan diproses oleh tim sourcing kami lengkap dengan rincian harga transparan, estimasi waktu pengiriman (SLA), serta kesiapan dokumen registrasi vendor (Akta, NIB, NPWP).
                        </p>
                    </div>
                </div>

                {{-- Kolom Kanan (7 Kolom): Formulir Kontak / Request for Quotation (RFQ) --}}
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-2xl p-7 sm:p-10 border border-slate-200 shadow-sm">
                        <div class="mb-6">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-brand-gold">
                                Formulir Digital
                            </span>
                            <h2 class="text-2xl font-extrabold text-brand-navy mt-1">
                                Kirim Pesan atau Permintaan Penawaran (RFQ)
                            </h2>
                            <p class="text-sm text-slate-600 mt-1">
                                Kolom bertanda <span class="text-red-600 font-bold">*</span> wajib diisi untuk memudahkan tim kami menyusun estimasi yang akurat.
                            </p>
                        </div>

                        {{-- ALERT: PESAN SUKSES --}}
                        @if (session('success'))
                            <div role="alert" class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <div>
                                    <h3 class="text-sm font-bold text-emerald-900">Pengajuan Berhasil Terkirim</h3>
                                    <p class="text-sm text-emerald-800 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- ALERT: RINGKASAN ERROR VALIDASI --}}
                        @if ($errors->any())
                            <div role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3">
                                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                </svg>
                                <div>
                                    <h3 class="text-sm font-bold text-red-900">Mohon Periksa Kembali Isian Formulir</h3>
                                    <ul class="mt-1 list-disc list-inside text-xs text-red-800 space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-5" novalidate>
                            @csrf

                            {{-- Honeypot Anti-Spam (Tersembunyi dari pengguna manusia) --}}
                            <div class="hidden" aria-hidden="true">
                                <label for="website_url">Website</label>
                                <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                {{-- Field: Nama Lengkap --}}
                                <div>
                                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-brand-navy mb-2">
                                        Nama Lengkap <span class="text-red-600">*</span>
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ old('name') }}"
                                           placeholder="Contoh: Budi Santoso"
                                           required
                                           class="w-full px-4 py-3 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('name') ? 'border-red-500 focus:ring-red-200 bg-red-50/30' : 'border-slate-300 focus:border-brand-navy focus:ring-brand-navy/15' }}">
                                    @error('name')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Field: Nama Perusahaan (Opsional) --}}
                                <div>
                                    <label for="company" class="block text-xs font-bold uppercase tracking-wider text-brand-navy mb-2">
                                        Nama Perusahaan / Instansi
                                    </label>
                                    <input type="text"
                                           id="company"
                                           name="company"
                                           value="{{ old('company') }}"
                                           placeholder="Contoh: PT Maju Sejahtera"
                                           class="w-full px-4 py-3 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('company') ? 'border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-navy focus:ring-brand-navy/15' }}">
                                    @error('company')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Field: Email --}}
                            <div>
                                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-brand-navy mb-2">
                                    Alamat Email <span class="text-red-600">*</span>
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="nama@perusahaan.co.id"
                                       required
                                       class="w-full px-4 py-3 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('email') ? 'border-red-500 focus:ring-red-200 bg-red-50/30' : 'border-slate-300 focus:border-brand-navy focus:ring-brand-navy/15' }}">
                                @error('email')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Field: Subjek --}}
                            <div>
                                <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-brand-navy mb-2">
                                    Subjek / Kategori Kebutuhan <span class="text-red-600">*</span>
                                </label>
                                <input type="text"
                                       id="subject"
                                       name="subject"
                                       value="{{ old('subject', $defaultSubject) }}"
                                       placeholder="Contoh: Permintaan Penawaran Pengadaan Laptop & Printer"
                                       required
                                       class="w-full px-4 py-3 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('subject') ? 'border-red-500 focus:ring-red-200 bg-red-50/30' : 'border-slate-300 focus:border-brand-navy focus:ring-brand-navy/15' }}">
                                @error('subject')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Field: Pesan / Rincian RFQ --}}
                            <div>
                                <label for="message" class="block text-xs font-bold uppercase tracking-wider text-brand-navy mb-2">
                                    Rincian Kebutuhan / Pesan <span class="text-red-600">*</span>
                                </label>
                                <textarea id="message"
                                          name="message"
                                          rows="5"
                                          placeholder="Tuliskan daftar barang/jasa yang dibutuhkan, perkiraan jumlah (qty), spesifikasi teknis, serta target waktu pengiriman..."
                                          required
                                          class="w-full px-4 py-3 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('message') ? 'border-red-500 focus:ring-red-200 bg-red-50/30' : 'border-slate-300 focus:border-brand-navy focus:ring-brand-navy/15' }}">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-2">
                                <x-button type="submit" variant="primary" size="lg" class="w-full sm:w-auto justify-center">
                                    Kirim Permintaan Penawaran
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                    </svg>
                                </x-button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 2. ALUR PROSES PENGAJUAN PENAWARAN (RFQ) --}}
    <section class="pb-16 lg:pb-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-7 sm:p-10">
                <div class="max-w-2xl mb-8">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-brand-gold">
                        Tahapan Kerja Sama
                    </span>
                    <h2 class="text-2xl font-extrabold text-brand-navy mt-1">
                        Proses Permintaan Penawaran (RFQ)
                    </h2>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Kami memastikan setiap permintaan pengadaan ditangani secara terstruktur, transparan, dan tepat waktu.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Langkah 1 --}}
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-brand-navy text-white text-sm font-extrabold shrink-0">
                                01
                            </span>
                            <h3 class="text-base font-bold text-brand-navy leading-snug">
                                Kirim Rincian Kebutuhan
                            </h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Isi formulir di atas atau hubungi WhatsApp B2B dengan daftar barang/jasa, spesifikasi, serta jumlah yang dibutuhkan.
                        </p>
                    </div>

                    {{-- Langkah 2 --}}
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-brand-navy text-white text-sm font-extrabold shrink-0">
                                02
                            </span>
                            <h3 class="text-base font-bold text-brand-navy leading-snug">
                                Penawaran Resmi (&lt; 24 Jam)
                            </h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Tim kami menyiapkan surat penawaran harga resmi beserta estimasi ketersediaan stok dan jadwal pengiriman (SLA).
                        </p>
                    </div>

                    {{-- Langkah 3 --}}
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-brand-navy text-white text-sm font-extrabold shrink-0">
                                03
                            </span>
                            <h3 class="text-base font-bold text-brand-navy leading-snug">
                                PO &amp; Pengiriman Terjadwal
                            </h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah Purchase Order (PO) disetujui, pengadaan diproses dan dikirimkan lengkap dengan dokumen administrasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection