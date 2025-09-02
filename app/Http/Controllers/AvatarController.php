<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    /**
     * Upload un nouvel avatar pour l'utilisateur connecté
     */
    public function upload(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ]);

        $user = Auth::user();

        // Supprimer l'ancien avatar s'il existe
        if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
            Storage::delete('public/' . $user->avatar);
        }

        // Stocker le nouvel avatar
        $avatarPath = $request->file('avatar')->store('avatars', 'public');

        // Mettre à jour l'utilisateur
        $user->update(['avatar' => $avatarPath]);

        return response()->json([
            'success' => true,
            'message' => 'Avatar mis à jour avec succès',
            'avatar_url' => $user->avatar_url,
        ]);
    }

    /**
     * Supprimer l'avatar de l'utilisateur
     */
    public function delete()
    {
        $user = Auth::user();

        if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
            Storage::delete('public/' . $user->avatar);
            $user->update(['avatar' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Avatar supprimé avec succès',
            'avatar_url' => $user->avatar_url, // Retournera l'avatar par défaut
        ]);
    }

    /**
     * Générer un avatar par défaut avec les initiales
     */
    public function generateDefault()
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'avatar_url' => $user->getDefaultAvatarUrl(),
            'initials' => $user->initials,
        ]);
    }
}
