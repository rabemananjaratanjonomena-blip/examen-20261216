<?php

namespace App\Models;

class Saisie
{

    public static function tracteurs()
    {
        $sql = "SELECT id_tracteur, nom FROM tracteur ORDER BY nom";
        return \Flight::db()->query($sql)->fetchAll();
    }

    public static function chauffeurs()
    {
        $sql = "SELECT id_chauffeur, nom FROM chauffeur ORDER BY nom";
        return \Flight::db()->query($sql)->fetchAll();
    }

    public static function parcelles()
    {
        $sql = "SELECT id_parcelle, nom, surface_ha FROM parcelle ORDER BY nom";
        return \Flight::db()->query($sql)->fetchAll();
    }

    public static function chercherAffectation($jour, $idTracteur, $idChauffeur)
    {
        $requete = \Flight::db()->prepare("SELECT id_affectation FROM affectation
        WHERE date_jour = ? AND id_tracteur = ? AND id_chauffeur = ?");
        $requete->execute([$jour, $idTracteur, $idChauffeur]);
        return $requete->fetchColumn();
    }

    public static function creerAffectation($jour, $idTracteur, $idChauffeur)
    {
        $requete = \Flight::db()->prepare("INSERT INTO affectation
        (date_jour, id_tracteur, id_chauffeur) VALUES (?, ?, ?)");
        $requete->execute([$jour, $idTracteur, $idChauffeur]);
        return \Flight::db()->lastInsertId();
    }

    public static function creerIntervention($idAffectation, $idParcelle, $debut, $fin, $recette, $gasoil)
    {
        $requete = \Flight::db()->prepare("INSERT INTO intervention
        (id_affectation, id_parcelle, date_debut, date_fin, recette, gasoil)
        VALUES (?, ?, ?, ?, ?, ?)");
        $requete->execute([$idAffectation, $idParcelle, $debut, $fin, $recette, $gasoil]);
    }

    public static function enPanne($idTracteur, $jour)
    {
        $requete = \Flight::db()->prepare("SELECT COUNT(*) FROM panne
        WHERE id_tracteur = ? AND date_debut <= ?
        AND (date_fin IS NULL OR date_fin >= ?)");
        $requete->execute([$idTracteur, $jour, $jour]);
        return $requete->fetchColumn() > 0;
    }

    public static function affecteAutrement($jour, $idTracteur, $idChauffeur)
    {
        // Vrai si un seul des deux (tracteur ou chauffeur) est déjà pris ce jour-là
        $requete = \Flight::db()->prepare("SELECT COUNT(*) FROM affectation
        WHERE date_jour = ? AND (id_tracteur = ?) <> (id_chauffeur = ?)");
        $requete->execute([$jour, $idTracteur, $idChauffeur]);
        return $requete->fetchColumn() > 0;
    }
}
