@extends('layouts.admin')

@section('title', 'Kelola Hero Slider Beranda')
@section('page_title', 'Hero Slider Beranda')
@section('page_subtitle', 'Pengaturan visual banner utama dan slide beranda')

@section('content')
<div class="space-y-6" data-aos="fade-up">

    <!-- Header Section -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-panorama"></i>
                    <span>KONTEN WEBSITE / BERANDA</span>
                </div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Hero Slider & Foto Banner</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-2xl">
                    Ubah foto kantor camat atau gambar latar belakang banner, sesuaikan judul, deskripsi, dan tombol aksi yang tampil pada section hero beranda website.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <button 
                    type="button" 
                    @click="showConfirmModal({
                        title: 'Kembalikan ke Pengaturan Default?',
                        message: 'Tindakan ini akan mengembalikan seluruh teks, judul, dan foto slide hero kecamatan ke pengaturan standar bawaan sistem.',
                        confirmText: 'Ya, Reset Default',
                        confirmType: 'warning',
                        formAction: '{{ route('admin.hero.reset') }}',
                        formMethod: 'POST'
                    })"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all flex items-center gap-2 cursor-pointer"
                >
                    <i class="fa-solid fa-rotate-left text-slate-400 text-xs"></i>
                    <span>Reset Default</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Hero Slider -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Slide',
            'value' => count($slides),
            'subtitle' => 'Slide banner aktif',
            'icon' => 'fa-solid fa-panorama',
            'color' => 'blue',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Rotasi Banner',
            'value' => ($rotationSpeed ?? ($profile->hero_rotation_speed ?? 6)) . ' Detik',
            'subtitle' => 'Auto Play (' . ($rotationSpeed ?? ($profile->hero_rotation_speed ?? 6)) . ' Detik)',
            'icon' => 'fa-solid fa-circle-play',
            'color' => 'emerald',
            'trend' => 'Auto Play',
            'trendUp' => true,
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Animasi Visual',
            'value' => 'Ken Burns',
            'subtitle' => 'Efek Ken Burns & Glass',
            'icon' => 'fa-solid fa-wand-magic-sparkles',
            'color' => 'purple',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Status Beranda',
            'value' => 'Live',
            'subtitle' => 'Tayang di website publik',
            'icon' => 'fa-solid fa-globe',
            'color' => 'amber',
            'badge' => 'Publik',
        ])
    </div>

    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs">
        <!-- Info Box Sinkronisasi -->
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/60 mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa-solid fa-sync text-xs"></i>
                </div>
                <div>
                    <div class="text-xs font-extrabold text-blue-900">Sinkronisasi Otomatis ke Hero Beranda</div>
                    <p class="text-[11px] text-blue-700 leading-relaxed mt-0.5">
                        Setiap foto yang Anda unggah di sini langsung menjadi background hero beranda dengan efek transisi slide halus (ken burns zoom) dan overlay glassmorphism transparan.
                    </p>
                </div>
            </div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-blue-200 text-blue-800 text-xs font-bold shadow-2xs shrink-0">
                <i class="fa-solid fa-images text-emerald-600 text-xs"></i>
                <span>{{ count($slides) }} Slide Aktif</span>
            </div>
        </div>

        <!-- Form Edit Slides -->
        <form 
            action="{{ route('admin.hero.update') }}" 
            method="POST" 
            enctype="multipart/form-data" 
            class="form-loading"
            data-loading-title="Menyimpan Slide Hero"
            data-loading-message="Sedang mengunggah foto dan memperbarui konfigurasi slide beranda..."
            x-data="{
                slides: {{ json_encode($slides) }},
                previewImages: {},
                previewMobileImages: {},
                removeSlide(index) {
                    if (this.slides.length <= 1) {
                        return;
                    }
                    showConfirmModal({
                        title: 'Hapus Slide Banner',
                        message: 'Apakah Anda yakin ingin menghapus slide ini dari rotasi hero beranda? Perubahan akan disimpan saat Anda menekan tombol Simpan Perubahan.',
                        confirmText: 'Ya, Hapus Slide',
                        confirmType: 'danger',
                        onConfirm: () => {
                            this.slides.splice(index, 1);
                        }
                    });
                },
                addSlide() {
                    this.slides.push({
                        image: 'images/hero/kantor-camat.jpg',
                        image_url: '{{ asset('images/hero/kantor-camat.jpg') }}',
                        image_mobile: '',
                        image_mobile_url: '',
                        kicker: 'KECAMATAN MALLUSETASI',
                        icon: 'fa-landmark-flag',
                        badge: 'Kantor Camat Mallusetasi',
                        title: 'Judul Slide Baru',
                        desc: 'Tuliskan deskripsi ringkas tentang informasi atau layanan yang ingin disorot pada slide ini.',
                        btnPrimaryText: 'Jelajahi Layanan →',
                        btnPrimaryUrl: '{{ route('services.index') }}',
                        btnSecondaryText: 'Profil Wilayah',
                        btnSecondaryUrl: '{{ route('profile') }}'
                    });
                },
                previewFile(event, index) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.previewImages[index] = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },
                previewMobileFile(event, index) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.previewMobileImages[index] = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }"
            class="space-y-8"
        >
            @csrf

            <!-- Box Pengaturan Waktu Rotasi Banner -->
            <div class="p-5 rounded-3xl bg-[#F8FAFD] border border-blue-200/80 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-600/10 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                        <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    </div>
                    <div>
                        <div class="text-xs font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <span>Durasi Pergantian Slide Otomatis (Auto-play Duration)</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Aktif di Beranda</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                            Pilih interval waktu jeda otomatis pergantian antar slide banner di hero beranda website publik.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 shrink-0 bg-white px-4 py-2 rounded-2xl border border-slate-200 shadow-2xs">
                    <label for="hero_rotation_speed" class="text-xs font-bold text-slate-700 whitespace-nowrap">
                        <i class="fa-regular fa-clock text-blue-600 mr-1"></i> Waktu Rotasi:
                    </label>
                    <select 
                        id="hero_rotation_speed" 
                        name="hero_rotation_speed" 
                        class="px-3 py-2 rounded-xl border border-blue-200 bg-[#F8FAFD] text-xs font-black text-blue-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer"
                    >
                        @foreach([3 => '3 Detik (Cepat)', 4 => '4 Detik', 5 => '5 Detik', 6 => '6 Detik (Standar)', 7 => '7 Detik', 8 => '8 Detik', 10 => '10 Detik (Santai)', 12 => '12 Detik', 15 => '15 Detik'] as $sec => $label)
                            <option value="{{ $sec }}" {{ (int) ($rotationSpeed ?? ($profile->hero_rotation_speed ?? 6)) === $sec ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Daftar Slide Cards -->
            <div class="space-y-6">
                <template x-for="(slide, index) in slides" :key="index">
                    <div class="border border-slate-200 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 bg-slate-50/50 hover:bg-white hover:border-blue-300 transition-all shadow-xs relative overflow-hidden">
                        
                        <!-- Header Kartu Slide -->
                        <div class="flex flex-wrap items-start justify-between gap-2.5 pb-4 mb-5 border-b border-slate-200">
                            <div class="flex items-start gap-3 min-w-0 flex-1">
                                <span class="w-8 h-8 rounded-xl bg-blue-600 text-white font-mono font-bold text-xs flex items-center justify-center shadow-xs shrink-0 mt-0.5">
                                    <span x-text="index + 1"></span>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-black text-slate-900 flex flex-wrap items-center gap-2">
                                        <span x-text="'Slide #' + (index + 1)"></span>
                                        <template x-if="index === 0">
                                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold">Slide Utama / Foto Kantor</span>
                                        </template>
                                    </div>
                                    <div class="text-[11px] text-slate-500 break-words mt-0.5" x-text="slide.kicker"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Konten & Foto Slide (Gambar di atas pada mobile, informasi di bawahnya) -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            
                            <!-- Kolom Foto Background Slide (Desktop & Mobile) (5 Kolom) -->
                            <div class="lg:col-span-5 space-y-3 min-w-0" x-data="{ photoTab: 'desktop' }">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-200">
                                    <label class="block text-xs font-black text-slate-800">Foto Latar Belakang</label>
                                    
                                    <!-- Tab Switcher Desktop vs Mobile -->
                                    <div class="inline-flex p-1 rounded-xl bg-slate-200/80 text-[11px] font-bold">
                                        <button 
                                            type="button" 
                                            @click="photoTab = 'desktop'"
                                            :class="photoTab === 'desktop' ? 'bg-white text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 cursor-pointer"
                                        >
                                            <i class="fa-solid fa-desktop text-[10px]"></i>
                                            <span>Desktop</span>
                                        </button>
                                        <button 
                                            type="button" 
                                            @click="photoTab = 'mobile'"
                                            :class="photoTab === 'mobile' ? 'bg-white text-blue-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 cursor-pointer"
                                        >
                                            <i class="fa-solid fa-mobile-screen text-[10px]"></i>
                                            <span>Mobile</span>
                                            <template x-if="slide.image_mobile">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            </template>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- ============================ -->
                                <!-- TAB FOTO DESKTOP (16:9)      -->
                                <!-- ============================ -->
                                <div x-show="photoTab === 'desktop'" class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-extrabold text-blue-700 flex items-center gap-1.5">
                                            <i class="fa-solid fa-desktop text-xs"></i> Mode Desktop / Laptop
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-semibold">Rasio 16:9 Lanskap</span>
                                    </div>

                                    <!-- Preview Thumbnail Foto Desktop (Rasio Konsisten 16:9) -->
                                    <div class="relative w-full aspect-video rounded-2xl overflow-hidden border border-slate-300 bg-slate-900 shadow-inner group">
                                        <img 
                                            :src="previewImages[index] || slide.image_url || '{{ asset('images/hero/kantor-camat.jpg') }}'" 
                                            alt="Slide Thumbnail Desktop" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent flex flex-col justify-end p-2.5">
                                            <span class="text-[10px] text-white/90 font-mono truncate" x-text="slide.image"></span>
                                        </div>
                                    </div>

                                    <!-- Input Unggah Foto Desktop -->
                                    <div>
                                        <input 
                                            type="file" 
                                            :name="'slides[' + index + '][image_file]'" 
                                            :id="'file_input_' + index" 
                                            accept="image/jpeg,image/png,image/jpg,image/webp"
                                            @change="previewFile($event, index)"
                                            class="hidden"
                                        >
                                        <label 
                                            :for="'file_input_' + index" 
                                            class="w-full min-h-[42px] py-2.5 px-3 rounded-xl border border-blue-300 bg-blue-50/70 hover:bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center gap-2 cursor-pointer transition-all"
                                        >
                                            <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                                            <span>Unggah Foto Desktop (16:9)</span>
                                        </label>
                                        <p class="text-[10px] text-slate-400 mt-1">Rekomendasi: 1920×1080 px (Maks 5MB, JPG/PNG/WEBP).</p>
                                    </div>

                                    <!-- Hidden input untuk path gambar desktop saat ini -->
                                    <input type="hidden" :name="'slides[' + index + '][image]'" :value="slide.image">
                                </div>

                                <!-- ============================ -->
                                <!-- TAB FOTO MOBILE (9:16)       -->
                                <!-- ============================ -->
                                <div x-show="photoTab === 'mobile'" class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-extrabold text-indigo-700 flex items-center gap-1.5">
                                            <i class="fa-solid fa-mobile-screen text-xs"></i> Mode Layar Ponsel / HP
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-semibold">Rasio 9:16 Potret</span>
                                    </div>

                                    <!-- Preview Thumbnail Foto Mobile (Rasio Konsisten 16:9 agar seragam) -->
                                    <div class="relative w-full aspect-video rounded-2xl overflow-hidden border border-indigo-200 bg-slate-900 shadow-inner group flex items-center justify-center">
                                        <img 
                                            :src="previewMobileImages[index] || slide.image_mobile_url || previewImages[index] || slide.image_url || '{{ asset('images/hero/kantor-camat.jpg') }}'" 
                                            alt="Slide Thumbnail Mobile" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent flex flex-col justify-end p-2.5">
                                            <span class="text-[10px] text-white/90 font-mono truncate" x-text="slide.image_mobile || '(Menggunakan foto desktop yang disesuaikan)'"></span>
                                        </div>
                                    </div>

                                    <!-- Input Unggah Foto Mobile -->
                                    <div>
                                        <input 
                                            type="file" 
                                            :name="'slides[' + index + '][image_mobile_file]'" 
                                            :id="'file_mobile_input_' + index" 
                                            accept="image/jpeg,image/png,image/jpg,image/webp"
                                            @change="previewMobileFile($event, index)"
                                            class="hidden"
                                        >
                                        <label 
                                            :for="'file_mobile_input_' + index" 
                                            class="w-full min-h-[42px] py-2.5 px-3 rounded-xl border border-indigo-300 bg-indigo-50/70 hover:bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center justify-center gap-2 cursor-pointer transition-all"
                                        >
                                            <i class="fa-solid fa-mobile-screen-button text-xs"></i>
                                            <span>Unggah Foto Khusus Mobile</span>
                                        </label>
                                        <p class="text-[10px] text-slate-500 mt-1 leading-relaxed">
                                            <strong>Opsional:</strong> Jika tidak diisi, beranda mobile otomatis memakai foto desktop dengan framing responsif.
                                        </p>
                                    </div>

                                    <!-- Hidden input untuk path gambar mobile saat ini -->
                                    <input type="hidden" :name="'slides[' + index + '][image_mobile]'" :value="slide.image_mobile || ''">
                                </div>
                            </div>

                            <!-- Kolom Informasi Teks Slide (7 Kolom) -->
                            <div class="lg:col-span-7 space-y-4 min-w-0">
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Kicker / Tag Atas -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Kicker / Kategori</label>
                                        <input 
                                            type="text" 
                                            :name="'slides[' + index + '][kicker]'" 
                                            x-model="slide.kicker" 
                                            required
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 text-xs font-bold text-slate-800"
                                            placeholder="Contoh: KECAMATAN MALLUSETASI"
                                        >
                                    </div>

                                    <!-- Badge Lokasi / Tagar -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Badge Lokasi / Tagar</label>
                                        <input 
                                            type="text" 
                                            :name="'slides[' + index + '][badge]'" 
                                            x-model="slide.badge" 
                                            required
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 text-xs text-slate-800"
                                            placeholder="Contoh: Kantor Camat Mallusetasi"
                                        >
                                    </div>
                                </div>

                                <!-- Judul Slide (Heading Utama - Mendukung Teks Panjang Turun Baris) -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama Slide</label>
                                    <textarea 
                                        :name="'slides[' + index + '][title]'" 
                                        x-model="slide.title" 
                                        rows="2"
                                        required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 text-xs font-black text-slate-900 leading-snug break-words resize-y"
                                        placeholder="Judul banner hero"
                                    ></textarea>
                                </div>

                                <!-- Deskripsi Slide -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Subtitle</label>
                                    <textarea 
                                        :name="'slides[' + index + '][desc]'" 
                                        x-model="slide.desc" 
                                        rows="2"
                                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 text-xs text-slate-700 leading-relaxed"
                                        placeholder="Tuliskan keterangan pendukung pada banner"
                                    ></textarea>
                                </div>

                                <!-- Pengaturan Tombol Aksi (Primary & Secondary) -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
                                    <!-- Tombol Utama -->
                                    <div class="space-y-2">
                                        <label class="block text-xs font-bold text-blue-700">Tombol Utama (Primary CTA)</label>
                                        <input 
                                            type="text" 
                                            :name="'slides[' + index + '][btnPrimaryText]'" 
                                            x-model="slide.btnPrimaryText" 
                                            placeholder="Teks Tombol (cth: Jelajahi Layanan →)"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                                        >
                                        <input 
                                            type="text" 
                                            :name="'slides[' + index + '][btnPrimaryUrl]'" 
                                            x-model="slide.btnPrimaryUrl" 
                                            placeholder="Tautan URL Tombol Utama"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono"
                                        >
                                    </div>

                                    <!-- Tombol Kedua -->
                                    <div class="space-y-2">
                                        <label class="block text-xs font-bold text-slate-700">Tombol Kedua (Secondary)</label>
                                        <input 
                                            type="text" 
                                            :name="'slides[' + index + '][btnSecondaryText]'" 
                                            x-model="slide.btnSecondaryText" 
                                            placeholder="Teks Tombol (cth: Profil Wilayah)"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                                        >
                                        <input 
                                            type="text" 
                                            :name="'slides[' + index + '][btnSecondaryUrl]'" 
                                            x-model="slide.btnSecondaryUrl" 
                                            placeholder="Tautan URL Tombol Kedua"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono"
                                        >
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- Kelompok Tombol Aksi di Bagian Bawah Kartu Slide -->
                        <div class="mt-5 pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                            <span class="text-[11px] text-slate-500 font-medium">
                                Perubahan slide diterapkan saat Anda menekan tombol simpan di bawah.
                            </span>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button 
                                    type="button" 
                                    @click="removeSlide(index)"
                                    class="w-full sm:w-auto min-h-[42px] text-rose-600 hover:text-rose-700 bg-rose-50/70 hover:bg-rose-100 border border-rose-200 px-4 py-2.5 rounded-xl text-xs font-bold transition-all inline-flex items-center justify-center gap-2 cursor-pointer"
                                    :disabled="slides.length <= 1"
                                    :class="slides.length <= 1 ? 'opacity-40 cursor-not-allowed' : ''"
                                >
                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                    <span>Hapus Slide</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </template>
            </div>

            <!-- Tombol Tambah Slide Baru & Simpan -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-slate-200">
                <button 
                    type="button" 
                    @click="addSlide()" 
                    class="w-full sm:w-auto px-5 py-3 rounded-2xl border-2 border-dashed border-blue-400 hover:border-blue-600 bg-blue-50/50 hover:bg-blue-100/60 text-blue-700 font-bold text-xs flex items-center justify-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Tambah Slide Banner Baru</span>
                </button>

                <div class="w-full sm:w-auto flex items-center gap-3">
                    <button 
                        type="submit" 
                        class="w-full sm:w-auto px-7 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 flex items-center justify-center gap-2 transition-all cursor-pointer"
                    >
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        <span>Simpan Perubahan Hero Slider</span>
                    </button>
                </div>
            </div>

        </form>

    </div>

</div>
@endsection

