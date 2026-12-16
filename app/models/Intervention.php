<?php

namespace App\Models;

class Intervention
{
    public static function listeParJour($date)
    {
        $sql = "SELECT a.date_jour, t.nom AS tracteur, c.nom AS chauffeur,
                    SUM(p.surface_ha) AS hectares_travailles,
                    SUM(i.recette) AS montant_recette,
                    SUM(i.gasoil) AS montant_gasoil
                FROM affectation a
                JOIN tracteur t ON a.id_tracteur = t.id_tracteur
                JOIN chauffeur c ON a.id_chauffeur = c.id_chauffeur
                JOIN intervention i ON a.id_affectation = i.id_affectation
                JOIN parcelle p ON i.id_parcelle = p.id_parcelle";
        $params = [];

        if ($date != '') {
            $sql .= " WHERE a.date_jour = ?";
            $params[] = $date;
        }

        $sql .= " GROUP BY a.date_jour, t.id_tracteur, c.id_chauffeur
                  ORDER BY a.date_jour, t.id_tracteur";

        $requete = \Flight::db()->prepare($sql);
        $requete->execute($params);
        return $requete->fetchAll();
    }
}


