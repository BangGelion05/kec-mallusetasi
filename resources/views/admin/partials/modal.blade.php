{{-- 
    Partial Modal Dialog Universal Modern & Elegan - Kecamatan Mallusetasi
    Dibuat dengan Tailwind CSS & Alpine.js
    
    Penggunaan:
    @include('admin.partials.modal', [
        'id' => 'modalExportData',
        'title' => 'Ekspor Data Pelayanan',
        'subtitle' => 'Pilih format berkas dan rentang tanggal data yang ingin diekspor',
        'icon' => 'fa-solid fa-cloud-arrow-down',
        'color' => 'blue', // blue, emerald, amber, rose, indigo, purple
        'size' => 'lg',    // sm, md, lg, xl, 2xl, 3xl, 4xl, full
        'slot' => '... isi HTML konten formulir/informasi ...',
        'footer' => '... tombol aksi footer ...'
    ])
--}}

@php
    $modalId = $id ?? 'generalModal';
    $modalTitle = $title ?? 'Detail Informasi';
    $modalSubtitle = $subtitle ?? '';
    $modalIcon = $icon ?? 'fa-solid fa-window-maximize';
    $modalSize = $size ?? 'lg';
    $modalColor = $color ?? 'blue';

    $sizeClasses = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-3xl',
        '2xl' => 'max-w-4xl',
        '3xl' => 'max-w-5xl',
        '4xl' => 'max-w-6xl',
        'full' => 'max-w-[96vw] min-h-[85vh]',
    ][$modalSize] ?? 'max-w-2xl';

    $colorStyles = [
        'blue' => [
            'bar' => 'from-blue-600 via-indigo-600 to-sky-500',
            'icon_bg' => 'bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-blue-500/25',
            'glow' => 'bg-blue-500/10',
            'badge' => 'bg-blue-50 text-blue-700 border-blue-200/60',
        ],
        'emerald' => [
            'bar' => 'from-emerald-500 via-teal-500 to-cyan-500',
            'icon_bg' => 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-emerald-500/25',
            'glow' => 'bg-emerald-500/10',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
        ],
        'amber' => [
            'bar' => 'from-amber-500 via-orange-500 to-yellow-500',
            'icon_bg' => 'bg-gradient-to-br from-amber-500 to-orange-600 text-white shadow-amber-500/25',
            'glow' => 'bg-amber-500/10',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200/60',
        ],
        'rose' => [
            'bar' => 'from-rose-500 via-red-500 to-pink-500',
            'icon_bg' => 'bg-gradient-to-br from-rose-500 to-red-600 text-white shadow-rose-500/25',
            'glow' => 'bg-rose-500/10',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200/60',
        ],
        'indigo' => [
            'bar' => 'from-indigo-600 via-purple-600 to-blue-600',
            'icon_bg' => 'bg-gradient-to-br from-indigo-600 to-purple-600 text-white shadow-indigo-500/25',
            'glow' => 'bg-indigo-500/10',
            'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200/60',
        ],
        'purple' => [
            'bar' => 'from-purple-600 via-pink-600 to-indigo-600',
            'icon_bg' => 'bg-gradient-to-br from-purple-600 to-pink-600 text-white shadow-purple-500/25',
            'glow' => 'bg-purple-500/10',
            'badge' => 'bg-purple-50 text-purple-700 border-purple-200/60',
        ],
    ];

    $style = $colorStyles[$modalColor] ?? $colorStyles['blue'];
@endphp

<div 
    x-data="{ openModal: false }"
    @open-modal-{{ $modalId }}.window="openModal = true"
    @close-modal-{{ $modalId }}.window="openModal = false"
    @keydown.escape.window="openModal = false"
    x-cloak
    class="relative z-50"
>
    <!-- Backdrop Blur Gelap Premium -->
    <div 
        x-show="openModal" 
        x-transition:enter="transition-opacity ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-950/70 backdrop-blur-md"
        aria-hidden="true"
    ></div>

    <!-- Container Dialog Wrapper -->
    <div 
        x-show="openModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-6 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        @click="openModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-title-{{ $modalId }}"
    >
        <!-- Modal Card Body -->
        <div 
            @click.stop
            class="relative w-full {{ $sizeClasses }} bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-2xl overflow-hidden flex flex-col my-8 max-h-[90vh]"
        >
            <!-- Top Gradient Accent Bar -->
            <div class="h-1.5 w-full bg-gradient-to-r {{ $style['bar'] }}"></div>

            <!-- Ambient Glow Effect in Top Corner -->
            <div class="absolute top-0 right-0 w-64 h-64 {{ $style['glow'] }} rounded-full blur-3xl pointer-events-none -mr-20 -mt-20"></div>

            <!-- Modal Header -->
            <div class="px-6 sm:px-8 pt-6 pb-5 border-b border-slate-100 dark:border-slate-800/80 flex items-start justify-between gap-4 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md relative z-10">
                <div class="flex items-center gap-4 min-w-0">
                    @if($modalIcon)
                        <div class="w-12 h-12 rounded-2xl {{ $style['icon_bg'] }} shadow-lg flex items-center justify-center text-lg shrink-0">
                            <i class="{{ $modalIcon }}"></i>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 id="modal-title-{{ $modalId }}" class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight truncate">
                                {{ $modalTitle }}
                            </h3>
                        </div>
                        @if($modalSubtitle)
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">
                                {{ $modalSubtitle }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Tombol Close (X) -->
                <button 
                    type="button" 
                    @click="openModal = false" 
                    class="p-2 sm:p-2.5 rounded-2xl text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all duration-200 cursor-pointer shrink-0 border border-transparent hover:border-slate-200 dark:hover:border-slate-700"
                    aria-label="Tutup Dialog"
                >
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <!-- Modal Scrollable Content -->
            <div class="px-6 sm:px-8 py-6 space-y-6 text-sm text-slate-700 dark:text-slate-300 leading-relaxed overflow-y-auto flex-1 custom-scrollbar">
                {{ $slot ?? '' }}
            </div>

            <!-- Modal Footer (Optional) -->
            @isset($footer)
                <div class="px-6 sm:px-8 py-4 bg-slate-50/90 dark:bg-slate-900/90 border-t border-slate-100 dark:border-slate-800/80 flex flex-wrap items-center justify-end gap-3 rounded-b-3xl relative z-10">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
