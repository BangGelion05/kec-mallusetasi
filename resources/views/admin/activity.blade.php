@extends('layouts.admin')

@section('title', 'Pusat Aktivitas')
@section('page_title', 'Pusat Aktivitas')
@section('page_subtitle', 'Pusat Aktivitas')

@section('content')
<div class="space-y-8" x-data="{ exportModal: false }">

    <!-- Banner Top Sesuai Mockup 2 -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-chart-line text-xs"></i>
                    <span>LOG PELAYANAN & INFORMASI PUBLIK</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Pusat Aktivitas Instansi
                </h2>
                <p class="text-slate-500 text-sm max-w-xl font-normal leading-relaxed">
                    Informasi operasional kantor, kepemimpinan, dan aktivitas pelayanan publik Kecamatan Mallusetasi secara langsung.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-3 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>28 Oktober 2026</span>
                </div>
                <button 
                    type="button" 
                    @click="exportModal = true"
                    class="px-5 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all"
                >
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Ekspor data warga</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3 Stat Cards Menggunakan Partial Stat-Card -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Konten diterbitkan',
            'value' => '06',
            'subtitle' => 'Bagian tampil di website',
            'icon' => 'fa-solid fa-newspaper',
            'color' => 'blue',
            'link' => route('admin.news.index')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Perlu diperbarui',
            'value' => '02',
            'subtitle' => 'Informasi perlu ditinjau',
            'icon' => 'fa-solid fa-clock-rotate-left',
            'color' => 'amber',
            'badge' => 'Perlu Ditinjau',
            'link' => route('admin.profile.edit')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Terakhir diperbarui',
            'value' => '28 Okt',
            'subtitle' => 'Tingkat kelengkapan profil',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'trend' => '82% Selesai',
            'trendUp' => true,
            'link' => route('admin.profile.edit')
        ])
    </div>

    <!-- Dua Card Konten Sesuai Screenshot 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Card Informasi Instansi -->
        <div class="lg:col-span-7 bg-white rounded-[32px] border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5" data-aos="fade-right">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Informasi Instansi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Tampil pada halaman Profil Kecamatan Mallusetasi.</p>
            </div>

            <div class="space-y-4">
                <div class="p-5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-2">
                    <div class="text-xs font-bold text-slate-800">Wilayah Administratif</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Terdiri atas 3 Kelurahan (Palanro, Mallawa, Bojo) dan 5 Desa (Kupa, Cilellang, Manuba, Nepo, dll).
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-2">
                    <div class="text-xs font-bold text-slate-800">Visi & Misi Kecamatan</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Mewujudkan pelayanan prima, transparan, dan terintegrasi digital untuk seluruh masyarakat Mallusetasi.
                    </p>
                </div>
            </div>
        </div>

        <!-- Card Publikasi Profil -->
        <div class="lg:col-span-5 bg-white rounded-[32px] border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5" data-aos="fade-left">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Publikasi Profil</h3>
                <p class="text-xs text-slate-500 mt-0.5">Atur informasi yang dapat dilihat masyarakat.</p>
            </div>

            <div class="p-5 rounded-2xl border border-slate-200/80 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800">Status Publikasi</span>
                    @include('admin.partials.badge', ['status' => 'aktif', 'text' => 'Aktif'])
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Halaman profil kecamatan dapat diakses langsung oleh masyarakat melalui portal publik.
                </p>
                <a href="{{ route('admin.profile.edit') }}" class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs text-center block transition-all">
                    Kelola Informasi Profil
                </a>
            </div>
        </div>

    </div>

</div>
@endsection

