<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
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
        $request->authenticate();

        $request->session()->regenerate();

        // Obtenir le rôle de l'utilisateur authentifié
    $role = Auth::user()->role;

    // Redirection en fonction du rôle
    switch ($role) {
        case 'Admin':
            return redirect()->route('admin.dashboard');
        case 'Gestionnaire de Stock':
            return redirect()->route('gestionnaire.dashboard');
        case 'Vendeur':
            return redirect()->route('vendeur.dashboard');
        default:
            return redirect()->intended(RouteServiceProvider::HOME);
    }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
