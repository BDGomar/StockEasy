<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            // L'administrateur voit tous les historiques
            $histories = History::all();
        } else {
            // Les vendeurs voient uniquement leurs propres historiques
            $histories = History::where('user_name', Auth::user()->name)->get();
        }

        return view('history', compact('histories'));
    }
}

