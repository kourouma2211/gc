<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validation des champs
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'photo_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Prépare les données à mettre à jour
        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Mise à jour du mot de passe seulement si renseigné
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Upload de la photo de profil si fournie
       /*  if ($request->hasFile('photo_profil')) {
            $path = $request->file('photo_profil')->store('images/profils', 'public');
            $data['photo_profil'] = $path;
        } */

        // Mise à jour utilisateur
        $user->update($data);

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil mis à jour avec succès ✅');
    }
}
