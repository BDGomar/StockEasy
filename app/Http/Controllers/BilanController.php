<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bilan;
use App\Models\Invoice;
use App\Models\ReglementFacture;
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

    /**
     * Afficher les détails d'un bilan (factures et règlements du jour)
     */
    public function showDetails($id)
    {
        $bilan = Bilan::findOrFail($id);
        $bilanDate = Carbon::parse($bilan->date)->format('Y-m-d');
        
        // Récupérer les factures créées ce jour-là
        $factures = Invoice::whereDate('created_at', $bilanDate)
            ->where('amount_paid', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($invoice) {
                return [
                    'type' => 'facture',
                    'libelle' => 'Facture #' . str_pad($invoice->id, 7, '0', STR_PAD_LEFT) . ' - ' . $invoice->client,
                    'montant' => $invoice->amount_paid,
                    'date' => $invoice->created_at->format('d/m/Y H:i:s'),
                    'client' => $invoice->client,
                ];
            });
        
        // Récupérer les règlements de crédit effectués ce jour-là
        $reglements = ReglementFacture::whereDate('created_at', $bilanDate)
            ->with('invoice')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($reglement) {
                return [
                    'type' => 'reglement',
                    'libelle' => $reglement->description ?? ('Règlement crédit - Facture #' . str_pad($reglement->invoice_id, 7, '0', STR_PAD_LEFT)),
                    'montant' => $reglement->amount,
                    'date' => $reglement->created_at->format('d/m/Y H:i:s'),
                    'client' => $reglement->invoice->client ?? 'N/A',
                ];
            });
        
        // Fusionner et trier par date
        $entrees = $factures->concat($reglements)->sortBy('date')->values();
        
        return response()->json([
            'success' => true,
            'bilan' => [
                'id' => $bilan->id,
                'date' => Carbon::parse($bilan->date)->format('d/m/Y'),
                'montant_total' => $bilan->montant,
                'user_name' => $bilan->user_name,
            ],
            'entrees' => $entrees,
            'total_factures' => $factures->sum('montant'),
            'total_reglements' => $reglements->sum('montant'),
        ]);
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
        // 1. Montants payés des factures créées aujourd'hui
        $totalFactures = Invoice::whereDate('created_at', Carbon::today())->sum('amount_paid');
        
        // 2. Montants des règlements de factures (règlements de crédit) effectués aujourd'hui
        $totalReglements = ReglementFacture::whereDate('created_at', Carbon::today())->sum('amount');
        
        // Total = factures du jour + règlements de crédit du jour
        $total = $totalFactures + $totalReglements;
        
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
