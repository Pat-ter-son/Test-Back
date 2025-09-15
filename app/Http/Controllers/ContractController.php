<?php

namespace App\Http\Controllers;

use App\Models\ContractModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ContractController extends Controller
{
    public function addContract(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|integer',
            'user_id' => 'required|integer',
            'reference_number' => 'required|string|unique:contrat_maintenance',
            'title' => 'required|string|max:255',
            'formula' => 'nullable|string',
            'contract_type' => ['required', Rule::in(['standard', 'premium', 'custom'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'pending', 'expired'])],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'amount' => 'required|numeric|min:0',
            'frequency' => ['required', Rule::in(['monthly', 'quarterly', 'annually', 'one-time'])],
            'contact' => 'required|string|max:255',
            'origin' => 'nullable|string',
            'equipment_details' => 'nullable|string',
            'preamble' => 'nullable|string',
            'provider_commitments' => 'nullable|string',
            'client_commitments' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $contract = ContractModel::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Contrat créé avec succès',
            'data' => $contract
        ], 201);
    }

    public function displayContracts()
    {
        $contracts = ContractModel::all();

        return response()->json([
            'success' => true,
            'count' => $contracts->count(),
            'data' => $contracts
        ]);
    }

    public function updateContract(Request $request, $id)
    {
        $contract = ContractModel::find($id);

        if (!$contract) {
            return response()->json([
                'success' => false,
                'message' => 'Contrat non trouvé'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'client_id' => 'sometimes|integer',
            'user_id' => 'sometimes|integer',
            'reference_number' => 'sometimes|string|unique:contrat_maintenance,reference_number,' . $id,
            'title' => 'sometimes|string|max:255',
            'formula' => 'nullable|string',
            'contract_type' => ['sometimes', Rule::in(['standard', 'premium', 'custom'])],
            'status' => ['sometimes', Rule::in(['active', 'inactive', 'pending', 'expired'])],
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'amount' => 'sometimes|numeric|min:0',
            'frequency' => ['sometimes', Rule::in(['monthly', 'quarterly', 'annually', 'one-time'])],
            'contact' => 'sometimes|string|max:255',
            'origin' => 'nullable|string',
            'equipment_details' => 'nullable|string',
            'preamble' => 'nullable|string',
            'provider_commitments' => 'nullable|string',
            'client_commitments' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $contract->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Contrat mis à jour avec succès',
            'data' => $contract
        ]);
    }

    public function deleteContract($id)
    {
        $contract = ContractModel::find($id);

        if (!$contract) {
            return response()->json([
                'success' => false,
                'message' => 'Contrat non trouvé'
            ], 404);
        }

        $contract->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contrat supprimé avec succès'
        ]);
    }
}
