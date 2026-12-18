<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ContactFormRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('public.contact');
    }

    public function store(ContactFormRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        Contact::create($validated);

        return redirect()->route('contact.create')->with('success', 'Votre message a bien été envoyé ! Merci');
    }
}
