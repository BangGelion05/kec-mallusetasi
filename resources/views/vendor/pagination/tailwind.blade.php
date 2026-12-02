@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-4 py-3">
        <!-- Informasi Jumlah Data -->
        <div class="text-xs text-slate-500 font-medium order-2 sm:order-1 text-center sm:text-left">
            @if ($paginator->firstItem())
                Menampilkan <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span> &ndash; <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span> dari <span class="font-bold text-slate-900">{{ $paginator->total() }}</span> data
            @else
                Total <span class="font-bold text-slate-900">{{ $paginator->count() }}</span> data
            @endif
        </div>

        <!-- Tombol Angka & Navigasi Halaman -->
        <div class="inline-flex flex-wrap justify-center items-center gap-1.5 order-1 sm:order-2">
            {{-- Tombol Sebelumnya (Previous) --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-slate-100 text-slate-300 border border-slate-200 cursor-not-allowed select-none transition-colors" aria-disabled="true" aria-label="Halaman Sebelumnya">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white hover:bg-blue-50 text-slate-600 hover:text-blue-600 border border-slate-200 hover:border-blue-300 shadow-2xs hover:shadow-xs transition-all active:scale-95" aria-label="Halaman Sebelumnya">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </a>
            @endif

            {{-- Elemen Nomor Halaman --}}
            @foreach ($elements as $element)
                {{-- Separator Titik Tiga (...) --}}
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center w-8 h-9 sm:w-9 sm:h-10 text-xs font-bold text-slate-400 select-none">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Nomor Halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-600 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-blue-600/25 ring-2 ring-blue-600 ring-offset-2 ring-offset-white select-none">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-600 font-bold text-xs sm:text-sm border border-slate-200 hover:border-blue-300 shadow-2xs hover:shadow-xs transition-all active:scale-95" aria-label="Menuju Halaman {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya (Next) --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white hover:bg-blue-50 text-slate-600 hover:text-blue-600 border border-slate-200 hover:border-blue-300 shadow-2xs hover:shadow-xs transition-all active:scale-95" aria-label="Halaman Selanjutnya">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
            @else
                <span class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-slate-100 text-slate-300 border border-slate-200 cursor-not-allowed select-none transition-colors" aria-disabled="true" aria-label="Halaman Selanjutnya">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
