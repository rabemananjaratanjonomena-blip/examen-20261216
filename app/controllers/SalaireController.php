<?php

namespace App\Controllers;

use App\Models\Salaire;

class SalaireController
{
    public function index()
    {
        $this->afficher('');
    }

    private function afficher($erreur)
    {
        \Flight::render('salaire', [
            'lignes' => Salaire::listeJournaliere(),
            'erreur' => $erreur
        ]);
    }
    public function update()
    {
        $saisie = \Flight::request()->data;

        if ($saisie['date_effet'] < date('Y-m-d')) {
            $this->afficher("La date d'effet ne peut pas être dans le passé.");
            return;
        }

        Salaire::ajouterTaux($saisie['date_effet'], $saisie['taux_inferieur'], $saisie['taux_superieur']);
        \Flight::redirect('/salaire');
    }
}
