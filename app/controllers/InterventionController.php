<?php
namespace App\Controllers;

use App\Models\Intervention;

class InterventionController
{
    public function index()
    {
        $date = \Flight::request()->query['date'] ?? '';
        $lignes = Intervention::listeParJour($date);
        \Flight::render('liste', ['lignes' => $lignes, 'date' => $date]);
    }

    public function form()  { echo 'Saisie'; }
    public function store() { echo 'Enregistrement'; }
}