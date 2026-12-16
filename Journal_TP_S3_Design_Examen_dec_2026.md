# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) | ETU005045 ETU004678|
| Lien du dépôt Git | |
| SGBD choisi (MySQL ou PostgreSQL) |Sqlite |
| Heure de début du TP | 8h 30|
| Heure de fin du TP | |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | Rabemananjara Tanjonomena | Rabemananjaratanjonomena@gmail.com |  rabemananjaratanjonomena-blip |
| Étudiant 2 |Razafimbelo Ryan |Razafimbeloryan@gmail.com | Jypoi921 |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | E1 E2 | 8h50 | 09h29| oui|
| 2. Requêtes SQL : activité et bénéfices | | | | |
| 3. Pannes et disponibilité | E2 | 10h02| 10h21 | oui |
| 4. Salaire et pourcentages modifiables | | | | |
| 5. Application web (3 pages) | | | | |
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 09h30|Tanjonomena |"Etape 1" | Etape 1|
| | | | |
| | | | |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| tracteur | Tracteurs de la coopérative | id_tracteur, nom, recette_min |
| chauffeur | Chauffeurs de la coopérative | id_chauffeur, nom |
| parcelle | Parcelles à travailler | id_parcelle, nom, surface_ha |
| affectation | Couple chauffeur et tracteur d'une journée | id_affectation, date_jour, id_tracteur, id_chauffeur |
| intervention | Travail réalisé sur une parcelle | id_intervention, id_affectation, id_parcelle, date_debut, date_fin, recette, gasoil |
| panne | Périodes de panne des tracteurs | id_panne, id_tracteur, date_debut, date_fin |
| pourcentage | Historique des taux de salaire | id_pourcentage, date_effet, taux_inferieur, taux_superieur |

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text

