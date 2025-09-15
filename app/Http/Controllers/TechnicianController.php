<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function addTechnician(Request $request)
    {
        // Valider les données de la requête
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'specialty' => 'required|string|max:255',
            'years_of_experience' => 'required|integer|min:0',
            'email' => 'required|email|max:255|unique:techniciens,email',
            'address' => 'required|string|max:255',
            'availability' => 'required|string|in:Disponible,Occupé,En congé',
            'phone' => 'required|string|max:15|unique:techniciens,phone',
            'date_added' => 'required|date|before_or_equal:today',
        ]);

        try {
            // Gestion de l'upload de la photo
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('technicians_photos', 'public');
                $validatedData['photo'] = $photoPath;
            }

            // Création du technicien
            $technician = Technicien::create($validatedData);

            return response()->json([
                'message' => 'Technicien ajouté avec succès',
                'data' => $technician
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de l\'ajout du technicien',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function displayTechnicians()
    {
        return response(
            Technicien::get()
        );
    }

    public function deleteTechnician($id)
    {
        $technician = Technicien::find($id);
        $technician->delete();
        if ($technician) {
            return response([
                'success' => true,
                'message' => 'Technicien supprimé avec succès'
            ]);
        } else {
            return response([
                'success' => false,
                'message' => 'Échec de la suppression du technicien'
            ], 404);
        }
    }

    public function updateTechnician(Request $request, $id)
    {
        $technician = Technicien::find($id);

        if (!$technician) {
            return response([
                'success' => false,
                'message' => 'Technicien non trouvé'
            ], 404);
        }

        // Valider les données de la requête
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'specialty' => 'required|string|max:255',
            'years_of_experience' => 'required|integer|min:0',
            'email' => 'required|email|max:255|unique:techniciens,email,' . $id,
            'address' => 'required|string|max:255',
            'availability' => 'required|string|in:Disponible,Occupé,En congé',
            'phone' => 'required|string|max:15|unique:techniciens,phone,' . $id,
            'date_added' => 'required|date|before_or_equal:today',
        ]);

        // Gestion de l'upload de la photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('technicians_photos', 'public');
            $validatedData['photo'] = $photoPath;
        }

        // Mise à jour du technicien
        $technician->update($validatedData);

        return response()->json([
            'message' => 'Technicien mis à jour avec succès',
            'data' => $technician
        ]);
    }
}
