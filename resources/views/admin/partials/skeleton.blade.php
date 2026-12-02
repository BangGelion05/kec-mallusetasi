{{-- 
    Partial Skeleton Loader Universal Modern & Elegan - Kecamatan Mallusetasi
    Menyediakan placeholder pemuatan berkedip (shimmering pulse) untuk berbagai tipe layout data.

    Tipe yang Didukung:
    1. Tabel Data:
       @include('admin.partials.skeleton', ['type' => 'table', 'rows' => 5, 'cols' => 5])
       
    2. Kartu Statistik (KPI Cards):
       @include('admin.partials.skeleton', ['type' => 'cards', 'count' => 4])
       
    3. Formulir Input:
       @include('admin.partials.skeleton', ['type' => 'form', 'fields' => 4])
       
    4. Timeline / Feed Log Aktivitas:
       @include('admin.partials.skeleton', ['type' => 'list', 'items' => 5])

    5. Galeri Foto / Media:
       @include('admin.partials.skeleton', ['type' => 'gallery', 'count' => 6])

    6. Grafik / Visualisasi Chart:
       @include('admin.partials.skeleton', ['type' => 'chart'])
--}}

@php
    $skeletonType = $type ?? 'table';
    $rowCount = $rows ?? 5;
    $colCount = $cols ?? 4;
    $cardCount = $count ?? 4;
    $fieldCount = $fields ?? 4;
    $itemCount = $items ?? 5;
@endphp

@if($skeletonType === 'table')
    {{-- ========================================================================= --}}
    {{-- 1. SKELETON TABEL DATA MODERN --}}
    {{-- ========================================================================= --}}
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl overflow-hidden shadow-xs animate-pulse">
        <!-- Top Toolbar Placeholder -->
        <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full sm:w-80">
                <div class="w-10 h-10 rounded-2xl bg-slate-200 dark:bg-slate-800 shrink-0"></div>
                <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded-lg w-full"></div>
            </div>
            <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                <div class="h-10 w-28 bg-slate-200 dark:bg-slate-800 rounded-2xl"></div>
                <div class="h-10 w-32 bg-slate-200 dark:bg-slate-800 rounded-2xl"></div>
            </div>
        </div>

        <!-- Table Header -->
        <div class="bg-slate-50/80 dark:bg-slate-800/40 px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
            <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md w-10"></div>
            @for($i = 0; $i < $colCount; $i++)
                <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md {{ $i == 0 ? 'w-44' : ($i == 1 ? 'w-32' : 'w-24') }}"></div>
            @endfor
            <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md w-16"></div>
        </div>

        <!-- Table Rows -->
        <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
            @for($r = 0; $r < $rowCount; $r++)
                <div class="px-6 py-4.5 flex items-center justify-between gap-4">
                    <!-- Checkbox / Number -->
                    <div class="w-6 h-6 rounded-lg bg-slate-100 dark:bg-slate-800 shrink-0"></div>

                    <!-- Column 1: Avatar + Name/Title -->
                    <div class="flex items-center gap-3.5 w-1/3 min-w-[200px]">
                        <div class="w-11 h-11 rounded-2xl bg-slate-200 dark:bg-slate-800 shrink-0"></div>
                        <div class="space-y-2 w-full">
                            <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md w-3/4"></div>
                            <div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded-md w-1/2"></div>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="space-y-1.5 w-32 hidden md:block">
                        <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded-md w-full"></div>
                        <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-md w-2/3"></div>
                    </div>

                    <!-- Column 3: Badge Status -->
                    <div class="h-7 bg-slate-100 dark:bg-slate-800 rounded-full w-24 border border-slate-200/50 dark:border-slate-700/50"></div>

                    <!-- Column 4: Date/Time -->
                    <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-md w-24 hidden sm:block"></div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2 shrink-0">
                        <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/50 dark:border-slate-700/50"></div>
                        <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/50 dark:border-slate-700/50"></div>
                    </div>
                </div>
            @endfor
        </div>

        <!-- Table Footer Pagination -->
        <div class="p-4 sm:p-5 bg-slate-50/50 dark:bg-slate-800/20 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
            <div class="h-3 bg-slate-200 dark:bg-slate-800 rounded w-44"></div>
            <div class="flex items-center gap-1.5">
                <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-800"></div>
                <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-800"></div>
                <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-800"></div>
            </div>
        </div>
    </div>

@elseif($skeletonType === 'cards')
    {{-- ========================================================================= --}}
    {{-- 2. SKELETON KARTU METRIK STATISTIK (DASHBOARD KPI) --}}
    {{-- ========================================================================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ $cardCount }} gap-5 animate-pulse">
        @for($c = 0; $c < $cardCount; $c++)
            <div class="relative bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-4 overflow-hidden">
                <div class="flex items-center justify-between gap-4">
                    <div class="w-13 h-13 rounded-2xl bg-slate-200 dark:bg-slate-800"></div>
                    <div class="h-6 w-20 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                </div>
                <div class="space-y-2 pt-2">
                    <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-md w-28"></div>
                    <div class="h-9 bg-slate-200 dark:bg-slate-700 rounded-xl w-24"></div>
                </div>
                <div class="pt-2 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                    <div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded w-36"></div>
                    <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-full w-12"></div>
                </div>
            </div>
        @endfor
    </div>

