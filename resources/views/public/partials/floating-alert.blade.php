{{-- 
    =============================================================================
    FLOATING ALERT TOAST NOTIFICATION - KECAMATAN MALLUSETASI (REUSABLE)
    =============================================================================
    
    Fitur:
    1. Otomatis: Muncul mengambang (floating) di pojok atas saat ada session flash:
       session('success'), session('error')/session('danger'), session('warning'), session('info')/session('status').
    2. Auto-close timer dengan animasi progress bar (dapat di-pause saat kursor di-hover).
    3. Tombol dismiss silang (x) untuk menutup manual secara instan.
    4. JavaScript Global Helper:
       - window.showFloatingAlert(type, message, title, timeout)
       - window.toast(message, type, title)
    5. Alpine.js Dispatch:
       - $dispatch('show-floating-alert', { type: 'success', message: '...', title: '...' })
--}}

<div 
    id="floating-alert-container"
    x-data="{
        alerts: [],
        add(type, title, message, timeout = 6500) {
            const id = 'toast_' + Date.now() + '_' + Math.random().toString(36).substring(2, 7);
            const alertItem = {
                id,
                type: type || 'info',
                title: title || this.getDefaultTitle(type),
                message: message || '',
                progress: 100,
                paused: false,
                timeout: timeout,
                timer: null
            };

            this.alerts.push(alertItem);

            this.$nextTick(() => {
                this.startProgress(alertItem);
            });
        },
        getDefaultTitle(type) {
            switch(type) {
                case 'success': return 'Operasi Berhasil';
                case 'error':
                case 'danger': return 'Perhatian Sistem';
                case 'warning': return 'Peringatan Sistem';
                default: return 'Pemberitahuan Informasi';
            }
        },
        startProgress(item) {
            const step = 50;
            const decrement = (step / item.timeout) * 100;
            
            item.timer = setInterval(() => {
                if (!item.paused) {
                    item.progress -= decrement;
                    if (item.progress <= 0) {
                        this.remove(item.id);
                    }
                }
            }, step);
        },
        remove(id) {
            const idx = this.alerts.findIndex(a => a.id === id);
            if (idx !== -1) {
                if (this.alerts[idx].timer) {
                    clearInterval(this.alerts[idx].timer);
                }
                this.alerts.splice(idx, 1);
            }
        }
    }"
    x-init="
        @if (session('success') || session('error') || session('danger') || session('warning') || session('info') || session('status'))
            @php
                $fType = session('success') ? 'success' : (session('error') || session('danger') ? 'error' : (session('warning') ? 'warning' : 'info'));
                $fMsg = session('success') ?: (session('error') ?: (session('danger') ?: (session('warning') ?: (session('info') ?: session('status')))));
                $fTitle = session('success') ? 'Berhasil Disimpan' : (session('error') || session('danger') ? 'Terjadi Kesalahan' : (session('warning') ? 'Peringatan Sistem' : 'Pemberitahuan'));
            @endphp
            add('{{ $fType }}', '{{ addslashes($fTitle) }}', '{{ addslashes($fMsg) }}');
        @endif
    "
    @show-floating-alert.window="add($event.detail.type, $event.detail.title, $event.detail.message, $event.detail.timeout)"
    class="fixed top-5 right-5 sm:top-6 sm:right-6 z-[99999] max-w-sm sm:max-w-md w-[calc(100%-2.5rem)] pointer-events-none flex flex-col gap-3"
    role="region"
    aria-label="Pemberitahuan Sistem"
