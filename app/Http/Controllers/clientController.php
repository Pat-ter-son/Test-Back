<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    /**
     * Ajouter un nouveau client
     */
    public function addClient(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255|in:Particulier,Entreprise',
            'last_name' => 'nullable|string|max:255|required_if:type,Particulier',
            'first_name' => 'nullable|string|max:255|required_if:type,Particulier',
            'national_identity_card' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email',
            'telephone_number' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255|required_if:type,Entreprise',
            'issue' => 'nullable|string|max:255',
            'trade_register' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();

        // Traitement de l'image si elle est présente
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('client_photos', 'public');
            $validatedData['photo'] = $path;
        }

        try {
            $client = Client::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Client ajouté avec succès',
                'data' => $client
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher tous les clients
     */
    public function displayClients(): JsonResponse
    {
        try {
            $clients = Client::all();

            return response()->json([
                'success' => true,
                'data' => $clients,
                'count' => $clients->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des clients',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un client
     */
    public function deleteClient($id): JsonResponse
    {
        try {
            $client = Client::find($id);

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé'
                ], 404);
            }

            // Supprimer la photo si elle existe
            if ($client->photo && Storage::disk('public')->exists($client->photo)) {
                Storage::disk('public')->delete($client->photo);
            }

            $client->delete();

            return response()->json([
                'success' => true,
                'message' => 'Client supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un client
     */
    public function updateClient(Request $request, $id): JsonResponse
    {
        Log::info('Début de updateClient', ['id' => $id, 'request_data' => $request->all()]);

        $client = Client::find($id);

        if (!$client) {
            Log::warning('Client non trouvé', ['id' => $id]);
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        // Règles de validation conditionnelles
        $rules = [
            'type' => 'nullable|string|max:255|in:Particulier,Entreprise',
            'last_name' => 'nullable|string|max:255',
            'first_name' => 'nullable|string|max:255',
            'national_identity_card' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email,' . $id,
            'telephone_number' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'issue' => 'nullable|string|max:255',
            'trade_register' => 'nullable|string|max:255'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            Log::error('Erreur de validation', ['errors' => $validator->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();
        Log::info('Données validées', ['data' => $validatedData]);

        try {
            // Traitement de l'image si elle est présente
            if ($request->hasFile('photo')) {
                Log::info('Nouvelle photo détectée');
                // Supprimer l'ancienne photo si elle existe
                if ($client->photo && Storage::disk('public')->exists($client->photo)) {
                    Storage::disk('public')->delete($client->photo);
                }

                $path = $request->file('photo')->store('client_photos', 'public');
                $validatedData['photo'] = $path;
                Log::info('Photo sauvegardée', ['path' => $path]);
            }

            // Nettoyer les données pour éviter les champs vides
            foreach ($validatedData as $key => $value) {
                if ($value === null || $value === '') {
                    unset($validatedData[$key]);
                }
            }

            Log::info('Données à mettre à jour', ['data' => $validatedData]);

            // Mettre à jour le client
            $client->update($validatedData);
            $client->refresh(); // Recharger les données fraîches

            Log::info('Client mis à jour avec succès', ['client' => $client]);

            return response()->json([
                'success' => true,
                'message' => 'Client mis à jour avec succès',
                'data' => $client
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher un client spécifique
     */
    public function showClient($id): JsonResponse
    {
        try {
            $client = Client::find($id);

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $client
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
