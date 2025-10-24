<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bilan;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BilanController extends Controller
{
    public function index()
    {
        $bilans = Bilan::all();
        return view('bilans.index', compact('bilans'));
    }

    public function create()
    {
        // Calcule la somme totale des encaissements de la journée
        $total = Invoice::whereDate('created_at', Carbon::today())->sum('total');
        $userName = Auth::user()->name;

        // Crée un nouveau bilan
        Bilan::create([
            'date' => Carbon::today(),
            'montant' => $total,
            'user_name' => $userName,
        ]);

        return redirect()->route('bilans.index')->with('success', 'Nouveau bilan créé avec succès.');
    }

    public function showBilans()
{
    $bilans = Bilan::all();
    return view('bilans.bilan', compact('bilans')); // Assurez-vous que 'bilans.bilan' est le bon chemin
}
}
