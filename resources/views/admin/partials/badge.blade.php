{{-- 
    Partial Badge Status Modern & Elegan - Kecamatan Mallusetasi
    
    Penggunaan:
    @include('admin.partials.badge', ['status' => 'terverifikasi'])
    @include('admin.partials.badge', ['status' => 'draft', 'label' => 'Belum Terbit', 'size' => 'sm'])
    @include('admin.partials.badge', ['status' => 'processing', 'pulse' => true])
--}}

@php
    $rawStatus = strtolower(trim($status ?? 'pending'));
    $customLabel = $label ?? null;
    $customIcon = $icon ?? null;
    $size = $size ?? 'md'; // 'sm' | 'md' | 'lg'
    $pulse = $pulse ?? true;

    $sizeClasses = [
        'sm' => 'px-2.5 py-0.5 text-[10px] gap-1.5',
        'md' => 'px-3 py-1 text-[11px] gap-2',
        'lg' => 'px-3.5 py-1.5 text-xs gap-2',
    ];

    $configs = [
        // Hijau / Emerald: Selesai, Terverifikasi, Terbit, Aktif
        'terverifikasi' => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Terverifikasi', 'icon' => 'fa-solid fa-check'],
        'verified'      => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Terverifikasi', 'icon' => 'fa-solid fa-check'],
        'completed'     => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Selesai', 'icon' => 'fa-solid fa-check-double'],
        'selesai'       => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Selesai', 'icon' => 'fa-solid fa-check-double'],
        'terbit'        => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Terbit', 'icon' => 'fa-solid fa-globe'],
        'published'     => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Terbit', 'icon' => 'fa-solid fa-globe'],
        'aktif'         => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Aktif', 'icon' => 'fa-solid fa-circle'],
        'active'        => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Aktif', 'icon' => 'fa-solid fa-circle'],
        'followed_up'   => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-300', 'border' => 'border-emerald-500/25', 'dot' => 'bg-emerald-500', 'default' => 'Ditindaklanjuti', 'icon' => 'fa-solid fa-clipboard-check'],

        // Amber: Pending, Menunggu, Perlu Validasi
        'perlu_validasi'=> ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-800 dark:text-amber-300', 'border' => 'border-amber-500/25', 'dot' => 'bg-amber-500', 'default' => 'Perlu Validasi', 'icon' => 'fa-solid fa-clock'],
        'pending'       => ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-800 dark:text-amber-300', 'border' => 'border-amber-500/25', 'dot' => 'bg-amber-500', 'default' => 'Menunggu', 'icon' => 'fa-solid fa-hourglass-half'],
        'menunggu'      => ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-800 dark:text-amber-300', 'border' => 'border-amber-500/25', 'dot' => 'bg-amber-500', 'default' => 'Menunggu', 'icon' => 'fa-solid fa-hourglass-half'],

        // Biru / Sky: Processing, Diproses, Baca
        'processing'    => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-700 dark:text-blue-300', 'border' => 'border-blue-500/25', 'dot' => 'bg-blue-600', 'default' => 'Sedang Diproses', 'icon' => 'fa-solid fa-gear'],
        'diproses'      => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-700 dark:text-blue-300', 'border' => 'border-blue-500/25', 'dot' => 'bg-blue-600', 'default' => 'Sedang Diproses', 'icon' => 'fa-solid fa-gear'],
        'read'          => ['bg' => 'bg-sky-500/10', 'text' => 'text-sky-700 dark:text-sky-300', 'border' => 'border-sky-500/25', 'dot' => 'bg-sky-500', 'default' => 'Telah Dibaca', 'icon' => 'fa-solid fa-envelope-open'],

        // Merah / Rose: Ditolak, Dibatalkan, Unread
        'ditolak'       => ['bg' => 'bg-rose-500/10', 'text' => 'text-rose-700 dark:text-rose-300', 'border' => 'border-rose-500/25', 'dot' => 'bg-rose-500', 'default' => 'Ditolak', 'icon' => 'fa-solid fa-xmark'],
        'rejected'      => ['bg' => 'bg-rose-500/10', 'text' => 'text-rose-700 dark:text-rose-300', 'border' => 'border-rose-500/25', 'dot' => 'bg-rose-500', 'default' => 'Ditolak', 'icon' => 'fa-solid fa-xmark'],
        'perlu_perbaikan'=> ['bg' => 'bg-rose-500/10', 'text' => 'text-rose-700 dark:text-rose-300', 'border' => 'border-rose-500/25', 'dot' => 'bg-rose-500', 'default' => 'Perlu Perbaikan', 'icon' => 'fa-solid fa-triangle-exclamation'],
        'unread'        => ['bg' => 'bg-rose-500/10', 'text' => 'text-rose-700 dark:text-rose-300', 'border' => 'border-rose-500/25', 'dot' => 'bg-rose-500', 'default' => 'Belum Dibaca', 'icon' => 'fa-solid fa-envelope'],
        'nonaktif'      => ['bg' => 'bg-rose-500/10', 'text' => 'text-rose-700 dark:text-rose-300', 'border' => 'border-rose-500/25', 'dot' => 'bg-rose-500', 'default' => 'Nonaktif', 'icon' => 'fa-solid fa-ban'],

        // Slate: Draft, Arsip
        'draft'         => ['bg' => 'bg-slate-500/10', 'text' => 'text-slate-600 dark:text-slate-300', 'border' => 'border-slate-500/20', 'dot' => 'bg-slate-400', 'default' => 'Draft', 'icon' => 'fa-solid fa-file-lines'],
        'arsip'         => ['bg' => 'bg-slate-500/10', 'text' => 'text-slate-600 dark:text-slate-300', 'border' => 'border-slate-500/20', 'dot' => 'bg-slate-400', 'default' => 'Diarsipkan', 'icon' => 'fa-solid fa-box-archive'],
    ];

    $cfg = $configs[$rawStatus] ?? [
        'bg' => 'bg-slate-500/10',
        'text' => 'text-slate-700 dark:text-slate-300',
        'border' => 'border-slate-500/20',
        'dot' => 'bg-slate-400',
        'default' => ucfirst($rawStatus),
        'icon' => null,
    ];

    $badgeLabel = $customLabel ?? $cfg['default'];
    $iconClass = $customIcon ?? $cfg['icon'];
@endphp

<span class="inline-flex items-center rounded-full font-bold border backdrop-blur-xs shadow-2xs whitespace-nowrap {{ $sizeClasses[$size] ?? $sizeClasses['md'] }} {{ $cfg['bg'] }} {{ $cfg['text'] }} {{ $cfg['border'] }}">
    @if($iconClass)
        <i class="{{ $iconClass }} text-[9px] opacity-75"></i>
    @endif

    <span class="tracking-wide">{{ $badgeLabel }}</span>
</span>
