@extends('layouts.public')

@section('title', 'Notifikasi - Pengaturan Akun')
@section('meta_description', 'Atur preferensi pemberitahuan status surat dan pengaduan melalui WhatsApp dan portal Kecamatan Mallusetasi.')
@section('meta_keywords', 'Pengaturan Notifikasi, Pemberitahuan Surat Online, Notifikasi Pengaduan Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Notifikasi',
        'subtitle' => 'Atur pemberitahuan layanan sesuai kebutuhan Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Notifikasi Sesuai Mockup --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Notifikasi
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Atur pemberitahuan layanan sesuai kebutuhan Anda.
                    </p>
                </div>

                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Pengaturan notifikasi berhasil disimpan (Mode Pratinjau FE).');" 
                      x-data="{
                          statusSurat: true,
                          statusPengaduan: true,
                          infoLayanan: true,
                          notifEmail: false,
                          notifWa: false
                      }" 
                      class="space-y-6">
                    @csrf

                    {{-- Item 1: Status Pengajuan Surat --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Status Pengajuan Surat
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Terima pembaruan saat permohonan surat diproses.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="statusSurat = !statusSurat" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="statusSurat ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="statusSurat ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 2: Status Pengaduan --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Status Pengaduan
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Dapatkan informasi perkembangan tindak lanjut laporan.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="statusPengaduan = !statusPengaduan" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="statusPengaduan ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="statusPengaduan ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 3: Informasi Layanan --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Informasi Layanan
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pengumuman dan informasi layanan kecamatan.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="infoLayanan = !infoLayanan" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="infoLayanan ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="infoLayanan ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 4: Notifikasi Email --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Notifikasi Email
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Terima pemberitahuan melalui email terdaftar.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="notifEmail = !notifEmail" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="notifEmail ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="notifEmail ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 5: Notifikasi WhatsApp --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Notifikasi WhatsApp
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Terima informasi melalui nomor WhatsApp akun.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="notifWa = !notifWa" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="notifWa ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="notifWa ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Tombol Simpan Pengaturan --}}
                    <div class="flex justify-end pt-4">
                        <button 
                            type="submit" 
                            class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all"
                        >
                            Simpan Pengaturan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>
@endsection

