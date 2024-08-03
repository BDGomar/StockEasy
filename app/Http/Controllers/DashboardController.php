<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Applique le middleware auth pour protéger la route
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Méthode pour afficher la vue du tableau de bord
    public function index()
    {
        return view('dashboard');
    }
}
