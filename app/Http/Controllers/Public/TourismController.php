<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Services\TourismService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourismController extends Controller
{
    /**
     * Menampilkan laman utama pariwisata (Katalog Destinasi Wisata)
     */
    public function index(): View
    {
        $profile = Profile::first();
        $destinasiWisata = TourismService::getAll();

        // Titik Koordinat Pusat Kecamatan Mallusetasi (Kantor Camat)
        $centerCoords = [
            'name' => 'Kantor Camat Mallusetasi (Palanro)',
            'lat' => -4.1834,
            'lng' => 119.6272,
        ];

        return view('public.tourism.index', compact('destinasiWisata', 'profile', 'centerCoords'));
    }

    /**
     * Menampilkan laman baru detail spesifik objek wisata yang dipilih
     */
    public function show(string $slug): View
    {
        $profile = Profile::first();
        $wisata = TourismService::getBySlug($slug);

        if (!$wisata) {
            abort(404, 'Objek wisata tidak ditemukan.');
        }

        // Destinasi wisata lainnya untuk rekomendasi jelajah
        $otherWisata = collect(TourismService::getAll())
            ->where('slug', '!=', $slug)
            ->values()
            ->all();

        return view('public.tourism.show', compact('wisata', 'otherWisata', 'profile'));
    }
}
