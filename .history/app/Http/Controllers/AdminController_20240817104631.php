<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function showSetPasswordForm()
    {
        return view('admin.set_password');
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8',
        ]);

            // Récupérer le mot de passe administrateur actuel
        $adminPassword = DB::table('admin_settings')->where('key', 'admin_password')->value('value');

        // Vérifier si l'ancien mot de passe est correct
        if (!Hash::check($request->current_password, $adminPassword)) {
            return redirect()->back()->withErrors(['current_password' => 'L\'ancien mot de passe est incorrect.']);
        }
         // Mettre à jour le mot de passe
        DB::table('admin_settings')->updateOrInsert(
            ['key' => 'admin_password'],
            ['value' => Hash::make($request->password)]
        );

        return redirect()->back()->with('success', 'Mot de passe administrateur enregistré avec succès.');
    }
    public function deleteHistory(Request $request)
{
    $request->validate([
        'password' => 'required|string',
    ]);

    $adminPassword = DB::table('admin_settings')->where('key', 'admin_password')->value('value');

    if (Hash::check($request->password, $adminPassword)) {
        DB::table('histories')->truncate();
        return response()->json(['success' => true]);
    } else {
        return response()->json(['success' => false]);
    }
}

}
