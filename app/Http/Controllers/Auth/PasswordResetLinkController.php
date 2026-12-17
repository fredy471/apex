<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Veuillez saisir votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
        ]);

        $status = Password::sendResetLink(['email' => $request->input('email')]);

        if (in_array($status, [Password::RESET_LINK_SENT, Password::INVALID_USER], true)) {
            return back()->with(
                'status',
                'Si cette adresse est associée à un compte, un courriel contenant les instructions de réinitialisation sera envoyé.'
            );
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Une demande vient d’être envoyée récemment. Veuillez patienter avant d’en demander une autre.',
                ]);
        }

        report(new \RuntimeException("Statut inattendu du broker de mot de passe : {$status}"));

        return back()->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Impossible de traiter votre demande pour le moment. Veuillez réessayer.',
            ]);
    }
}
