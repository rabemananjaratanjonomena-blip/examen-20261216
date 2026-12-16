# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) | ETU005045 ETU004678|
| Lien du dépôt Git |https://github.com/rabemananjaratanjonomena-blip/examen-20261216.git |
| SGBD choisi (MySQL ou PostgreSQL) |Sqlite |
| Heure de début du TP | 8h 30|
| Heure de fin du TP |14h 34 |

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
| 2. Requêtes SQL : activité et bénéfices | E1|9h30 |10h | oui|
| 3. Pannes et disponibilité | E2 | 10h02| 10h21 | oui |
| 4. Salaire et pourcentages modifiables | E1|10h00 | 10H49 | oui|
| 5. Application web (3 pages) | E1 E2| 10h53|14h16 |oui |
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 09h30|E1 |"Etape 1" | Etape 1|
| 10h| E1|"Etape 2" | Etape 2|
| 10h20| E2| "Etape 3"| Etape 3|
| 10h46| E1| "Etape 4"| Etape 4|
| 11h18 | E1 | "Configuration MVC" | Etape 5 |
| 13h13 | E2 | "Etape 5 : formulaire de saisie" | Etape 5 |
| 14h20 | E2 |  "Etape 5 : page salaire et pourcentages" | Etape 5 |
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

<!-- ```text -->

![Schéma de la base](./schema/relations_tables_tracteurs.png)

<!-- ``` -->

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
JOIN tracteur t ON a.id_tracteur = t.id_tracteur
JOIN chauffeur c ON a.id_chauffeur = c.id_chauffeur
JOIN intervention i ON a.id_affectation = i.id_affectation
JOIN parcelle p ON i.id_parcelle = p.id_parcelle
GROUP BY a.date_jour, t.id_tracteur, c.id_chauffeur
ORDER BY a.date_jour, t.id_tracteur;

```

Résultat obtenu (copie du tableau ou capture) :

```text
╭────────────┬─────────────────────┬───────────┬─────────────────────┬─────────────────┬────────────────╮
│ date_jour  │      tracteur       │ chauffeur │ hectares_travailles │ montant_recette │ montant_gasoil │
╞════════════╪═════════════════════╪═══════════╪═════════════════════╪═════════════════╪════════════════╡
│ 2026-12-07 │ Kubota L4018        │ Rakoto    │                 2.3 │        330000.0 │        90000.0 │
│ 2026-12-07 │ Massey Ferguson 240 │ Rabe      │                 2.0 │        250000.0 │        65000.0 │
│ 2026-12-07 │ John Deere 5050     │ Randria   │                 2.0 │        200000.0 │        60000.0 │
│ 2026-12-08 │ Kubota L4018        │ Rabe      │                 2.0 │        240000.0 │        70000.0 │
│ 2026-12-08 │ Massey Ferguson 240 │ Randria   │                 2.5 │        280000.0 │        70000.0 │
│ 2026-12-08 │ John Deere 5050     │ Rakoto    │                 4.5 │        410000.0 │       120000.0 │
│ 2026-12-09 │ Kubota L4018        │ Randria   │                 1.5 │        170000.0 │        45000.0 │
│ 2026-12-09 │ John Deere 5050     │ Rabe      │                 1.2 │        160000.0 │        50000.0 │
╰────────────┴─────────────────────┴───────────┴─────────────────────┴─────────────────┴────────────────╯
```

Difficultés rencontrées : Un peu long à écrire .

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT
    t.nom AS tracteur,
    SUM(i.recette - i.gasoil) AS benefice
FROM tracteur t
JOIN affectation a ON t.id_tracteur = a.id_tracteur
JOIN intervention i ON a.id_affectation = i.id_affectation
GROUP BY t.id_tracteur
ORDER BY t.id_tracteur;

```

Résultat obtenu :

```text
╭─────────────────────┬──────────╮
│      tracteur       │ benefice │
╞═════════════════════╪══════════╡
│ Kubota L4018        │ 535000.0 │
│ Massey Ferguson 240 │ 395000.0 │
│ John Deere 5050     │ 540000.0 │
╰─────────────────────┴──────────╯

```

Vérification manuelle d'au moins un total (calcul à la main) :

Kubota L4018 :
- 07/12 : 330000 − 90000 = 240000
- 08/12 : 240000 − 70000 = 170000
- 09/12 : 170000 − 45000 = 125000
- Total : 535000 Ar

### Demande 3 – Total du bénéfice par jour

```sql
SELECT
    a.date_jour,
    SUM(i.recette - i.gasoil) AS benefice
FROM affectation a
JOIN intervention i ON a.id_affectation = i.id_affectation
GROUP BY a.date_jour
ORDER BY a.date_jour;

```