tracteur(id_tracteur, nom, recette_min)
chauffeur(id_chauffeur, nom)
parcelle(id_parcelle, nom, surface_ha)
affectation(id_affectation, date_jour, #id_tracteur, #id_chauffeur)
intervention(id_intervention, date_debut, date_fin, recette, gasoil, #id_affectation, #id_parcelle)
panne(id_panne, date_debut, date_fin, #id_tracteur)
pourcentage(id_pourcentage, date_effet, taux_inferieur, taux_superieur)

```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : Dans la table affectation, une seule fois par jour, car le chauffeur ne change pas de tracteur en cours de journée. 
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : Une ligne par panne dans la table panne. Date de fin vide = tracteur pas encore réparé.
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : Dans tracteur.recette_min, car chaque tracteur a son propre minimum.
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : Dans la table pourcentage, avec une date d'effet pour garder les anciens salaires corrects.

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/tracteur_sqlite.sql` 

```sql
CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY,
    nom TEXT,
    recette_min REAL
);

CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY,
    nom TEXT
);

CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY,
    nom TEXT,
    surface_ha REAL
);

CREATE TABLE affectation (
    id_affectation INTEGER PRIMARY KEY,
    date_jour TEXT,
    id_tracteur INTEGER,
    id_chauffeur INTEGER,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur),
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id_chauffeur)
);

CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY,
    id_affectation INTEGER,
    id_parcelle INTEGER,
    date_debut TEXT,
    date_fin TEXT,
    recette REAL,
    gasoil REAL,
    FOREIGN KEY (id_affectation) REFERENCES affectation(id_affectation),
    FOREIGN KEY (id_parcelle) REFERENCES parcelle(id_parcelle)
);

CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY,
    id_tracteur INTEGER,
    date_debut TEXT,
    date_fin TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
);

CREATE TABLE pourcentage (
    id_pourcentage INTEGER PRIMARY KEY,
    date_effet TEXT,
    taux_inferieur REAL,
    taux_superieur REAL
);

INSERT INTO tracteur (id_tracteur, nom, recette_min) VALUES
(1, 'Kubota L4018', 300000),
(2, 'Massey Ferguson 240', 250000),
(3, 'John Deere 5050', 350000);

INSERT INTO chauffeur (id_chauffeur, nom) VALUES
(1, 'Rakoto'),
(2, 'Rabe'),
(3, 'Randria');

INSERT INTO parcelle (id_parcelle, nom, surface_ha) VALUES
(1, 'Parcelle d''Antanety', 1.50),
(2, 'Parcelle de Vinaninkarena', 2.00),
(3, 'Parcelle d''Ambano', 0.80),
(4, 'Parcelle d''Andranomanelatra', 2.50),
(5, 'Parcelle de Belazao', 1.20);

INSERT INTO affectation (id_affectation, date_jour, id_tracteur, id_chauffeur) VALUES
(1, '2026-12-07', 1, 1),
(2, '2026-12-07', 2, 2),
(3, '2026-12-07', 3, 3),
(4, '2026-12-08', 1, 2),
(5, '2026-12-08', 2, 3),
(6, '2026-12-08', 3, 1),
(7, '2026-12-09', 1, 3),
(8, '2026-12-09', 3, 2);

INSERT INTO intervention (id_affectation, id_parcelle, date_debut, date_fin, recette, gasoil) VALUES
(1, 1, '2026-12-07 07:00', '2026-12-07 10:00', 180000, 50000),
(1, 3, '2026-12-07 11:00', '2026-12-07 14:00', 150000, 40000),
(2, 5, '2026-12-07 07:00', '2026-12-07 09:30', 120000, 35000),
(2, 3, '2026-12-07 10:00', '2026-12-07 12:00', 130000, 30000),
(3, 2, '2026-12-07 08:00', '2026-12-07 12:00', 200000, 60000),
(4, 5, '2026-12-08 07:00', '2026-12-08 09:00', 140000, 40000),
(4, 3, '2026-12-08 10:00', '2026-12-08 12:00', 100000, 30000),
(5, 4, '2026-12-08 07:30', '2026-12-08 13:00', 280000, 70000),
(6, 4, '2026-12-08 07:00', '2026-12-08 11:00', 220000, 65000),
(6, 2, '2026-12-08 13:00', '2026-12-08 16:30', 190000, 55000),
(7, 1, '2026-12-09 07:00', '2026-12-09 10:30', 170000, 45000),
(8, 5, '2026-12-09 08:00', '2026-12-09 11:00', 160000, 50000);

INSERT INTO panne (id_tracteur, date_debut, date_fin) VALUES
(2, '2026-12-09', '2026-12-11'),
(3, '2026-12-14', NULL);

INSERT INTO pourcentage (date_effet, taux_inferieur, taux_superieur) VALUES
('2026-01-01', 6, 20);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT
    a.date_jour,
    t.nom AS tracteur,
    c.nom AS chauffeur,
    SUM(p.surface_ha) AS hectares_travailles,
    SUM(i.recette) AS montant_recette,
    SUM(i.gasoil) AS montant_gasoil

FROM affectation a

JOIN tracteur t
    ON a.id_tracteur = t.id_tracteur

JOIN chauffeur c
    ON a.id_chauffeur = c.id_chauffeur

JOIN intervention i
    ON a.id_affectation = i.id_affectation

JOIN parcelle p
    ON i.id_parcelle = p.id_parcelle

GROUP BY
    a.date_jour,
    t.id_tracteur,
    c.id_chauffeur

ORDER BY a.date_jour;
```

Résultat obtenu (copie du tableau ou capture) :

```text
+------------+---------------------+-----------+---------------------+-----------------+----------------+
| date_jour  | tracteur            | chauffeur | hectares_travailles | montant_recette | montant_gasoil |
+------------+---------------------+-----------+---------------------+-----------------+----------------+
| 2026-12-07 | Kubota L4018        | Rakoto    |                2.30 |       330000.00 |       90000.00 |
| 2026-12-07 | Massey Ferguson 240 | Rabe      |                2.00 |       250000.00 |       65000.00 |
| 2026-12-07 | John Deere 5050     | Randria   |                2.00 |       200000.00 |       60000.00 |
| 2026-12-08 | Kubota L4018        | Rabe      |                2.00 |       240000.00 |       70000.00 |
| 2026-12-08 | Massey Ferguson 240 | Randria   |                2.50 |       280000.00 |       70000.00 |
| 2026-12-08 | John Deere 5050     | Rakoto    |                4.50 |       410000.00 |      120000.00 |
| 2026-12-09 | Kubota L4018        | Randria   |                1.50 |       170000.00 |       45000.00 |
| 2026-12-09 | John Deere 5050     | Rabe      |                1.20 |       160000.00 |       50000.00 |
+------------+---------------------+-----------+---------------------+-----------------+----------------+


```

Difficultés rencontrées : Un peu long à écrire .

### Demande 2 – Total du bénéfice par tracteur

```sql

```

Résultat obtenu :

```text

```

Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql

```

Résultat obtenu :

```text

```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 08/12/2026 (sans panne)| 	Kubota, Massey Ferguson, John Deere|	Kubota, Massey Ferguson, John Deere | oui |
| 10/12/2026 (pendant une panne)| Kubota, John Deere| Kubota, John Deere| oui |
| 11/12/2026 (dernier jour de panne) | Kubota, John Deere | Kubota, John Deere | oui |

```sql
SELECT '2026-12-08' AS date_recherche, t.nom
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.id_tracteur = t.id_tracteur
      AND p.date_debut <= '2026-12-08'
      AND (p.date_fin >= '2026-12-08' OR p.date_fin IS NULL)
)

UNION ALL

SELECT '2026-12-10', t.nom
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.id_tracteur = t.id_tracteur
      AND p.date_debut <= '2026-12-10'
      AND (p.date_fin >= '2026-12-10' OR p.date_fin IS NULL)
)

UNION ALL

SELECT '2026-12-11', t.nom
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.id_tracteur = t.id_tracteur
      AND p.date_debut <= '2026-12-11'
      AND (p.date_fin >= '2026-12-11' OR p.date_fin IS NULL)
)

UNION ALL

SELECT '2026-12-12', t.nom
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.id_tracteur = t.id_tracteur
      AND p.date_debut <= '2026-12-12'
      AND (p.date_fin >= '2026-12-12' OR p.date_fin IS NULL)
)

UNION ALL

SELECT '2026-12-15', t.nom
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.id_tracteur = t.id_tracteur
      AND p.date_debut <= '2026-12-15'
      AND (p.date_fin >= '2026-12-15' OR p.date_fin IS NULL)
)
ORDER BY date_recherche, nom;
```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql

```

Résultat obtenu :

```text

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| | | | | |
| | | | | |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | |
| Contrôleurs | |
| Modèles ou accès base de données | |
| Vues | |
| Configuration de la base | |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | | | | |
| Liste par jour avec filtre sur la date | | | | |
| Salaire journalier et modification des pourcentages | | | | |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 
