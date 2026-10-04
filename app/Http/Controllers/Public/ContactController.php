<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Contact;
use App\Http\Requests\Public\ContactFormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('public.contact');
    }

    public function store(ContactFormRequest  $request): RedirectResponse
    {
        $validated = $request->valdiated;
        Contact::create($validated);
        return redirect::back()->with('success', 'Votre message a bien été envoyé ! Merci');
    }
}
