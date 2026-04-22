<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

/**
 * Contrôleur d'authentification.
 * Adapté à la table : utilisateur (champs : nom, prenom, email, password, role, tel)
 */
class AuthController extends Controller
{
    private const MSG_TOKEN_INVALIDE  = 'Token invalide ou absent';
    private const MSG_USER_NON_TROUVE = 'Utilisateur non trouvé';

    /**
     * Inscription d'un utilisateur.
     * Route : POST /api/register
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:utilisateur,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:APPRENANT,FORMATEUR',
            'tel'      => 'nullable|string|max:20',
        ]);

        $user = Utilisateur::create([
            'nom'      => $request->input('nom'),
            'prenom'   => $request->input('prenom'),
            'email'    => $request->input('email'),
            'password' => $request->input('password'),
            'role'     => $request->input('role'),
            'tel'      => $request->input('tel'),
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    /**
     * Connexion d'un utilisateur.
     * Route : POST /api/login
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email'    => $request->input('email'),
            'password' => $request->input('password'),
        ];

        $token = JWTAuth::attempt($credentials);

        if (! $token) {
            return response()->json(['message' => 'Email ou mot de passe incorrect'], 401);
        }

        return response()->json([
            'message' => 'Connexion réussie',
            'token'   => $token,
            'user'    => auth('api')->user(),
        ]);
    }

    /**
     * Profil de l'utilisateur connecté.
     * Route : GET /api/profile
     */
    public function profile(): JsonResponse
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (! $user) {
                return response()->json(['message' => self::MSG_USER_NON_TROUVE], 404);
            }

            return response()->json(['user' => $user]);

        } catch (JWTException $e) {
            return response()->json(['message' => self::MSG_TOKEN_INVALIDE], 401);
        }
    }

    /**
     * Déconnexion de l'utilisateur.
     * Route : POST /api/logout
     */
    public function logout(): JsonResponse
    {
        try {
            JWTAuth::parseToken()->invalidate();

            return response()->json(['message' => 'Déconnexion réussie']);

        } catch (JWTException $e) {
            return response()->json(['message' => self::MSG_TOKEN_INVALIDE], 401);
        }
    }
}