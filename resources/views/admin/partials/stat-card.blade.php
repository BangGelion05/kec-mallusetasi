{{-- 
    Partial Kartu Statistik & KPI Universal Modern & Elegan - Kecamatan Mallusetasi
    Menampilkan metrik utama dengan desain eksekutif, icon 3D bergradasi, dan indikator tren.

    Penggunaan:
    @include('admin.partials.stat-card', [
        'title' => 'Surat Masuk',
        'value' => '128',
        'subtitle' => 'Bulan berjalan',
        'icon' => 'fa-solid fa-envelope-open-text',
        'color' => 'blue', // blue, emerald, amber, rose, purple, indigo, cyan, slate
        'trend' => '+14.2%',
        'trendUp' => true,
        'link' => route('admin.letters.index')
    ])
--}}

@props([
    'title' => '',
    'value' => '0',
    'subtitle' => null,
    'icon' => 'fa-solid fa-chart-simple',
    'color' => 'blue', // blue, emerald, amber, rose, purple, indigo, cyan, slate
    'trend' => null, // e.g. '+12%'
    'trendUp' => true,
    'link' => null,
    'badge' => null,
])

@php
    $colorThemes = [
        'blue' => [
            'icon_bg' => 'bg-blue-600 from-blue-600 to-indigo-600 shadow-blue-500/25 ring-blue-500/10',
            'glow' => 'bg-blue-500/10',
            'hover_border' => 'hover:border-blue-300 dark:hover:border-blue-700',
            'accent' => 'bg-blue-500',
            'pill' => 'bg-blue-50 text-blue-700 border-blue-200/60 dark:bg-blue-900/40 dark:text-blue-300',
        ],
        'emerald' => [
            'icon_bg' => 'bg-emerald-500 from-emerald-500 to-teal-600 shadow-emerald-500/25 ring-emerald-500/10',
            'glow' => 'bg-emerald-500/10',
            'hover_border' => 'hover:border-emerald-300 dark:hover:border-emerald-700',
            'accent' => 'bg-emerald-500',
            'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-900/40 dark:text-emerald-300',
        ],
        'green' => [
            'icon_bg' => 'bg-emerald-500 from-emerald-500 to-teal-600 shadow-emerald-500/25 ring-emerald-500/10',
            'glow' => 'bg-emerald-500/10',
            'hover_border' => 'hover:border-emerald-300 dark:hover:border-emerald-700',
            'accent' => 'bg-emerald-500',
            'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-900/40 dark:text-emerald-300',
        ],
        'amber' => [
            'icon_bg' => 'bg-amber-500 from-amber-500 to-orange-600 shadow-amber-500/25 ring-amber-500/10',
            'glow' => 'bg-amber-500/10',
            'hover_border' => 'hover:border-amber-300 dark:hover:border-amber-700',
            'accent' => 'bg-amber-500',
            'pill' => 'bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-900/40 dark:text-amber-300',
        ],
        'rose' => [
            'icon_bg' => 'bg-rose-500 from-rose-500 to-red-600 shadow-rose-500/25 ring-rose-500/10',
            'glow' => 'bg-rose-500/10',
            'hover_border' => 'hover:border-rose-300 dark:hover:border-rose-700',
            'accent' => 'bg-rose-500',
            'pill' => 'bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-900/40 dark:text-rose-300',
        ],
        'purple' => [
            'icon_bg' => 'bg-purple-600 from-purple-600 to-pink-600 shadow-purple-500/25 ring-purple-500/10',
            'glow' => 'bg-purple-500/10',
            'hover_border' => 'hover:border-purple-300 dark:hover:border-purple-700',
            'accent' => 'bg-purple-500',
            'pill' => 'bg-purple-50 text-purple-700 border-purple-200/60 dark:bg-purple-900/40 dark:text-purple-300',
        ],
        'indigo' => [
            'icon_bg' => 'bg-indigo-600 from-indigo-600 to-blue-600 shadow-indigo-500/25 ring-indigo-500/10',
            'glow' => 'bg-indigo-500/10',
            'hover_border' => 'hover:border-indigo-300 dark:hover:border-indigo-700',
            'accent' => 'bg-indigo-500',
            'pill' => 'bg-indigo-50 text-indigo-700 border-indigo-200/60 dark:bg-indigo-900/40 dark:text-indigo-300',
        ],
        'cyan' => [
            'icon_bg' => 'bg-cyan-500 from-cyan-500 to-blue-600 shadow-cyan-500/25 ring-cyan-500/10',
            'glow' => 'bg-cyan-500/10',
            'hover_border' => 'hover:border-cyan-300 dark:hover:border-cyan-700',
            'accent' => 'bg-cyan-500',
            'pill' => 'bg-cyan-50 text-cyan-700 border-cyan-200/60 dark:bg-cyan-900/40 dark:text-cyan-300',
        ],
        'slate' => [
            'icon_bg' => 'bg-slate-700 from-slate-700 to-slate-900 shadow-slate-500/25 ring-slate-500/10',
            'glow' => 'bg-slate-500/10',
            'hover_border' => 'hover:border-slate-400 dark:hover:border-slate-600',
            'accent' => 'bg-slate-700',
            'pill' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300',
        ],
    ];

    $theme = $colorThemes[$color] ?? $colorThemes['blue'];
@endphp

<div class="relative bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-xl {{ $theme['hover_border'] }} transition-all duration-300 group overflow-hidden flex flex-col justify-between">
    <!-- Ambient Glow Effect -->
    <div class="absolute -top-12 -right-12 w-36 h-36 {{ $theme['glow'] }} rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>

    @if($link)
        <a href="{{ $link }}" class="absolute inset-0 z-10" aria-label="{{ $title }}"></a>
    @endif

    <div>
        <!-- Top Row: Icon Pod & Trend/Badge -->
        <div class="flex items-center justify-between gap-4 mb-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $theme['icon_bg'] }} text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                <i class="{{ $icon }}"></i>
            </div>

            @if($trend)
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black tracking-wide border {{ $trendUp ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/60' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/60' }}">
                    <i class="fa-solid fa-arrow-trend-{{ $trendUp ? 'up' : 'down' }} text-[11px]"></i>
                    <span>{{ $trend }}</span>
                </div>
            @elseif($badge)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $theme['pill'] }}">
                    {{ $badge }}
                </span>
            @endif
        </div>

        <!-- Metric Title & Value -->
        <div class="space-y-1">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                {{ $title }}
            </h3>
            <div class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight tabular-nums">
                {{ $value }}
            </div>
        </div>
    </div>

    <!-- Subtitle / Footer -->
    @if($subtitle || $link)
        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <span class="truncate font-medium">{{ $subtitle ?? 'Lihat rincian lengkap' }}</span>
            @if($link)
                <i class="fa-solid fa-arrow-right text-[11px] text-slate-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all duration-200"></i>
            @endif
        </div>
    @endif
</div>
