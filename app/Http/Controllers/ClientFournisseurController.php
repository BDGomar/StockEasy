<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\FournisseurProduct;


class ClientFournisseurController extends Controller
{
    public function showClients()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    public function showFournisseurs()
    {
        $fournisseurs = Fournisseur::all();
        return view('fournisseurs.index', compact('fournisseurs'));
    }
}
