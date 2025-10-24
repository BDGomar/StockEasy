<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bilan;
use App\Models\Invoice;
use Carbon\Carbon;

class BilanController extends Controller
{
    public function index()
    {
        $bilans = Bilan::all();
        return view('bilans.index', compact('bilans'));
    }

    public function store()
    {
        // Calculer la somme totale des factures du jour
        $totalEncaissements = Invoice::whereDate('created_at', Carbon::today())->sum('total');

        // Créer un nouveau bilan avec la somme des encaissements
        $bilan = new Bilan();
        $bilan->date = Carbon::today();
        $bilan->montant = $totalEncaissements;
        $bilan->save();

        return redirect()->route('bilans.index')->with('success', 'Nouveau bilan créé avec succès.');
    }
}
