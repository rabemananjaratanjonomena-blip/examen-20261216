<?php

namespace App\Models;

class Salaire
{
    public static function listeJournaliere()
    {
        $sql = "SELECT a.date_jour, c.nom AS chauffeur,
                    SUM(i.recette) AS recette_journaliere,
                    t.recette_min,
                    CASE
                        WHEN SUM(i.recette) >= t.recette_min
                            THEN SUM(i.recette) * p.taux_superieur / 100
                        ELSE SUM(i.recette) * p.taux_inferieur / 100
                    END AS salaire
                FROM affectation a
                JOIN chauffeur c ON a.id_chauffeur = c.id_chauffeur
                JOIN tracteur t ON a.id_tracteur = t.id_tracteur
                JOIN intervention i ON a.id_affectation = i.id_affectation
                JOIN pourcentage p ON p.id_pourcentage = (
                    SELECT id_pourcentage FROM pourcentage
                    WHERE date_effet <= a.date_jour
                    ORDER BY date_effet DESC, id_pourcentage DESC
                    LIMIT 1
                )
                GROUP BY a.id_affectation
                ORDER BY a.date_jour, c.nom";

        return \Flight::db()->query($sql)->fetchAll();
    }

    public static function ajouterTaux($dateEffet, $inferieur, $superieur)
    {
        $requete = \Flight::db()->prepare("INSERT INTO pourcentage
        (date_effet, taux_inferieur, taux_superieur) VALUES (?, ?, ?)");
        $requete->execute([$dateEffet, $inferieur, $superieur]);
    }
}
