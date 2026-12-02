@extends('layouts.public')

@section('title', 'Profil Pribadi - Pengaturan Akun')
@section('meta_description', 'Kelola data profil pribadi, kontak, dan domisili kelurahan/desa Anda pada akun warga Kecamatan Mallusetasi.')
@section('meta_keywords', 'Profil Akun Warga, Pengaturan Akun Kecamatan Mallusetasi, Data Domisili Barru')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Profil Pribadi',
        'subtitle' => 'Kelola informasi identitas diri, kontak, dan alamat kependudukan Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Form Profil --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Profil Pribadi
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Perbarui informasi data diri dan kontak akun Anda agar terhubung dengan layanan administrasi kecamatan.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs animate-fade-in">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 mt-0.5 text-base shrink-0"></i>
                        <div class="space-y-1">
                            <div class="font-bold text-sm">Terdapat kesalahan dalam pengisian formulir:</div>
                            <ul class="list-disc list-inside text-xs text-rose-700 space-y-0.5">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form 
                    action="{{ route('account.profile.update') }}" 
                    method="POST" 
                    enctype="multipart/form-data" 
                    class="space-y-8"
                    x-data="{
                        photoPreview: null,
                        deletePhoto: false,
                        existingPhoto: '{{ $user->foto ?? '' }}',
                        previewPhoto(event) {
                            const file = event.target.files[0];
                            if (file) {
                                this.deletePhoto = false;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.photoPreview = e.target.result;
                                };
                                reader.readAsDataURL(file);
                            }
                        },
                        removePhoto() {
                            this.photoPreview = null;
                            this.deletePhoto = true;
                            const input = document.getElementById('foto-input');
                            if (input) input.value = '';
                        }
                    }"
                >
                    @csrf

                    {{-- Bagian Foto Profil --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                            Foto Profil
                        </label>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-5 rounded-2xl bg-[#F8FAFD] border border-blue-100/70">
                            {{-- Preview Foto --}}
                            <div class="relative shrink-0">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" alt="Pratinjau Foto" class="w-20 h-20 rounded-2xl object-cover shadow-md border-2 border-white ring-2 ring-blue-500/20">
                                </template>
                                <template x-if="!photoPreview && !deletePhoto && existingPhoto">
                                    <img src="{{ $user->foto }}" alt="{{ $user->nama }}" class="w-20 h-20 rounded-2xl object-cover shadow-md border-2 border-white ring-2 ring-blue-500/20">
                                </template>
                                <template x-if="!photoPreview && (deletePhoto || !existingPhoto)">
                                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white font-extrabold text-2xl flex items-center justify-center shadow-md">
                                        {{ $user->initials ?? 'WM' }}
                                    </div>
                                </template>
                            </div>

                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-3">
                                    <label class="cursor-pointer px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-all flex items-center gap-2">
                                        <i class="fa-solid fa-camera text-xs"></i>
                                        <span>Ubah Foto Profil</span>
                                        <input 
                                            type="file" 
                                            id="foto-input" 
                                            name="foto" 
                                            accept="image/png,image/jpeg,image/webp" 
                                            class="hidden"
                                            @change="previewPhoto($event)"
                                        >
                                    </label>
                                    <input type="hidden" name="delete_foto" :value="deletePhoto ? '1' : '0'">
                                    <button 
                                        type="button" 
                                        @click="removePhoto()"
                                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold text-xs transition-all"
                                    >
                                        Hapus Foto
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400">
                                    Format JPG, PNG atau WebP. Ukuran optimal maksimal 2MB.
                                </p>
                                @error('foto')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Grid 2 Kolom Form --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        
                        {{-- Nama Lengkap --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="nama" 
                                value="{{ old('nama', $user->nama) }}" 
                                required
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('nama') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="Nama lengkap sesuai KTP"
                            >
                            @error('nama')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Username --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Username
                            </label>
                            <input 
                                type="text" 
                                name="username" 
                                value="{{ old('username', $user->username) }}" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('username') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="Username pengguna"
                            >
                            @error('username')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $user->email) }}" 
                                required
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('email') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="nama@email.com"
                            >
                            @error('email')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor Telepon / WhatsApp --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Nomor Telepon / WhatsApp
                            </label>
                            <input 
                                type="text" 
                                inputmode="numeric"
                                pattern="[0-9]*"
                                name="no_wa" 
                                value="{{ old('no_wa', $user->no_wa) }}" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('no_wa') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 font-mono"
                                placeholder="08xxxxxxxxxx"
                            >
                            @error('no_wa')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NIK --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Nomor Induk Kependudukan (NIK)
                            </label>
                            @if (!empty($user->nik) && $user->nik !== '-')
                                <input 
                                    type="number" 
                                    inputmode="numeric"
                                    name="nik" 
                                    maxlength="16"
                                    value="{{ preg_replace('/[^0-9]/', '', $user->nik) }}" 
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none font-mono text-slate-600 cursor-not-allowed [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                    readonly
                                >
                                <p class="text-[11px] text-slate-400 mt-1">
                                    <i class="fa-solid fa-lock text-slate-400 mr-1"></i>NIK terdaftar pada data kependudukan dan dilindungi secara sistem.
                                </p>
                            @else
                                <input 
                                    type="number" 
                                    inputmode="numeric"
                                    name="nik" 
                                    value="{{ old('nik', preg_replace('/[^0-9]/', '', $user->nik)) }}" 
                                    maxlength="16"
                                    minlength="16"
                                    pattern="[0-9]{16}"
                                    placeholder="16 digit NIK sesuai KTP"
                                    oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');"
                                    onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('nik') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-mono placeholder:text-slate-400 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                >
                                <p class="text-[11px] text-amber-600 mt-1">
                                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>Akun Anda belum memiliki NIK. Masukkan 16 digit NIK untuk sinkronisasi layanan.
                                </p>
                            @endif
                            @error('nik')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pekerjaan --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Pekerjaan / Profesi
                            </label>
                            <input 
                                type="text" 
                                name="pekerjaan" 
                                value="{{ old('pekerjaan', $user->pekerjaan) }}" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('pekerjaan') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="Contoh: Wiraswasta, Pegawai Swasta, ASN"
                            >
                            @error('pekerjaan')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Desa / Kelurahan --}}
                        @php
                            $selectedDesa = old('desa', $user->desa);
                        @endphp
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Kelurahan / Desa
                            </label>
                            <select 
                                name="desa" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('desa') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all"
                            >
                                <option value="Palanro" {{ $selectedDesa == 'Palanro' ? 'selected' : '' }}>Kelurahan Palanro</option>
                                <option value="Mallawa" {{ $selectedDesa == 'Mallawa' ? 'selected' : '' }}>Kelurahan Mallawa</option>
                                <option value="Bojo Baru" {{ $selectedDesa == 'Bojo Baru' ? 'selected' : '' }}>Kelurahan Bojo Baru</option>
                                <option value="Bojo" {{ $selectedDesa == 'Bojo' ? 'selected' : '' }}>Desa Bojo</option>
                                <option value="Cilellang" {{ $selectedDesa == 'Cilellang' ? 'selected' : '' }}>Desa Cilellang</option>
                                <option value="Kupa" {{ $selectedDesa == 'Kupa' ? 'selected' : '' }}>Desa Kupa</option>
                                <option value="Manuba" {{ $selectedDesa == 'Manuba' ? 'selected' : '' }}>Desa Manuba</option>
                                <option value="Nepo" {{ $selectedDesa == 'Nepo' ? 'selected' : '' }}>Desa Nepo</option>
                            </select>
                            @error('desa')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- RT & RW --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-2">
                                    RT
                                </label>
                                <input 
                                    type="text" 
                                    name="rt" 
                                    value="{{ old('rt', $user->rt) }}" 
                                    placeholder="001" 
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('rt') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all"
                                >
                                @error('rt')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-2">
                                    RW
                                </label>
                                <input 
                                    type="text" 
                                    name="rw" 
                                    value="{{ old('rw', $user->rw) }}" 
                                    placeholder="001" 
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('rw') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all"
                                >
                                @error('rw')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- Alamat Lengkap --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-2">
                            Alamat Lengkap Domisili
                        </label>
                        <textarea 
                            name="alamat" 
                            rows="3" 
                            class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('alamat') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            placeholder="Jalan, nomor rumah, lorong, dan rincian domisili saat ini"
                        >{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notice Box --}}
                    <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-start gap-3">
                        <i class="fa-solid fa-circle-info text-blue-600 mt-0.5 text-sm"></i>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pastikan informasi yang disimpan sesuai dokumen identitas Anda. Data ini akan otomatis digunakan saat pengajuan berkas administrasi dan surat pelayanan di Kecamatan Mallusetasi.
                        </p>
                    </div>

                    {{-- Action Button --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-400">
                            Terakhir disinkronkan: Hari ini, {{ now()->timezone('Asia/Makassar')->format('H:i') }} WITA
                        </div>
                        <button 
                            type="submit" 
                            class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>
@endsection