Résultat obtenu :

```text
╭────────────┬──────────╮
│ date_jour  │ benefice │
╞════════════╪══════════╡
│ 2026-12-07 │ 565000.0 │
│ 2026-12-08 │ 670000.0 │
│ 2026-12-09 │ 235000.0 │
╰────────────┴──────────╯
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

-- aide de ChatGPT
```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql

SELECT
    a.date_jour,
    c.nom AS chauffeur,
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
JOIN pourcentage p ON p.date_effet = (
    SELECT MAX(date_effet)
    FROM pourcentage
    WHERE date_effet <= a.date_jour
)
GROUP BY a.id_affectation
ORDER BY a.date_jour, c.id_chauffeur;

-- aide IA Claude

```

Résultat obtenu :

```text
╭────────────┬───────────┬─────────────────────┬─────────────┬─────────╮
│ date_jour  │ chauffeur │ recette_journaliere │ recette_min │ salaire │
╞════════════╪═══════════╪═════════════════════╪═════════════╪═════════╡
│ 2026-12-07 │ Rakoto    │            330000.0 │    300000.0 │ 66000.0 │
│ 2026-12-07 │ Rabe      │            250000.0 │    250000.0 │ 50000.0 │
│ 2026-12-07 │ Randria   │            200000.0 │    350000.0 │ 12000.0 │
│ 2026-12-08 │ Rakoto    │            410000.0 │    350000.0 │ 82000.0 │
│ 2026-12-08 │ Rabe      │            240000.0 │    300000.0 │ 14400.0 │
│ 2026-12-08 │ Randria   │            280000.0 │    250000.0 │ 56000.0 │
│ 2026-12-09 │ Rabe      │            160000.0 │    350000.0 │  9600.0 │
│ 2026-12-09 │ Randria   │            170000.0 │    300000.0 │ 10200.0 │
╰────────────┴───────────┴─────────────────────┴─────────────┴─────────╯
```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages : date d'effet. Chaque modification ajoute une ligne sans écraser l'ancienne, et chaque journée utilise le dernier taux en vigueur à sa date.

```sql

CREATE TABLE pourcentage (
    id_pourcentage INTEGER PRIMARY KEY,
    date_effet TEXT,
    taux_inferieur REAL,
    taux_superieur REAL
);

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| Rakoto | 2026-12-07 | 66000 | 66000 | Oui |
| Randria | 2026-12-07 | 12000 | 12000 | Oui |
| Rakoto | 2026-12-08 | 82000 | 82000 | Oui |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | app/config/routes.php |
| Contrôleurs | app/controllers/ |
| Modèles ou accès base de données | app/models/ |
| Vues | app/views/ |
| Configuration de la base | app/config/config.php |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | GET/saisie; POST/saisie| SaisieController; formulaire,afficher,enregistrer| oui | E2|
| Liste par jour avec filtre sur la date | GET/; GET/intervention; POST/intervention| InterventionController.php; index| oui | E1 |
| Salaire journalier et modification des pourcentages | GET/salaire; POST/salaire/pourcentage|SalaireController;index,afficher,udpate |oui |E2 |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : ![saisie](captures/saisie.png)
- Liste par jour : ![liste](./captures/liste.png)
- Salaire : ![salaire](captures/salaire.png)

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
| 1 | 10h00| E1|Claude |comment je pourrais transformer sa(demande 5 etape 4) en requêtes car je ne comprend pas . explique moi brièvement en exemple .Pour repondre a cette demande  |adapté |
| 2 | 10h20| E1| Claude | le salaire d'un chauffeur dépend de  pourcentages (6 % et 20 %) qui peuvent  être modifiés. Quand je les change, les salaires des jours passés ne doivent pas bouger. Propose une solution simple et explique brièvement. dis moi la meilleur solution entre historique et date d'effet| adapté |
| 3 |12h | E2 | claude | site moi les fonctions qui manquent pour la saisie de l'intervention, allons etape par etape, step by setp pour cette question. | adaptée|

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

- Saisie d'une intervention (saisie.php)
- Liste par jour avec filtre sur la date (liste.php)
- Salaire journalier et modification des pourcentages (salaire.php)

### Points bloquants restants

- bonus ; 

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 : J'ai mieux maitrisé flight ; j'ai quelque bloc sur les requêtes mais l'ia aide beaucoup ;  
- Étudiant 2 : gestion de temps plus rentable grace a l'IA, pratique plus serieuse de Framework (Flight).

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 

Rabemananjara
Razafimbelo    