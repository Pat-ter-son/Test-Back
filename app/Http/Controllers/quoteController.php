<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;
use Illuminate\Support\Facades\Validator;

class quoteController extends Controller
{
    /**
     * Ajouter un nouveau devis
     */
    public function addQuote(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'date' => 'required|date',
            'validity' => 'nullable|integer|min:1',
            'status' => 'nullable|in:Envoyé,Accepté,Refusé',
            'amount' => 'required|numeric|min:0',
            'items' => 'required|json',
            'notes' => 'nullable|string',
            'company_name' => 'required|string|max:255',
            'company_initials' => 'required|string|size:2',
            'company_slogan' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email|max:255',
            'company_siret' => 'nullable|string|size:14',
            'company_vat' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $quote = Quote::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Devis créé avec succès',
                'data' => $quote
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la création du devis',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher tous les devis
     */
    public function displayQuotes()
    {
        try {
            $quotes = Quote::orderBy('created_at', 'desc')->get();

            return response()->json([
                'status' => 'success',
                'data' => $quotes
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la récupération des devis',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher un devis spécifique
     */
    public function showQuote($id)
    {
        try {
            $quote = Quote::find($id);

            if (!$quote) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Devis non trouvé'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $quote
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la récupération du devis',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un devis
     */
    public function updateQuote(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'client_name' => 'sometimes|required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'date' => 'sometimes|required|date',
            'validity' => 'nullable|integer|min:1',
            'status' => 'nullable|in:Envoyé,Accepté,Refusé',
            'amount' => 'sometimes|required|numeric|min:0',
            'items' => 'sometimes|required|json',
            'notes' => 'nullable|string',
            'company_name' => 'sometimes|required|string|max:255',
            'company_initials' => 'sometimes|required|string|size:2',
            'company_slogan' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email|max:255',
            'company_siret' => 'nullable|string|size:14',
            'company_vat' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $quote = Quote::find($id);

            if (!$quote) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Devis non trouvé'
                ], 404);
            }

            $quote->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Devis mis à jour avec succès',
                'data' => $quote
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la mise à jour du devis',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un devis
     */
    public function deleteQuote($id)
    {
        try {
            $quote = Quote::find($id);

            if (!$quote) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Devis non trouvé'
                ], 404);
            }

            $quote->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Devis supprimé avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la suppression du devis',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
