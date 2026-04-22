<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

/**
 * Contrôleur de gestion des formations.
 * Adapté à la table : formation
 * Champs : nom, description, prix, duree, niveau, id_categorie, id_formateur, date_debut, date_maj
 */
class FormationController extends Controller
{
    private const MSG_TOKEN_INVALIDE  = 'Token invalide ou absent';
    private const MSG_USER_NON_TROUVE = 'Utilisateur non trouvé';
    private const MSG_FORMATION_INTRO = 'Formation introuvable';

    /**
     * Liste des formations avec filtres optionnels.
     * Route : GET /api/formations
     */
    public function index(Request $request): JsonResponse
    {
        $query = Formation::with('formateur:id,nom,prenom,email')
            ->withCount('inscriptions');

        // Filtre par mot-clé (sur le champ "nom" dans notre table)
        if ($request->filled('recherche')) {
            $motCle = $request->input('recherche');
            $query->where(function ($q) use ($motCle) {
                $q->where('nom', 'like', '%' . $motCle . '%')
                  ->orWhere('description', 'like', '%' . $motCle . '%');
            });
        }

        // Filtre par catégorie (id_categorie)
        if ($request->filled('id_categorie')) {
            $query->where('id_categorie', $request->input('id_categorie'));
        }

        // Filtre par niveau
        if ($request->filled('niveau')) {
            $query->where('niveau', $request->input('niveau'));
        }

        // Exclure les formations archivées
        $query->where('est_archive', false);

        return response()->json($query->get());
    }

    /**
     * Formations du formateur connecté.
     * Route : GET /api/mes-formations
     */
    public function mesFormations(): JsonResponse
    {
        $reponse = response()->json(['message' => self::MSG_TOKEN_INVALIDE], 401);

        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (! $user) {
                $reponse = response()->json(['message' => self::MSG_USER_NON_TROUVE], 404);
            } elseif ($user->role !== 'FORMATEUR') {
                $reponse = response()->json(['message' => 'Seul un formateur peut accéder à cette route'], 403);
            } else {
                $formations = Formation::with('categorie:id,nom')
                    ->withCount('inscriptions')
                    ->where('id_formateur', $user->id)
                    ->get();

                $reponse = response()->json($formations);
            }
        } catch (JWTException $e) {
            // reponse 401 déjà définie
        }

        return $reponse;
    }

    /**
     * Créer une nouvelle formation.
     * Route : POST /api/formations
     */
    public function store(Request $request): JsonResponse
    {
        $reponse = response()->json(['message' => self::MSG_TOKEN_INVALIDE], 401);

        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (! $user) {
                $reponse = response()->json(['message' => self::MSG_USER_NON_TROUVE], 404);
            } elseif ($user->role !== 'FORMATEUR') {
                $reponse = response()->json(['message' => 'Seul un formateur peut créer une formation'], 403);
            } else {
                $request->validate([
                    'nom'          => 'required|string|max:150',
                    'description'  => 'nullable|string',
                    'prix'         => 'required|numeric|min:0',
                    'duree'        => 'required|integer|min:1',
                    'niveau'       => 'required|in:DEBUTANT,INTERMEDIAIRE,AVANCE',
                    'id_categorie' => 'required|exists:categorie,id',
                    'date_debut'   => 'nullable|date',
                ]);

                $formation = Formation::create([
                    'nom'          => $request->nom,
                    'description'  => $request->description,
                    'prix'         => $request->prix,
                    'duree'        => $request->duree,
                    'niveau'       => $request->niveau,
                    'id_categorie' => $request->id_categorie,
                    'id_formateur' => $user->id,
                    'date_debut'   => $request->date_debut,
                    'date_maj'     => now(),
                    'nombre_de_vues' => 0,
                ]);

                ActivityLogService::creationFormation($formation->id, $user->id);

                $reponse = response()->json([
                    'message'   => 'Formation créée avec succès',
                    'formation' => $formation,
                ], 201);
            }
        } catch (JWTException $e) {
            // reponse 401 déjà définie
        }

        return $reponse;
    }

    /**
     * Mettre à jour une formation.
     * Route : PUT /api/formations/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $reponse = response()->json(['message' => self::MSG_TOKEN_INVALIDE], 401);

        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (! $user) {
                $reponse = response()->json(['message' => self::MSG_USER_NON_TROUVE], 404);
            } else {
                $formation = Formation::find($id);

                if (! $formation) {
                    $reponse = response()->json(['message' => self::MSG_FORMATION_INTRO], 404);
                } elseif ($user->role !== 'FORMATEUR' || $formation->id_formateur !== $user->id) {
                    $reponse = response()->json(['message' => 'Action non autorisée'], 403);
                } else {
                    // Valeurs avant modification (pour MongoDB)
                    $oldValues = [
                        'nom'         => $formation->nom,
                        'description' => $formation->description,
                        'niveau'      => $formation->niveau,
                        'prix'        => $formation->prix,
                    ];

                    $request->validate([
                        'nom'          => 'required|string|max:150',
                        'description'  => 'nullable|string',
                        'prix'         => 'required|numeric|min:0',
                        'duree'        => 'required|integer|min:1',
                        'niveau'       => 'required|in:DEBUTANT,INTERMEDIAIRE,AVANCE',
                        'id_categorie' => 'required|exists:categorie,id',
                        'date_debut'   => 'nullable|date',
                    ]);

                    $formation->update([
                        'nom'          => $request->nom,
                        'description'  => $request->description,
                        'prix'         => $request->prix,
                        'duree'        => $request->duree,
                        'niveau'       => $request->niveau,
                        'id_categorie' => $request->id_categorie,
                        'date_debut'   => $request->date_debut,
                        'date_maj'     => now(),
                    ]);

                    ActivityLogService::modificationFormation(
                        $formation->id,
                        $user->id,
                        $oldValues,
                        [
                            'nom'         => $request->nom,
                            'description' => $request->description,
                            'niveau'      => $request->niveau,
                            'prix'        => $request->prix,
                        ]
                    );

                    $reponse = response()->json([
                        'message'   => 'Formation mise à jour avec succès',
                        'formation' => $formation,
                    ]);
                }
            }
        } catch (JWTException $e) {
            // reponse 401 déjà définie
        }

        return $reponse;
    }

    /**
     * Supprimer une formation.
     * Route : DELETE /api/formations/{id}
     */
    public function destroy($id): JsonResponse
    {
        $reponse = response()->json(['message' => self::MSG_TOKEN_INVALIDE], 401);

        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (! $user) {
                $reponse = response()->json(['message' => self::MSG_USER_NON_TROUVE], 404);
            } else {
                $formation = Formation::find($id);

                if (! $formation) {
                    $reponse = response()->json(['message' => self::MSG_FORMATION_INTRO], 404);
                } elseif ($user->role !== 'FORMATEUR' || $formation->id_formateur !== $user->id) {
                    $reponse = response()->json(['message' => 'Action non autorisée'], 403);
                } else {
                    ActivityLogService::suppressionFormation($formation->id, $user->id);
                    $formation->delete();

                    $reponse = response()->json(['message' => 'Formation supprimée avec succès']);
                }
            }
        } catch (JWTException $e) {
            // reponse 401 déjà définie
        }

        return $reponse;
    }
}