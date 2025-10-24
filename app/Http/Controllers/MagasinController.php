<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use Illuminate\Http\Request;

class MagasinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $magasins = Magasin::orderByDesc('created_at')->paginate(15);
        return view('magasins.index', compact('magasins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('magasins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
        ]);

        $magasin = Magasin::create($validated);

        return redirect()->route('magasins.show', $magasin)->with('success', 'Magasin créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Magasin $magasin)
    {
        return view('magasins.show', compact('magasin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Magasin $magasin)
    {
        return view('magasins.edit', compact('magasin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Magasin $magasin)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
        ]);

        $magasin->update($validated);

        return redirect()->route('magasins.show', $magasin)->with('success', 'Magasin mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Magasin $magasin)
    {
        $magasin->delete();
        return redirect()->route('magasins.index')->with('success', 'Magasin supprimé.');
    }
}
