<?php

namespace App\Http\Controllers;

use App\Models\Equipement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    /**
     * Crée un nouvel équipement
     */
    public function createEquipments(Request $request)
    {
        $validatedData = $this->validateEquipmentData($request);

        try {
            $validatedData['photo'] = $this->handlePhotoUpload($request);

            $equipment = Equipement::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Équipement créé avec succès',
                'data' => $equipment
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erreur création équipement : ' . $e->getMessage());
            return $this->errorResponse($e);
        }
    }

    /**
     * Affiche tous les équipements
     */
    public function displayEquipments()
    {
        return response()->json([
            'success' => true,
            'data' => Equipement::latest()->get()
        ]);
    }

    /**
     * Supprime un équipement
     */
    public function deleteEquipments($id)
    {
        try {
            $equipment = Equipement::findOrFail($id);
            $this->deletePhotoIfExists($equipment->photo);
            $equipment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Équipement supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur suppression équipement : ' . $e->getMessage());
            return $this->errorResponse($e, 404);
        }
    }

    /**
     * Met à jour un équipement
     */
    public function updateEquipments(Request $request, $id)
    {
        try {
            $equipment = Equipement::find($id); 
            if (!$equipment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Équipement introuvable',
                ], 404);
            }
            $validatedData = $this->validateEquipmentData($request, $equipment);

            if ($request->hasFile('photo')) {
                $this->deletePhotoIfExists($equipment->photo);
                $validatedData['photo'] = $this->handlePhotoUpload($request);
            }

            $equipment->update($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Équipement mis à jour avec succès',
                'data' => $equipment
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour équipement : ' . $e->getMessage());
            return $this->errorResponse($e, 404);
        }
    }

    /**
     * Validation des données d'équipement
     */
    private function validateEquipmentData(Request $request, $equipment = null)
    {
        $rules = [
            'type' => 'nullable|string|in:Réseau,Non réseau',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'serial_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipements')->ignore($equipment ? $equipment->id : null)
            ],
            'diagnostic_price' => 'nullable|numeric|min:0',
            'characteristics' => 'nullable|string',
            'comment' => 'nullable|string',
            'company_name' => 'required|string|max:255',
            'company_address' => 'required|string|max:255',
            'company_city' => 'required|string|max:255',
            'company_zipCode' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'role' => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:17|regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/',
            'ip_address' => 'nullable|string|max:45|ip'
        ];

        $messages = [
            'mac_address.regex' => 'Le format MAC doit être XX:XX:XX:XX:XX:XX',
            'ip_address.ip' => 'Adresse IP invalide'
        ];

        return $request->validate($rules, $messages);
    }

    /**
     * Gestion du téléchargement de photo
     */
    private function handlePhotoUpload(Request $request)
    {
        if ($request->hasFile('photo')) {
            return $request->file('photo')->store('equipment_photos', 'public');
        }
        return null;
    }

    /**
     * Suppression de l'ancienne photo si elle existe
     */
    private function deletePhotoIfExists($photoPath)
    {
        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }
    }

    /**
     * Réponse d'erreur standardisée
     */
    private function errorResponse(\Exception $e, $status = 500)
    {
        return response()->json([
            'success' => false,
            'message' => 'Une erreur est survenue',
            'error' => env('APP_DEBUG') ? $e->getMessage() : null
        ], $status);
    }
}
