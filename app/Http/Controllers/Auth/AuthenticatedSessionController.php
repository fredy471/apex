<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Traits\HasRoles;

class AuthenticatedSessionController extends Controller
{
    use HasRoles;
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

    public function store(LoginRequest $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back()->withErrors([
                'email' => 'Impossible de traiter cette demande.',
            ])->onlyInput('email');
        }
        $request->authenticate();
        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Votre compte est désactivé. Veuillez contacter l’administration.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return match (true) {
            $user->hasRole('admin') => redirect()->intended(route('admin.dashboard', absolute: false)),
            $user->hasRole('trainer') => redirect()->intended(route('trainer.dashboard', absolute: false)),
            $user->hasRole('student') => redirect()->intended(route('student.trainings.index', absolute: false)),
            default => redirect()->intended(route('student.dashboard', absolute: false)),
        };
    }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
