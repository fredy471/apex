<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use App\Models\Training;

class HomeController extends Controller
{
    public function index(): View
    {
        $trainings = Training::query()
            ->whereHas('trainingSessions', function ($query) {
                $query->available();
            })
            ->latest()
            ->limit(4)
            ->get();

        return view('public.home', compact('trainings'));
    }
}
