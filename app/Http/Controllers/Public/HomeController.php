<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Profile;
use App\Services\BmkgWeatherService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(BmkgWeatherService $weatherService): View
    {
        $profil = Profile::first() ?? new Profile();
        $jadwal = $profil->jadwal_pelayanan;
        $serviceStatus = $profil->service_status;
        $heroSlides = $profil->hero_slides_data ?? [];
        $heroInterval = $profil->hero_rotation_speed;

        $beritaTerbaru = Post::where('is_published', true)
            ->latest('published_at')
            ->latest('created_at')
            ->take(3)
            ->get();

        $cuacaBmkg = $weatherService->getWeather();

        return view('public.home', compact('beritaTerbaru', 'profil', 'jadwal', 'serviceStatus', 'heroSlides', 'heroInterval', 'cuacaBmkg'));
    }
}

