<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller{
    public function index()
    {
        return view('welcome'); // Retourne la vue 'welcome.blade.php'
    }

    public function accueil()
    {
        return view('accueil'); // Retourne la vue 'destination.blade.php'
    }
}
