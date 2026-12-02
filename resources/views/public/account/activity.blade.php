@extends('layouts.public')

@section('title', 'Riwayat Aktivitas - Pengaturan Akun')
@section('meta_description', 'Pantau catatan riwayat aktivitas masuk dan penggunaan akun Anda di layanan digital Kecamatan Mallusetasi.')
@section('meta_keywords', 'Riwayat Aktivitas Akun, Log Akses Warga, Portal Kecamatan Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas Sesuai Mockup --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Riwayat Aktivitas',
        'subtitle' => 'Tinjau aktivitas dan keamanan akses akun Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Riwayat Aktivitas 1:1 Sesuai Mockup Asli --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-10 shadow-xs space-y-6">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1.5">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Riwayat Aktivitas
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Tinjau aktivitas dan keamanan akses akun Anda.
                    </p>
                </div>

                {{-- Daftar Item Aktivitas 1:1 Sesuai Mockup --}}
                <div class="space-y-4">
                    
                    {{-- 1. Masuk ke akun --}}
                    <div class="border border-slate-200/80 rounded-2xl p-5 bg-white hover:border-blue-200 hover:bg-[#FBFDFF] transition-all flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-arrow-right-to-bracket text-base"></i>
                        </div>
                        <div>
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">
                                Masuk ke akun
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Aktivitas autentikasi akun
                            </p>
                        </div>
                    </div>

                    {{-- 2. Perubahan profil --}}
                    <div class="border border-slate-200/80 rounded-2xl p-5 bg-white hover:border-blue-200 hover:bg-[#FBFDFF] transition-all flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-pen text-base"></i>
                        </div>
                        <div>
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">
                                Perubahan profil
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Pembaruan informasi pribadi
                            </p>
                        </div>
                    </div>

                    {{-- 3. Perubahan kata sandi --}}
                    <div class="border border-slate-200/80 rounded-2xl p-5 bg-white hover:border-blue-200 hover:bg-[#FBFDFF] transition-all flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-key text-base"></i>
                        </div>
                        <div>
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">
                                Perubahan kata sandi
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Pembaruan kredensial keamanan
                            </p>
                        </div>
                    </div>

                    {{-- 4. Unggah dokumen KTP --}}
                    <div class="border border-slate-200/80 rounded-2xl p-5 bg-white hover:border-blue-200 hover:bg-[#FBFDFF] transition-all flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-id-card text-base"></i>
                        </div>
                        <div>
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">
                                Unggah dokumen KTP
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Aktivitas pengelolaan identitas
                            </p>
                        </div>
                    </div>

                    {{-- 5. Pengaturan notifikasi --}}
                    <div class="border border-slate-200/80 rounded-2xl p-5 bg-white hover:border-blue-200 hover:bg-[#FBFDFF] transition-all flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-bell text-base"></i>
                        </div>
                        <div>
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">
                                Pengaturan notifikasi
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Perubahan preferensi pemberitahuan
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>
@endsection
