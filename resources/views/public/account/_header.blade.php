{{-- Banner Atas Pengaturan Akun Sesuai Mockup --}}
<div class="relative bg-[#0B2247] rounded-3xl overflow-hidden p-8 sm:p-12 text-white shadow-xl mb-10" data-aos="fade-down" data-aos-duration="700">
    {{-- Lingkaran Dekoratif Latar Belakang --}}
    <div class="absolute -top-16 -right-20 w-80 h-80 rounded-full bg-[#163D73]/60 pointer-events-none"></div>
    <div class="absolute -bottom-20 -left-16 w-96 h-96 rounded-full bg-[#122E57]/80 pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-start md:justify-between gap-6">
        <div>
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-sky-400 mb-3">
                <a href="{{ route('home') }}" class="hover:text-sky-300 transition-colors">BERANDA</a>
                <span class="text-slate-400">/</span>
                <span>AKUN SAYA</span>
            </div>

            {{-- Title & Subtitle --}}
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight">
                {{ $title ?? 'Pengaturan Akun' }}
            </h1>
            <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-xl font-normal leading-relaxed">
                {{ $subtitle ?? 'Kelola informasi identitas, keamanan, dan preferensi layanan digital Anda.' }}
            </p>
        </div>

        {{-- Tombol Kanan Atas: Pusat Pengaturan Akun --}}
        <div class="shrink-0">
            <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-xs uppercase tracking-wider shadow-md hover:bg-blue-700 transition-all">
                <i class="fa-solid fa-sliders text-xs"></i>
                PUSAT PENGATURAN AKUN
            </span>
        </div>
    </div>

    {{-- Avatar Badge Pengguna di Bawah Banner Sesuai Mockup 1:1 --}}
    <div class="relative z-10 mt-8 pt-6 border-t border-white/10 flex items-center gap-3.5">
        @if (!empty($user->foto))
            <img src="{{ $user->foto }}" alt="{{ $user->nama ?? 'Pengguna' }}" class="w-12 h-12 rounded-full object-cover shrink-0 shadow-sm border-2 border-white/30">
        @else
            <div class="w-12 h-12 rounded-full bg-white text-[#0B2247] font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">
                {{ $user->initials ?? 'WM' }}
            </div>
        @endif
        <div>
            <div class="text-sm font-bold text-white leading-tight">
                {{ $user->nama ?? 'Akun Masyarakat' }}
            </div>
            <div class="text-xs text-slate-300 mt-0.5 flex items-center gap-1.5">
                <span>{{ $user->email ?? 'Layanan digital Kecamatan Mallusetasi' }}</span>
                @if (!empty($user->status_verifikasi))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $user->status_verifikasi === 'Terverifikasi' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                        {{ $user->status_verifikasi }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Sub-header Bagian Pengelolaan Akun --}}
<div class="mb-8" data-aos="fade-up" data-aos-duration="600">
    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1.5">
        PENGELOLAAN AKUN
    </div>
    <h2 class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tracking-tight">
        Informasi dan Keamanan Akun
    </h2>
    <p class="text-slate-500 text-sm mt-1 leading-relaxed">
        Perbarui informasi akun dan sesuaikan pengaturan sesuai kebutuhan Anda.
    </p>
</div>

