@extends('layouts.admin')

@section('title', 'Media & Galeri')
@section('page_title', 'Media & Galeri')
@section('page_subtitle', 'Galeri')

@section('content')
<div class="space-y-6" data-aos="fade-up">

    <!-- Card Navigasi Hero Slider Beranda -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-[28px] p-6 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border border-white/10">
        <div class="space-y-2 relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/30 text-sky-200 text-xs font-bold uppercase tracking-wider backdrop-blur-md">
                <i class="fa-solid fa-panorama"></i>
                <span>HERO BANNER UTAMA</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-white">Kelola Foto Hero Slider & Kantor Camat</h3>
            <p class="text-xs sm:text-sm text-blue-100 max-w-xl">
                Ubah foto latar belakang kantor camat, judul, teks sambutan, dan tombol aksi yang tampil pada section hero beranda publik.
            </p>
        </div>
        <a href="{{ route('admin.hero.index') }}" class="relative z-10 px-6 py-3 rounded-2xl bg-white hover:bg-sky-50 text-blue-900 font-extrabold text-xs shadow-lg transition-all flex items-center gap-2 shrink-0">
            <span>Buka Pengaturan Hero Slider</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-6 mb-8">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                    KONTEN MULTIMEDIA
                </div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Media & Galeri Kegiatan</h3>
                <p class="text-xs text-slate-500 mt-1">Dokumentasi foto dan publikasi kegiatan pemerintah Kecamatan Mallusetasi.</p>
            </div>
            <button type="button" onclick="alert('Unggah media baru (Mode Pratinjau FE).');" class="px-5 py-2.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs flex items-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                <span>Unggah Foto Baru</span>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="border border-slate-200/80 rounded-2xl overflow-hidden group hover:border-blue-300 transition-all">
                <div class="h-44 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=600&q=80" alt="Musrenbang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-4 space-y-1">
                    <div class="text-xs font-bold text-slate-900">Musrenbang Tingkat Kecamatan 2026</div>
                    <div class="text-[11px] text-slate-400">28 Oktober 2026 — 14 Foto</div>
                </div>
            </div>

            <div class="border border-slate-200/80 rounded-2xl overflow-hidden group hover:border-blue-300 transition-all">
                <div class="h-44 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=600&q=80" alt="Pelayanan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-4 space-y-1">
                    <div class="text-xs font-bold text-slate-900">Pelayanan Administrasi Terpadu</div>
                    <div class="text-[11px] text-slate-400">25 Oktober 2026 — 8 Foto</div>
                </div>
            </div>

            <div class="border border-slate-200/80 rounded-2xl overflow-hidden group hover:border-blue-300 transition-all">
                <div class="h-44 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=600&q=80" alt="Gotong Royong" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-4 space-y-1">
                    <div class="text-xs font-bold text-slate-900">Kerja Bakti Lingkungan Kelurahan</div>
                    <div class="text-[11px] text-slate-400">20 Oktober 2026 — 12 Foto</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

