<?php
use App\Controllers\InterventionController;
use App\Controllers\SalaireController;
use App\Controllers\SaisieController;

Flight::route('GET /',               [InterventionController::class, 'index']);
Flight::route('GET /intervention',   [InterventionController::class, 'form']);
Flight::route('POST /intervention',  [InterventionController::class, 'store']);

Flight::route('GET /salaire',               [SalaireController::class, 'index']);
Flight::route('POST /salaire/pourcentages', [SalaireController::class, 'update']);

Flight::route('GET /saisie', [SaisieController::class, 'formulaire']);
Flight::route('POST /saisie', [SaisieController::class, 'enregistrer']);
Flight::route('POST /salaire/pourcentages', [SalaireController::class, 'update']);
