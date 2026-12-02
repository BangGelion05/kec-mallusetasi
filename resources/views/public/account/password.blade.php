@extends('layouts.public')

@section('title', 'Ubah Kata Sandi - Pengaturan Akun')
@section('meta_description', 'Perbarui kata sandi akun warga Anda secara berkala untuk menjaga keamanan akses layanan digital Kecamatan Mallusetasi.')
@section('meta_keywords', 'Ubah Kata Sandi, Keamanan Akun Warga, Layanan Digital Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Ubah Kata Sandi',
        'subtitle' => 'Perbarui kata sandi secara berkala untuk melindungi keamanan akun Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Form Ubah Sandi --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Ubah Kata Sandi
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Buat kata sandi baru yang kuat dan unik agar akun layanan digital Anda tetap aman.
                    </p>
                </div>

                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Kata sandi berhasil diperbarui (Mode Pratinjau FE).');" class="space-y-6" x-data="{ showOld: false, showNew: false, showConf: false }">
                    @csrf

                    {{-- Kata Sandi Saat Ini --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            Kata Sandi Saat Ini
                        </label>
                        <div class="relative w-full">
                            <input 
                                :type="showOld ? 'text' : 'password'" 
                                name="current_password" 
                                required
                                placeholder="Masukkan kata sandi lama" 
                                class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            >
                            <button 
                                type="button" 
                                @click="showOld = !showOld" 
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                            >
                                <i class="fa-regular text-sm" :class="showOld ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Kata Sandi Baru --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            Kata Sandi Baru
                        </label>
                        <div class="relative w-full">
                            <input 
                                :type="showNew ? 'text' : 'password'" 
                                name="new_password" 
                                required
                                placeholder="Minimal 8 karakter unik" 
                                class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            >
                            <button 
                                type="button" 
                                @click="showNew = !showNew" 
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                            >
                                <i class="fa-regular text-sm" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Konfirmasi Kata Sandi Baru --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <div class="relative w-full">
                            <input 
                                :type="showConf ? 'text' : 'password'" 
                                name="new_password_confirmation" 
                                required
                                placeholder="Ulangi kata sandi baru" 
                                class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            >
                            <button 
                                type="button" 
                                @click="showConf = !showConf" 
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                            >
                                <i class="fa-regular text-sm" :class="showConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Petunjuk Sandi Kuat --}}
                    <div class="p-4 sm:p-5 rounded-2xl bg-[#F8FAFD] border border-blue-100 w-full space-y-2">
                        <div class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-halved text-blue-600"></i>
                            <span>Ketentuan Kata Sandi yang Baik:</span>
                        </div>
                        <ul class="text-xs text-slate-600 space-y-1 list-disc list-inside pl-1">
                            <li>Gunakan minimal 8 karakter.</li>
                            <li>Campurkan huruf besar (A-Z) dan huruf kecil (a-z).</li>
                            <li>Sertakan setidaknya satu angka (0-9) dan simbol karakter khusus (@, #, $, dll).</li>
                        </ul>
                    </div>

                    {{-- Tombol Simpan Pengaturan --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                            Lupa kata sandi lama?
                        </a>
                        <button 
                            type="submit" 
                            class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all"
                        >
                            Simpan Kata Sandi
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>
@endsection

