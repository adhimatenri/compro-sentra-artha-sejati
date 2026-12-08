<footer class="bg-white border-t border-slate-200 text-slate-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Kolom 1: Identitas Perusahaan --}}
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white font-extrabold text-base">
                        SA
                    </div>
                    <div>
                        <p class="text-brand-navy font-extrabold text-base leading-tight uppercase">
                            CV Sentra Artha Sejati
                        </p>
                        <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">
                            Est. 2026
                        </p>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-600">
                    Mitra pengadaan barang dan jasa (<span class="italic">general supplier</span>) B2B yang mengutamakan ketepatan spesifikasi, kepatuhan legalitas, dan efisiensi rantai pasok perusahaan Anda.
                </p>
            </div>

            {{-- Kolom 2: Navigasi Cepat --}}
            <div>
                <h3 class="text-xs font-bold text-brand-navy uppercase tracking-wider mb-4">
                    Navigasi Utama
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-brand-gold transition">Home</a></li>
                    <li><a href="{{ url('/about') }}" class="hover:text-brand-gold transition">Tentang Kami (About Us)</a></li>
                    <li><a href="{{ url('/services') }}" class="hover:text-brand-gold transition">Layanan Pengadaan</a></li>
                    <li><a href="{{ url('/contact') }}" class="hover:text-brand-gold transition">Hubungi Kami &amp; RFQ</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Kategori Layanan --}}
            <div>
                <h3 class="text-xs font-bold text-brand-navy uppercase tracking-wider mb-4">
                    Lingkup Pengadaan
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ url('/services#barang') }}" class="hover:text-brand-gold transition">Perangkat IT &amp; Elektronik</a></li>
                    <li><a href="{{ url('/services#barang') }}" class="hover:text-brand-gold transition">Perlengkapan Kantor &amp; ATK</a></li>
                    <li><a href="{{ url('/services#barang') }}" class="hover:text-brand-gold transition">Kebutuhan Industrial &amp; K3</a></li>
                    <li><a href="{{ url('/services#jasa') }}" class="hover:text-brand-gold transition">Pemeliharaan &amp; Jasa Teknis</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak & Jam Operasional --}}
            <div>
                <h3 class="text-xs font-bold text-brand-navy uppercase tracking-wider mb-4">
                    Kontak Resmi
                </h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-brand-gold shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <span>info@sentraarthasejati.co.id</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-brand-gold shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                        <span>+62 812-0000-2026</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-brand-gold shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Senin – Jumat: 08.00 – 17.00 WIB</span>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Bottom Copyright Bar --}}
        <div class="mt-12 pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} CV Sentra Artha Sejati. Seluruh Hak Cipta Dilindungi.</p>
            <p>Pengadaan Barang &amp; Jasa Terpercaya — Indonesia</p>
        </div>
    </div>
</footer>