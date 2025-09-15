<?php

/**
 * Contrôleur gérant l'authentification des utilisateurs via l'API
 */

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthenticationResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
	/**
	 * Traite la tentative de connexion d'un utilisateur
	 *
	 * @param Request $request La requête contenant les identifiants de connexion
	 * @return JsonResponse|AuthenticationResource Réponse JSON en cas d'erreur ou ressource d'authentification en cas de succès
	 */
	public function login(Request $request): JsonResponse|AuthenticationResource
	{

		/**
		 * Gère la tentative de connexion d'un utilisateur
		 * 1. Vérifie si un utilisateur avec l'email fourni existe
		 * 2. Si "non", retourne une erreur d'authentification
		 * 3. Vérifie si le mot de passe fourni correspond au hachage stocké
		 * 4. Si tout est valide, génère et retourne un token d'authentification
		 *
		 * @var User $user
		 */

		if (!$user = User::query()->firstWhere('email', $request->input('email'))) {
			return response()->json(['error' => "Identifiants de connexion invalides"], 422);
		}

		if (!Hash::check($request->input('password'), $user->password)) {
			return response()->json(['error' => "Identifiants de connexion invalides"], 422);
		}

		// Retourner les infos utilisateur
		return new AuthenticationResource($this->generateToken($user));
	}

	/**
	 * Génère un nouveau jeton d'authentification pour l'utilisateur
	 *
	 * @param User $user L'utilisateur pour lequel générer le jeton
	 * @return User L'utilisateur avec le jeton d'authentification
	 */
	private function generateToken(User $user): User
	{
		$user->token = $user->createToken('auth')->plainTextToken;
		return $user;
	}
}