@elseif($skeletonType === 'form')
    {{-- ========================================================================= --}}
    {{-- 3. SKELETON FORMULIR INPUT ELEGAN --}}
    {{-- ========================================================================= --}}
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 p-6 sm:p-8 space-y-7 shadow-xs animate-pulse">
        <!-- Form Header -->
        <div class="space-y-2 border-b border-slate-100 dark:border-slate-800 pb-5">
            <div class="h-6 bg-slate-200 dark:bg-slate-700 rounded-lg w-1/3"></div>
            <div class="h-3.5 bg-slate-100 dark:bg-slate-800 rounded-md w-1/2"></div>
        </div>
        
        <!-- Grid Inputs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @for($f = 0; $f < $fieldCount; $f++)
                <div class="space-y-2.5">
                    <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md w-32"></div>
                    <div class="h-12 bg-slate-100 dark:bg-slate-800 rounded-2xl w-full border border-slate-200/50 dark:border-slate-700/50"></div>
                </div>
            @endfor
        </div>

        <!-- Textarea / Rich Editor Placeholder -->
        <div class="space-y-2.5">
            <div class="h-3.5 bg-slate-200 dark:bg-slate-700 rounded-md w-40"></div>
            <div class="h-36 bg-slate-100 dark:bg-slate-800 rounded-2xl w-full border border-slate-200/50 dark:border-slate-700/50"></div>
        </div>

        <!-- Form Action Buttons -->
        <div class="pt-5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
            <div class="h-11 bg-slate-100 dark:bg-slate-800 rounded-2xl w-28"></div>
            <div class="h-11 bg-slate-300 dark:bg-slate-700 rounded-2xl w-36"></div>
        </div>
    </div>

@elseif($skeletonType === 'list')
    {{-- ========================================================================= --}}
    {{-- 4. SKELETON DAFTAR / TIMELINE LOG AKTIVITAS --}}
    {{-- ========================================================================= --}}
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 p-6 sm:p-8 space-y-6 shadow-xs animate-pulse">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="h-5 bg-slate-200 dark:bg-slate-700 rounded-lg w-44"></div>
            <div class="h-4 bg-slate-100 dark:bg-slate-800 rounded-md w-20"></div>
        </div>
        <div class="space-y-5">
            @for($it = 0; $it < $itemCount; $it++)
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-2xl bg-slate-200 dark:bg-slate-800 shrink-0"></div>
                    <div class="space-y-2 flex-1 pt-1">
                        <div class="flex items-center justify-between gap-3">
                            <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-md w-2/5"></div>
                            <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-md w-20"></div>
                        </div>
                        <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-md w-4/5"></div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

@elseif($skeletonType === 'gallery')
    {{-- ========================================================================= --}}
    {{-- 5. SKELETON MEDIA & GALERI FOTO --}}
    {{-- ========================================================================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 animate-pulse">
        @for($g = 0; $g < $cardCount; $g++)
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-xs space-y-4 p-4">
                <div class="h-48 bg-slate-200 dark:bg-slate-800 rounded-2xl w-full"></div>
                <div class="space-y-2 px-1">
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-md w-3/4"></div>
                    <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-md w-1/2"></div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-800 px-1">
                    <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded w-20"></div>
                    <div class="w-6 h-6 rounded-lg bg-slate-200 dark:bg-slate-800"></div>
                </div>
            </div>
        @endfor
    </div>

@elseif($skeletonType === 'chart')
    {{-- ========================================================================= --}}
    {{-- 6. SKELETON GRAFIK VISUALISASI --}}
    {{-- ========================================================================= --}}
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 p-6 sm:p-8 space-y-6 shadow-xs animate-pulse">
        <div class="flex items-center justify-between">
            <div class="space-y-2">
                <div class="h-5 bg-slate-200 dark:bg-slate-700 rounded-lg w-48"></div>
                <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-md w-32"></div>
            </div>
            <div class="h-8 w-28 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
        </div>
        <!-- Bar Chart Representation -->
        <div class="h-64 flex items-end justify-between gap-3 pt-6 pb-2 border-b border-slate-100 dark:border-slate-800">
            @php $barHeights = ['h-28', 'h-44', 'h-36', 'h-56', 'h-48', 'h-32', 'h-60', 'h-40', 'h-52', 'h-36', 'h-48', 'h-58']; @endphp
            @foreach($barHeights as $bh)
                <div class="w-full {{ $bh }} bg-slate-200 dark:bg-slate-800 rounded-t-xl"></div>
            @endforeach
        </div>
        <div class="flex items-center justify-between text-xs text-slate-300">
            <div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded w-12"></div>
            <div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded w-12"></div>
            <div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded w-12"></div>
            <div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded w-12"></div>
        </div>
    </div>
@endif
