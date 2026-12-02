<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Profile;
use App\Models\Village;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profil = Profile::first();
        $desaKelurahan = Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")
            ->orderByDesc('population_count')
            ->get()
            ->map(function ($v) {
                return (object)[
                    'id' => $v->id,
                    'nama' => ($v->type === 'Kelurahan' ? 'Kelurahan ' : 'Desa ') . $v->name,
                    'nama_pendek' => $v->name,
                    'status_administratif' => $v->type,
                    'estimasi_penduduk' => (int) $v->population_count,
                    'nama_pimpinan' => $v->head_name,
                ];
            });

        $totalPop = (int) $desaKelurahan->sum('estimasi_penduduk');
        if ($totalPop <= 0) {
            $totalPop = (int) ($profil->total_population ?? 25670);
        }

        // Warna konsisten 1-to-1 dengan Peta Wilayah Administrasi
        $regionColorMap = [
            'bojo'      => '#2563EB',
            'bojo_baru' => '#0891B2',
            'kupa'      => '#059669',
            'mallawa'   => '#D97706',
            'palanro'   => '#DC2626',
            'cilellang' => '#7C3AED',
            'nepo'      => '#EA580C',
            'manuba'    => '#0D9488',
        ];
        $fallbackPalette = ['#2563EB', '#0891B2', '#059669', '#D97706', '#DC2626', '#7C3AED', '#EA580C', '#0D9488'];

        $pieCx = 180.0;
        $pieCy = 180.0;
        $pieR = 172.0;

        $currentDeg = -90.0;
        $chartItems = [];
        $desaKelurahanSortedForPie = $desaKelurahan->sortByDesc('estimasi_penduduk')->values();
        foreach ($desaKelurahanSortedForPie as $index => $v) {
            $pop = (int) $v->estimasi_penduduk;
            $pctNum = $totalPop > 0 ? ($pop / $totalPop) * 100 : 0;
            $spanDeg = ($pctNum / 100.0) * 360.0;
            $geom = $this->buildPieSliceGeometry($currentDeg, $spanDeg, $pieCx, $pieCy, $pieR);
            $currentDeg += $spanDeg;

            $slugKey = strtolower(str_replace(' ', '_', $v->nama_pendek));
            $color = $regionColorMap[$slugKey] ?? $fallbackPalette[$index % count($fallbackPalette)];

            $isLarge = $pctNum >= 10.0;
            if ($isLarge) {
                $labelR = $pctNum >= 25.0 ? 92.0 : 112.0;
                $lx = $pieCx + $labelR * $geom['cosMid'];
                $ly = $pieCy + $labelR * $geom['sinMid'];
                $rotDeg = 0.0;
                $anchor = 'middle';
                $fontSize = $pctNum >= 14.0 ? 11.5 : 10.2;
            } else {
                $labelR = 162.0;
                $lx = $pieCx + $labelR * $geom['cosMid'];
                $ly = $pieCy + $labelR * $geom['sinMid'];
                if ($geom['cosMid'] >= 0) {
                    $rotDeg = $geom['midDeg'];
                    $anchor = 'end';
                } else {
                    $rotDeg = $geom['midDeg'] - 180.0;
                    $anchor = 'start';
                }
                $fontSize = 9.5;
            }

            $chartItems[] = [
                'id' => $v->id,
                'name' => $v->nama,
                'short_name' => $v->nama_pendek,
                'type' => $v->status_administratif,
                'pop' => $pop,
                'pop_str' => number_format($pop, 0, ',', '.') . ' Jiwa',
                'pct' => number_format($pctNum, 2, ',', '.') . '%',
                'pct_num' => round($pctNum, 2),
                'color' => $color,
                'path' => $geom['path'],
                'is_large' => $isLarge,
                'lx' => round($lx, 2),
                'ly' => round($ly, 2),
                'rot_deg' => round($rotDeg, 2),
                'anchor' => $anchor,
                'font_size' => $fontSize,
            ];
        }

        $kelurahanList = $desaKelurahan->where('status_administratif', 'Kelurahan');
        $desaList = $desaKelurahan->where('status_administratif', 'Desa');

        $kelPop = (int) $kelurahanList->sum('estimasi_penduduk');
        $desPop = (int) $desaList->sum('estimasi_penduduk');

        $kelPct = $totalPop > 0 ? ($kelPop / $totalPop) * 100 : 0;
        $desPct = $totalPop > 0 ? ($desPop / $totalPop) * 100 : 0;

        $kelSpanDeg = ($kelPct / 100.0) * 360.0;
        $desSpanDeg = ($desPct / 100.0) * 360.0;
        $kelGeom = $this->buildPieSliceGeometry(-90.0, $kelSpanDeg, $pieCx, $pieCy, $pieR);
        $desGeom = $this->buildPieSliceGeometry(-90.0 + $kelSpanDeg, $desSpanDeg, $pieCx, $pieCy, $pieR);

        $kelCentroidR = $kelSpanDeg > 0 ? min(92.0, max(62.0, (4.0 * $pieR * sin(deg2rad(min($kelSpanDeg, 180.0) / 2.0))) / (3.0 * deg2rad(max($kelSpanDeg, 1.0))))) : 85.0;
        $desCentroidR = $desSpanDeg > 0 ? min(92.0, max(64.0, (4.0 * $pieR * sin(deg2rad(min($desSpanDeg, 180.0) / 2.0))) / (3.0 * deg2rad(max($desSpanDeg, 1.0))))) : 70.0;

        $compareData = [
            'kel' => [
                'title' => $kelurahanList->count() . ' Kelurahan',
                'count' => $kelurahanList->count(),
                'pop' => $kelPop,
                'popStr' => number_format($kelPop, 0, ',', '.') . ' Jiwa',
                'pct' => number_format($kelPct, 2, ',', '.') . '%',
                'pct_num' => round($kelPct, 1),
                'path' => $kelGeom['path'],
                'lx' => round($pieCx + $kelCentroidR * $kelGeom['cosMid'], 2),
                'ly' => round($pieCy + $kelCentroidR * $kelGeom['sinMid'], 2),
                'color' => '#2563EB',
                'namesFormatted' => $kelurahanList->map(fn($v) => "<strong>{$v->nama}</strong> (" . number_format($v->estimasi_penduduk, 0, ',', '.') . ")")->implode(', '),
                'namesShort' => $kelurahanList->pluck('nama_pendek')->implode(', '),
            ],
            'des' => [
                'title' => $desaList->count() . ' Desa',
                'count' => $desaList->count(),
                'pop' => $desPop,
                'popStr' => number_format($desPop, 0, ',', '.') . ' Jiwa',
                'pct' => number_format($desPct, 2, ',', '.') . '%',
                'pct_num' => round($desPct, 1),
                'path' => $desGeom['path'],
                'lx' => round($pieCx + $desCentroidR * $desGeom['cosMid'], 2),
                'ly' => round($pieCy + $desCentroidR * $desGeom['sinMid'], 2),
                'color' => '#059669',
                'namesFormatted' => $desaList->map(fn($v) => "<strong>{$v->nama}</strong> (" . number_format($v->estimasi_penduduk, 0, ',', '.') . ")")->implode(', '),
                'namesShort' => $desaList->pluck('nama_pendek')->implode(', '),
            ],
        ];

        // Data Persentase Luas Wilayah Kelurahan & Desa (BPS Kabupaten Barru) - warna sama dengan Peta Administrasi
        $areaRaw = [
            ['id' => 'nepo',      'short_name' => 'Nepo',      'type' => 'Desa',      'area' => 94.7, 'pct_val' => 43.75],
            ['id' => 'manuba',    'short_name' => 'Manuba',    'type' => 'Desa',      'area' => 36.9, 'pct_val' => 17.05],
            ['id' => 'bojo',      'short_name' => 'Bojo',      'type' => 'Desa',      'area' => 20.4, 'pct_val' => 9.42],
            ['id' => 'kupa',      'short_name' => 'Kupa',      'type' => 'Desa',      'area' => 20.2, 'pct_val' => 9.35],
            ['id' => 'bojo_baru', 'short_name' => 'Bojo Baru', 'type' => 'Kelurahan', 'area' => 18.4, 'pct_val' => 8.49],
            ['id' => 'cilellang', 'short_name' => 'Cilellang', 'type' => 'Desa',      'area' => 13.9, 'pct_val' => 6.40],
            ['id' => 'mallawa',   'short_name' => 'Mallawa',   'type' => 'Kelurahan', 'area' => 7.5,  'pct_val' => 3.47],
            ['id' => 'palanro',   'short_name' => 'Palanro',   'type' => 'Kelurahan', 'area' => 4.5,  'pct_val' => 2.08],
        ];

        $pctSum = array_sum(array_column($areaRaw, 'pct_val'));
        $currentDeg = -90.0;
        $areaChartItems = [];

        foreach ($areaRaw as $item) {
            $spanDeg = ($item['pct_val'] / $pctSum) * 360.0;
            $geom = $this->buildPieSliceGeometry($currentDeg, $spanDeg, $pieCx, $pieCy, $pieR);
            $currentDeg += $spanDeg;

            $isLarge = $item['pct_val'] >= 15.0;
            if ($isLarge) {
                $labelR = $item['pct_val'] >= 40.0 ? 86.0 : 108.0;
                $lx = $pieCx + $labelR * $geom['cosMid'];
                $ly = $pieCy + $labelR * $geom['sinMid'];
                $rotDeg = 0.0;
                $anchor = 'middle';
                $fontSize = $item['pct_val'] >= 40.0 ? 13.5 : 12.0;
            } else {
                $labelR = $item['pct_val'] < 3.0 ? 166.0 : ($item['pct_val'] < 5.0 ? 165.0 : 162.0);
                $lx = $pieCx + $labelR * $geom['cosMid'];
                $ly = $pieCy + $labelR * $geom['sinMid'];
                if ($geom['cosMid'] >= 0) {
                    $rotDeg = $geom['midDeg'];
                    $anchor = 'end';
                } else {
                    $rotDeg = $geom['midDeg'] - 180.0;
                    $anchor = 'start';
                }
                $fontSize = $item['pct_val'] < 3.0 ? 8.8 : ($item['pct_val'] < 5.0 ? 9.8 : 10.5);
            }

            $areaChartItems[] = [
                'id' => $item['id'],
                'key' => 'area_' . $item['id'],
                'name' => $item['type'] . ' ' . $item['short_name'],
                'short_name' => $item['short_name'],
                'type' => $item['type'],
                'area' => $item['area'],
                'area_str' => number_format($item['area'], 1, ',', '.') . ' km²',
                'pct' => number_format($item['pct_val'], 2, ',', '.') . '%',
                'pct_val' => $item['pct_val'],
                'color' => $regionColorMap[$item['id']] ?? '#2563EB',
                'text_color' => '#FFFFFF',
                'path' => $geom['path'],
                'is_large' => $isLarge,
                'lx' => round($lx, 2),
                'ly' => round($ly, 2),
                'rot_deg' => round($rotDeg, 2),
                'anchor' => $anchor,
                'font_size' => $fontSize,
            ];
        }

        $totalAreaKm2 = array_sum(array_column($areaRaw, 'area'));
        $kelAreaPct = array_sum(array_column(array_filter($areaRaw, fn($r) => $r['type'] === 'Kelurahan'), 'pct_val'));
        $desAreaPct = array_sum(array_column(array_filter($areaRaw, fn($r) => $r['type'] === 'Desa'), 'pct_val'));

        $areaSummary = [
            'total_str' => number_format($totalAreaKm2, 2, ',', '.') . ' km²',
            'kel_pct' => number_format($kelAreaPct, 2, ',', '.') . '%',
            'des_pct' => number_format($desAreaPct, 2, ',', '.') . '%',
        ];

        $officials = $profil ? ($profil->officials_data ?? []) : [];
        $faqs = Faq::where('is_aktif', true)->orderBy('urutan')->get();

        return view('public.profile', compact(
            'profil',
            'desaKelurahan',
            'officials',
            'totalPop',
            'chartItems',
            'compareData',
            'areaChartItems',
            'areaSummary',
            'faqs'
        ));
    }

    /**
     * Hitung path sektor pie chart SVG dan posisi tengah sudut sektor.
     */
    private function buildPieSliceGeometry(float $startDeg, float $spanDeg, float $cx = 180.0, float $cy = 180.0, float $r = 172.0): array
    {
        $midDeg = $startDeg + ($spanDeg / 2.0);
        $cosMid = cos(deg2rad($midDeg));
        $sinMid = sin(deg2rad($midDeg));

        if ($spanDeg <= 0.0) {
            return ['path' => '', 'midDeg' => $midDeg, 'cosMid' => $cosMid, 'sinMid' => $sinMid];
        }

        if ($spanDeg >= 359.9) {
            $path = sprintf(
                'M %.2f,%.2f A %.2f,%.2f 0 1,1 %.2f,%.2f A %.2f,%.2f 0 1,1 %.2f,%.2f Z',
                $cx, $cy - $r, $r, $r, $cx, $cy + $r, $r, $r, $cx, $cy - $r
            );
            return ['path' => $path, 'midDeg' => $midDeg, 'cosMid' => $cosMid, 'sinMid' => $sinMid];
        }

        $endDeg = $startDeg + $spanDeg;
        $x1 = $cx + $r * cos(deg2rad($startDeg));
        $y1 = $cy + $r * sin(deg2rad($startDeg));
        $x2 = $cx + $r * cos(deg2rad($endDeg));
        $y2 = $cy + $r * sin(deg2rad($endDeg));
        $largeArc = $spanDeg > 180.0 ? 1 : 0;

        $path = sprintf(
            'M %.2f,%.2f L %.2f,%.2f A %.2f,%.2f 0 %d,1 %.2f,%.2f Z',
            $cx, $cy, $x1, $y1, $r, $r, $largeArc, $x2, $y2
        );

        return ['path' => $path, 'midDeg' => $midDeg, 'cosMid' => $cosMid, 'sinMid' => $sinMid];
    }
}

