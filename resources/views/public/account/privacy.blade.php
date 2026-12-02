@extends('layouts.public')

@section('title', 'Privasi & Keamanan - Pengaturan Akun')
@section('meta_description', 'Kelola pengaturan privasi data kependudukan dan keamanan sesi akun pada portal Kecamatan Mallusetasi.')
@section('meta_keywords', 'Privasi Data Warga, Keamanan Akun Portal Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Privasi & Keamanan',
        'subtitle' => 'Pantau pengaturan privasi dan perlindungan akun.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Privasi & Keamanan Sesuai Mockup --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Privasi & Keamanan
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Pantau pengaturan privasi dan perlindungan akun.
                    </p>
                </div>

                <div class="space-y-4">
                    
                    {{-- 1. Privasi Data Pribadi --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Privasi Data Pribadi
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Kelola akses dan penggunaan informasi identitas akun.
                                </p>
                            </div>
                            <button type="button" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                                Kelola
                            </button>
                        </div>
                    </div>

                    {{-- 2. Verifikasi Identitas --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Verifikasi Identitas
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Periksa informasi verifikasi KTP yang tersimpan.
                                </p>
                            </div>
                            <a href="{{ route('account.identity') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                                Periksa
                            </a>
                        </div>
                    </div>

                    {{-- 3. Perangkat Terhubung --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Perangkat Terhubung
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Lihat sesi masuk yang masih aktif.
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/60 shrink-0">
                                <i class="fa-solid fa-circle-check text-[11px] text-emerald-500"></i>
                                1 Sesi Aktif
                            </span>
                        </div>
                    </div>

                    {{-- 4. Keluar dari Semua Perangkat --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-rose-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Keluar dari Semua Perangkat
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Akhiri sesi aktif pada perangkat lain.
                                </p>
                            </div>
                            <button type="button" onclick="alert('Sesi lain telah dinonaktifkan (Mode Pratinjau FE).');" class="text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline shrink-0">
                                Keluar Sesi Lain
                            </button>
                        </div>
                    </div>

                    {{-- 5. Keamanan Akun --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Keamanan Akun
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Perbarui kata sandi dan lindungi akses akun.
                                </p>
                            </div>
                            <a href="{{ route('account.password') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                                Ubah Sandi
                            </a>
                        </div>
                    </div>

                </div>

                {{-- Tombol Simpan Pengaturan Sesuai Mockup --}}
                <div class="flex justify-end pt-8">
                    <button 
                        type="button" 
                        onclick="alert('Pengaturan privasi & keamanan berhasil disimpan (Mode Pratinjau FE).');"
                        class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all"
                    >
                        Simpan Pengaturan
                    </button>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

