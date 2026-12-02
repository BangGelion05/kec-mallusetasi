<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\BmkgWeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Endpoint API prakiraan cuaca terbuka BMKG untuk Kecamatan Mallusetasi
     */
    public function getWeather(Request $request, BmkgWeatherService $service): JsonResponse
    {
        $adm4 = $request->input('adm4', BmkgWeatherService::DEFAULT_ADM4);
        $force = $request->boolean('refresh', false);

        $weatherData = $service->getWeather($adm4, $force);

        return response()->json($weatherData);
    }
}

