<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('public.about');
    }

    public function faq(): View
    {
         return view('public.home');
    }

}
