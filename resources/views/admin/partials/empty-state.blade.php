{{-- Reusable Admin Empty State Component Modern & Elegan - Kecamatan Mallusetasi --}}
@props([
    'icon' => 'fa-solid fa-folder-open',
    'title' => 'Belum Ada Data',
    'description' => 'Belum ada rekaman data yang tercatat di sistem untuk kategori atau filter ini.',
    'actionUrl' => null,
    'actionText' => null,
    'actionIcon' => 'fa-solid fa-plus',
    'actionModal' => null,
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'relative flex flex-col items-center justify-center text-center overflow-hidden transition-all ' . ($compact ? 'py-8 px-4' : 'py-16 sm:py-24 px-6 rounded-[32px] border border-dashed border-slate-200/90 bg-gradient-to-b from-slate-50/60 via-white to-slate-50/40')]) }}>
    
    {{-- Decorative Ambient Glow (Hanya untuk non-compact) --}}
    @if(!$compact)
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    @endif

    {{-- Layered Floating Icon Pod --}}
    <div class="relative {{ $compact ? 'mb-3' : 'mb-5' }} group">
        @if(!$compact)
            {{-- Outer Soft Glow Ring --}}
            <div class="absolute inset-0 rounded-3xl bg-blue-500/20 blur-md transform group-hover:scale-110 transition-transform duration-500"></div>
        @endif

        <div class="{{ $compact ? 'w-12 h-12 text-lg rounded-2xl' : 'w-18 h-18 sm:w-20 sm:h-20 text-2xl sm:text-3xl rounded-[28px]' }} relative bg-white dark:bg-slate-900 border border-slate-200/80 shadow-md flex items-center justify-center text-blue-600 group-hover:rotate-3 transition-all duration-300">
            <i class="{{ $icon }}"></i>
        </div>
    </div>
    
    {{-- Content --}}
    <h4 class="{{ $compact ? 'text-sm' : 'text-base sm:text-lg' }} font-black text-slate-900 tracking-tight mb-1.5">
        {{ $title }}
    </h4>
    
    <p class="{{ $compact ? 'text-xs max-w-xs' : 'text-xs sm:text-sm max-w-md' }} text-slate-500 leading-relaxed {{ ($actionUrl || $actionModal || isset($slot) && trim($slot)) ? 'mb-5' : 'mb-1' }}">
        {{ $description }}
    </p>

    {{-- Call to Actions --}}
    @if($actionUrl)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold shadow-md shadow-blue-500/25 hover:shadow-lg hover:shadow-blue-500/35 hover:-translate-y-0.5 transition-all">
            @if($actionIcon)
                <i class="{{ $actionIcon }} text-xs"></i>
            @endif
            <span>{{ $actionText ?? 'Tambah Data Baru' }}</span>
        </a>
    @elseif($actionModal)
        <button type="button" @click="$dispatch('open-modal', '{{ $actionModal }}')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold shadow-md shadow-blue-500/25 hover:shadow-lg hover:shadow-blue-500/35 hover:-translate-y-0.5 transition-all cursor-pointer">
            @if($actionIcon)
                <i class="{{ $actionIcon }} text-xs"></i>
            @endif
            <span>{{ $actionText ?? 'Buka Formulir' }}</span>
        </button>
    @endif

    {{ $slot ?? '' }}
</div>
