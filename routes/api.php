<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\clientController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\quoteController;




Route::post('login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');





// Route pour le CRUD des équipements*
Route::post('addequipments', [EquipmentController::class, 'createEquipments']);
Route::get('displayEquipments', [EquipmentController::class, 'displayEquipments']);
Route::delete('deleteEquipments/{id}', [EquipmentController::class, 'deleteEquipments']);
Route::put('updateEquipments/{id}', [EquipmentController::class, 'updateEquipments']);


// Route pour le CRUD des clients
Route::post('addClient', [clientController::class, 'addClient']);
Route::get('displayClients', [clientController::class, 'displayClients']);
Route::delete('deleteClient/{id}', [clientController::class, 'deleteClient']);
Route::put('updateClient/{id}', [clientController::class, 'updateClient']);
Route::get('clients/{id}', [clientController::class, 'showClient']);

// Route pour le CRUD des techniciens
Route::post('addTechnician', [TechnicianController::class, 'addTechnician']);
Route::get('displayTechnicians', [TechnicianController::class, 'displayTechnicians']);
Route::delete('deleteTechnician/{id}', [TechnicianController::class, 'deleteTechnician']);
Route::put('updateTechnician/{id}', [TechnicianController::class, 'updateTechnician']);


//Route pour le CRUD de fiches d'intervention
Route::post('addIntervention', [InterventionController::class, 'addIntervention']);
Route::get('displayInterventions', [InterventionController::class, 'displayInterventions']);
Route::delete('deleteIntervention/{id}', [InterventionController::class, 'deleteIntervention']);
Route::put('updateIntervention/{id}', [InterventionController::class, 'updateIntervention']);

// Route pour le CRUD de la partie contrat de maintenance
Route::post('addContract', [ContractController::class, 'addContract']);
Route::get('displayContracts', [ContractController::class, 'displayContracts']);
Route::delete('deleteContract/{id}', [ContractController::class, 'deleteContract']);
Route::put('updateContract/{id}', [ContractController::class, 'updateContract']);

//Route pour le CRUD de la partie facture
// Route::post('addInvoice', [InvoiceController::class, 'addInvoice']);
// Route::get('displayInvoices', [InvoiceController::class, 'displayInvoices']);
// Route::delete('deleteInvoice/{id}', [InvoiceController::class, 'deleteInvoice']);
// Route::put('updateInvoice/{id}', [InvoiceController::class, 'updateInvoice']);

//Routes pour le CRUD de la partie reporting 


//Route pour la partie Dashboard
// Route::get('dashboard', [InterventionController::class, 'dashboard']);
// Route::get('dashboard/technicians', [InterventionController::class, 'dashboardTechnicians']);
// Route::get('dashboard/clients', [InterventionController::class, 'dashboardClients']);
// Route::get('dashboard/equipments', [InterventionController::class, 'dashboardEquipments']);

//Route pour le CRUD de la partie devis
Route::post('addQuote', [quoteController::class, 'addQuote']);
Route::get('displayQuotes', [quoteController::class, 'displayQuotes']);
Route::delete('deleteQuote/{id}', [quoteController::class, 'deleteQuote']);
Route::put('updateQuote/{id}', [quoteController::class, 'updateQuote']);
Route::get('quotes/{id}', [quoteController::class, 'showQuote']);
