<?php

namespace App\Controllers;

use Flight;
use App\Models\Saisie;


class SaisieController
{
    public static function formulaire()
    {
        self::afficher('');
    }

    private static function afficher($erreur)
    {
        $succes = false;
        if ($erreur == '' && isset(Flight::request()->query['ok'])) {
            $succes = true;
        }

        Flight::render('saisie', [
            'tracteurs' => Saisie::tracteurs(),
            'chauffeurs' => Saisie::chauffeurs(),
            'parcelles' => Saisie::parcelles(),
            'erreur' => $erreur,
            'succes' => $succes
        ]);
    }
    
    public static function enregistrer()
    {
        $saisie = Flight::request()->data;

        $jour = $saisie['date_jour'];
        $debut = $jour;
        $fin = $jour;

        if ($saisie['recette'] < 0 || $saisie['gasoil'] < 0) {
            self::afficher('Les montants ne peuvent pas être négatifs.');
            return;
        }
        if (Saisie::enPanne($saisie['id_tracteur'], $jour)) {
            self::afficher('Ce tracteur est en panne à cette date.');
            return;
        }
        if (Saisie::affecteAutrement($jour, $saisie['id_tracteur'], $saisie['id_chauffeur'])) {
            self::afficher('Le tracteur ou le chauffeur est déjà affecté ce jour-là.');
            return;
        }
        $idAffectation = Saisie::chercherAffectation($jour, $saisie['id_tracteur'], $saisie['id_chauffeur']);
        if ($idAffectation == false) {
            $idAffectation = Saisie::creerAffectation($jour, $saisie['id_tracteur'], $saisie['id_chauffeur']);
        }

        Saisie::creerIntervention($idAffectation, $saisie['id_parcelle'], $debut, $fin, $saisie['recette'], $saisie['gasoil']);
        Flight::redirect('/saisie?ok=1');
    }
}