>
    <template x-for="alert in alerts" :key="alert.id">
        <div 
            x-show="true"
            x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
            x-transition:enter-start="opacity-0 -translate-y-3 sm:translate-y-0 sm:translate-x-8 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-2 sm:translate-y-0 sm:translate-x-8 scale-95"
            @mouseenter="alert.paused = true"
            @mouseleave="alert.paused = false"
            class="pointer-events-auto relative overflow-hidden rounded-2xl bg-white/95 border shadow-2xl backdrop-blur-xl transition-all"
            :class="{
                'border-emerald-500/30 shadow-emerald-950/10': alert.type === 'success',
                'border-rose-500/30 shadow-rose-950/10': alert.type === 'error' || alert.type === 'danger',
                'border-amber-500/30 shadow-amber-950/10': alert.type === 'warning',
                'border-blue-500/30 shadow-blue-950/10': alert.type === 'info'
            }"
            role="alert"
        >
            <!-- Left Accent Strip -->
            <div 
                class="absolute left-0 top-0 bottom-0 w-1.5"
                :class="{
                    'bg-gradient-to-b from-emerald-500 to-teal-600': alert.type === 'success',
                    'bg-gradient-to-b from-rose-500 to-red-600': alert.type === 'error' || alert.type === 'danger',
                    'bg-gradient-to-b from-amber-500 to-orange-600': alert.type === 'warning',
                    'bg-gradient-to-b from-blue-600 to-sky-500': alert.type === 'info'
                }"
            ></div>

            <div class="p-4 sm:p-4.5 flex items-start gap-3.5 pl-5">
                <!-- Icon Badge -->
                <div 
                    class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-md text-white text-base"
                    :class="{
                        'bg-gradient-to-tr from-emerald-600 to-teal-500 shadow-emerald-500/30': alert.type === 'success',
                        'bg-gradient-to-tr from-rose-600 to-red-500 shadow-rose-500/30': alert.type === 'error' || alert.type === 'danger',
                        'bg-gradient-to-tr from-amber-600 to-orange-500 shadow-amber-500/30': alert.type === 'warning',
                        'bg-gradient-to-tr from-blue-600 to-sky-500 shadow-blue-500/30': alert.type === 'info'
                    }"
                >
                    <i :class="{
                        'fa-solid fa-circle-check': alert.type === 'success',
                        'fa-solid fa-circle-exclamation': alert.type === 'error' || alert.type === 'danger',
                        'fa-solid fa-triangle-exclamation': alert.type === 'warning',
                        'fa-solid fa-circle-info': alert.type === 'info'
                    }"></i>
                </div>

                <!-- Text Content -->
                <div class="flex-1 min-w-0 pr-1">
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span 
                            class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider border"
                            :class="{
                                'bg-emerald-500/10 text-emerald-700 border-emerald-500/20': alert.type === 'success',
                                'bg-rose-500/10 text-rose-700 border-rose-500/20': alert.type === 'error' || alert.type === 'danger',
                                'bg-amber-500/10 text-amber-700 border-amber-500/20': alert.type === 'warning',
                                'bg-blue-500/10 text-blue-700 border-blue-500/20': alert.type === 'info'
                            }"
                            x-text="alert.type === 'success' ? 'BERHASIL' : (alert.type === 'error' || alert.type === 'danger' ? 'PERHATIAN' : (alert.type === 'warning' ? 'PERINGATAN' : 'INFORMASI'))"
                        ></span>
                        <h5 class="text-xs sm:text-sm font-black tracking-tight text-slate-900" x-text="alert.title"></h5>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-600 font-medium" x-text="alert.message"></p>
                </div>

                <!-- Close Button -->
                <button 
                    type="button" 
                    @click="remove(alert.id)" 
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer -mr-1"
                    aria-label="Tutup notifikasi"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <!-- Auto Close Progress Bar -->
            <div class="h-1 w-full bg-slate-100 overflow-hidden">
                <div 
                    class="h-full transition-all duration-75 ease-linear"
                    :class="{
                        'bg-gradient-to-r from-emerald-500 to-teal-500': alert.type === 'success',
                        'bg-gradient-to-r from-rose-500 to-red-500': alert.type === 'error' || alert.type === 'danger',
                        'bg-gradient-to-r from-amber-500 to-orange-500': alert.type === 'warning',
                        'bg-gradient-to-r from-blue-500 to-sky-500': alert.type === 'info'
                    }"
                    :style="`width: ${alert.progress}%`"
                ></div>
            </div>
        </div>
    </template>
</div>

<script>
    /**
     * Global JavaScript Helpers untuk Floating Alert
     */
    window.showFloatingAlert = function(type, message, title, timeout) {
        window.dispatchEvent(new CustomEvent('show-floating-alert', {
            detail: {
                type: type || 'info',
                message: message || '',
                title: title || '',
                timeout: timeout || 6500
            }
        }));
    };

    window.toast = function(message, type = 'info', title = null) {
        window.showFloatingAlert(type, message, title);
    };
</script>
