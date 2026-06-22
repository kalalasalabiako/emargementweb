<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiAuthController extends Controller
{
    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validation des champs envoyés par le mobile
        |--------------------------------------------------------------------------
        */
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Recherche de l'utilisateur par email
        |--------------------------------------------------------------------------
        */
        $user = User::where('email', $data['email'])->first();

        /*
        |--------------------------------------------------------------------------
        | Vérification de l'utilisateur et du mot de passe
        |--------------------------------------------------------------------------
        */
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Bloquer les admins sur l'application mobile
        |--------------------------------------------------------------------------
        */
        if ($user->role === 'admin') {
            return response()->json([
                'message' => 'Les administrateurs ne peuvent pas se connecter sur mobile.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Création du token Sanctum
        |--------------------------------------------------------------------------
        */
        $token = $user->createToken('mobile-token')->plainTextToken;

        /*
        |--------------------------------------------------------------------------
        | Réponse envoyée au mobile
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'prenom' => $user->prenom,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'classe_id' => $user->classe_id,
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Suppression du token courant
        |--------------------------------------------------------------------------
        */
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }

    public function me(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Informations de l'utilisateur connecté
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'id' => $request->user()->id,
            'name' => $request->user()->name,
            'prenom' => $request->user()->prenom,
            'username' => $request->user()->username,
            'email' => $request->user()->email,
            'role' => $request->user()->role,
            'classe_id' => $request->user()->classe_id,
        ]);
    }
}