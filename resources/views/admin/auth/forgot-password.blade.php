@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi - Langkah 1')
@section('container_width', 'max-w-[460px]')

@section('content')
    <!-- Header Kicker & Judul -->
    <div class="mb-6" data-aos="fade-down" data-aos-duration="600">
        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-2">
            AKUN LAYANAN MASYARAKAT
        </div>
        <h2 class="text-3xl sm:text-[34px] font-extrabold text-slate-900 tracking-tight leading-tight">
            Lupa kata sandi?
        </h2>
        <p class="text-slate-500 text-sm mt-2 leading-relaxed">
            Masukkan email yang terdaftar untuk menerima kode verifikasi.
        </p>
    </div>

    <!-- Step Badge (Langkah 1 dari 3) -->
    <div class="mb-8" data-aos="fade-down" data-aos-delay="100">
        <span class="inline-block bg-[#E5EEFB] text-[#2563EB] text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
            LANGKAH 1 DARI 3
        </span>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Forgot Password -->
    <form action="{{ route('password.email') }}" method="POST" class="space-y-6" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-800 mb-2">
                Email Terdaftar
            </label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                required 
                autofocus
                value="{{ old('email') }}"
                placeholder="nama@email.com" 
                class="w-full px-4 py-3.5 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('email') border-rose-400 @enderror"
            >
        </div>

        <!-- Tombol Submit: Kirim Kode OTP -->
        <button 
            type="submit" 
            class="w-full py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2"
        >
            <span>Kirim Kode OTP</span>
        </button>
    </form>

    <!-- Link Kembali ke Halaman Masuk -->
    <div class="text-center mt-6">
        <a href="{{ route('login') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors">
            Kembali ke halaman masuk
        </a>
    </div>

    <!-- Info Box Bawah -->
    <div class="bg-[#F4F8FD] border border-blue-100 rounded-2xl p-5 mt-10" data-aos="fade-up" data-aos-delay="200">
        <h4 class="text-slate-900 font-bold text-sm tracking-normal">
            Periksa kotak masuk email
        </h4>
        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">
            Kode verifikasi digunakan untuk memastikan permintaan pengaturan ulang kata sandi berasal dari pemilik akun.
        </p>
    </div>
@endsection

