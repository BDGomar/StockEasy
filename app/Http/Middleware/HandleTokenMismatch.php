<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HandleTokenMismatch extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try {
            return parent::handle($request, $next);
        } catch (TokenMismatchException $e) {
            // Si l'utilisateur est connecté, le déconnecter et rediriger vers la page de connexion
            if (Auth::check()) {
                Auth::logout();
                Session::flush();
                
                return redirect()->route('login')
                    ->with('error', 'Votre session a expiré. Veuillez vous reconnecter.');
            }
            
            // Si l'utilisateur n'est pas connecté, rediriger vers la page de connexion
            return redirect()->route('login')
                ->with('error', 'Votre session a expiré. Veuillez vous reconnecter.');
        }
    }
}