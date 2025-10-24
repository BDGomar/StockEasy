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

    public function show()
    {
        // Récupérer les bilans depuis la base de données
        $bilans = Bilan::all();

        // Retourner la vue 'bilans.show' avec les données
        return view('bilans.bilan', compact('bilans'));
    }


    public function create()
    {
        $existingBilan = Bilan::whereDate('date', Carbon::today())->first();
        if ($existingBilan) {
            if(Auth::user()->role === 'Admin'){
                return redirect()->route('dashboard')->with('error', 'Un bilan existe déjà pour aujourd\'hui.');
            }
            elseif(Auth::user()->role === 'Vendeur'){
                return redirect()->route('vendeur.dashboard')->with('error', 'Un bilan existe déjà pour aujourd\'hui.');
            }
            else{
                return redirect()->route('gestionnaire.dashboard')->with('error', 'Un bilan existe déjà pour aujourd\'hui.');
            }
        }
        // Calcule la somme totale des encaissements de la journée
        $total = Invoice::whereDate('created_at', Carbon::today())->sum('amount_paid');
        $userName = Auth::user()->name;

        // Crée un nouveau bilan
        Bilan::create([
            'date' => Carbon::today(),
            'montant' => $total,
            'user_name' => $userName,
        ]);

        if(Auth::user()->role === 'Admin'){
            return redirect()->route('dashboard')->with('success', 'Nouveau bilan créé avec succès.');
        }
        elseif(Auth::user()->role === 'Vendeur'){
            return redirect()->route('vendeur.dashboard')->with('success', 'Nouveau bilan créé avec succès.');
        }
        else{
            return redirect()->route('gestionnaire.dashboard')->with('success', 'Nouveau bilan créé avec succès.');
        }
    }
}
