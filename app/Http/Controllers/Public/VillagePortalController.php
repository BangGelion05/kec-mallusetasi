<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VillagePortalController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('profile');
    }
}

