<?php

namespace App\Http\Controllers;

use App\Models\InterventionReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InterventionController extends Controller
{
    /**
     * Ajoute une nouvelle intervention (POST)
     */
    public function addIntervention(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'equipment_id' => 'required|exists:equipements,id',
            'client_id' => 'required|exists:clients,id',
            'technician_id' => 'required|exists:techniciens,id',
            'problem_description' => 'required|string',
            'report_date' => 'required|date',
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
            'contact_time' => 'nullable|date_format:H:i',
            'repair_start_date' => 'nullable|date',
            'repair_end_date' => 'nullable|date|after_or_equal:repair_start_date',
            'technician_findings' => 'nullable|string',
            'is_tested_certified' => 'nullable|boolean',
            'is_sent_for_maintenance' => 'nullable|boolean',
            'needs_delivery' => 'nullable|boolean',
            'delivery_price' => 'nullable|numeric|min:0',
            'under_contract' => 'nullable|boolean',
            'audio_file' => 'nullable|file|mimes:mp3,wav',
            'signature' => 'nullable|string' // Pour signature base64
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except(['audio_file', 'signature']);

        // Gestion du fichier audio
        if ($request->hasFile('audio_file')) {
            $path = $request->file('audio_file')->store('interventions/audio');
            $data['audio_file_path'] = $path;
        }

        // Gestion de la signature (exemple simplifié)
        if ($request->signature) {
            $signaturePath = 'interventions/signatures/' . Str::uuid() . '.png';
            Storage::put($signaturePath, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->signature)));
            $data['customer_signature_path'] = $signaturePath;
        }

        $intervention = InterventionReport::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Intervention créée avec succès',
            'data' => $intervention
        ], 201);
    }

    /**
     * Affiche toutes les interventions (GET)
     */
    public function displayInterventions()
    {
        $interventions = InterventionReport::with(['equipment', 'client', 'technician'])
            ->orderBy('report_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $interventions->count(),
            'data' => $interventions
        ]);
    }

    /**
     * Met à jour une intervention (PUT)
     */
    public function updateIntervention(Request $request, $id)
    {
        $intervention = InterventionReport::find($id);

        if (!$intervention) {
            return response()->json([
                'success' => false,
                'message' => 'Intervention non trouvée'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => ['sometimes', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
            'repair_end_date' => 'nullable|date|after_or_equal:repair_start_date',
            'technician_findings' => 'nullable|string',
            'is_tested_certified' => 'nullable|boolean',
            'signature' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except(['signature']);

        // Mise à jour signature client si fournie
        if ($request->signature) {
            $signaturePath = 'interventions/signatures/' . Str::uuid() . '.png';
            Storage::put($signaturePath, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->signature)));
            $data['customer_signature_path'] = $signaturePath;
            $data['signed_at'] = now();
        }

        $intervention->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Intervention mise à jour avec succès',
            'data' => $intervention
        ]);
    }

    /**
     * Supprime une intervention (DELETE)
     */
    public function deleteIntervention($id)
    {
        $intervention = InterventionReport::find($id);

        if (!$intervention) {
            return response()->json([
                'success' => false,
                'message' => 'Intervention non trouvée'
            ], 404);
        }

        // Suppression des fichiers associés
        if ($intervention->audio_file_path) {
            Storage::delete($intervention->audio_file_path);
        }
        if ($intervention->customer_signature_path) {
            Storage::delete($intervention->customer_signature_path);
        }

        $intervention->delete();

        return response()->json([
            'success' => true,
            'message' => 'Intervention supprimée avec succès'
        ]);
    }

    /**
     * Génère le PDF d'une intervention (GET)
     */
    public function generateReportPdf($id)
    {
        $intervention = InterventionReport::with(['equipment', 'client', 'technician'])->findOrFail($id);
        $pdfPath = $intervention->generatePdfReport();

        return response()->json([
            'success' => true,
            'pdf_url' => Storage::url($pdfPath)
        ]);
    }
}
