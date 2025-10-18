<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'name.required' => 'Le nom de la catégorie est requis.',
            'name.unique' => 'Cette catégorie existe déjà.',
            'name.max' => 'Le nom de la catégorie ne peut pas dépasser 255 caractères.',
            'color.regex' => 'La couleur doit être au format hexadécimal (#RRGGBB).'
        ]);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color ?? '#007bff',
            'is_active' => true
        ]);

        // Redirection selon le rôle de l'utilisateur
        $role = auth()->user()->role;
        switch ($role) {
            case 'Admin':
                return redirect()->route('admin.dashboard')->with('success', 'Catégorie "' . $request->name . '" créée avec succès !')->with('active_tab', 'category');
            case 'Gestionnaire de Stock':
                return redirect()->route('gestionnaire.dashboard')->with('success', 'Catégorie "' . $request->name . '" créée avec succès !')->with('active_tab', 'category');
            case 'Vendeur':
                return redirect()->route('vendeur.dashboard')->with('success', 'Catégorie "' . $request->name . '" créée avec succès !')->with('active_tab', 'category');
            default:
                return redirect()->route('dashboard')->with('success', 'Catégorie "' . $request->name . '" créée avec succès !')->with('active_tab', 'category');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $products = $category->products;
        return view('categories.show', compact('category', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean'
        ], [
            'name.required' => 'Le nom de la catégorie est requis.',
            'name.unique' => 'Cette catégorie existe déjà.',
            'name.max' => 'Le nom de la catégorie ne peut pas dépasser 255 caractères.',
            'color.regex' => 'La couleur doit être au format hexadécimal (#RRGGBB).'
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color ?? '#007bff',
            'is_active' => $request->has('is_active')
        ]);

        // Redirection selon le rôle de l'utilisateur
        $role = auth()->user()->role;
        switch ($role) {
            case 'Admin':
                return redirect()->route('admin.dashboard')->with('success', 'Catégorie "' . $category->name . '" mise à jour avec succès !')->with('active_tab', 'category');
            case 'Gestionnaire de Stock':
                return redirect()->route('gestionnaire.dashboard')->with('success', 'Catégorie "' . $category->name . '" mise à jour avec succès !')->with('active_tab', 'category');
            case 'Vendeur':
                return redirect()->route('vendeur.dashboard')->with('success', 'Catégorie "' . $category->name . '" mise à jour avec succès !')->with('active_tab', 'category');
            default:
                return redirect()->route('dashboard')->with('success', 'Catégorie "' . $category->name . '" mise à jour avec succès !')->with('active_tab', 'category');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Vérifier s'il y a des produits dans cette catégorie
        if ($category->products()->count() > 0) {
            // Redirection selon le rôle de l'utilisateur pour l'erreur
            $role = auth()->user()->role;
            switch ($role) {
                case 'Admin':
                    return redirect()->route('admin.dashboard')
                        ->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.')
                        ->with('active_tab', 'category');
                case 'Gestionnaire de Stock':
                    return redirect()->route('gestionnaire.dashboard')
                        ->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.')
                        ->with('active_tab', 'category');
                case 'Vendeur':
                    return redirect()->route('vendeur.dashboard')
                        ->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.')
                        ->with('active_tab', 'category');
                default:
                    return redirect()->route('dashboard')
                        ->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.')
                        ->with('active_tab', 'category');
            }
        }

        $category->delete();

        // Redirection selon le rôle de l'utilisateur pour le succès
        $role = auth()->user()->role;
        switch ($role) {
            case 'Admin':
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Catégorie "' . $category->name . '" supprimée avec succès !')
                    ->with('active_tab', 'category');
            case 'Gestionnaire de Stock':
                return redirect()->route('gestionnaire.dashboard')
                    ->with('success', 'Catégorie "' . $category->name . '" supprimée avec succès !')
                    ->with('active_tab', 'category');
            case 'Vendeur':
                return redirect()->route('vendeur.dashboard')
                    ->with('success', 'Catégorie "' . $category->name . '" supprimée avec succès !')
                    ->with('active_tab', 'category');
            default:
                return redirect()->route('dashboard')
                    ->with('success', 'Catégorie "' . $category->name . '" supprimée avec succès !')
                    ->with('active_tab', 'category');
        }
    }
}
