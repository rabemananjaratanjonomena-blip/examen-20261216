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
| 1. Conception et base de données | E1 E2 | 8h50 | | |
| 2. Requêtes SQL : activité et bénéfices | | | | |
| 3. Pannes et disponibilité | | | | |
| 4. Salaire et pourcentages modifiables | | | | |
| 5. Application web (3 pages) | | | | |
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| | | | |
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

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
CREATE TABLE tracteur (
    id_tracteur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50),
    recette_min DECIMAL(12,2)
);

CREATE TABLE chauffeur (
    id_chauffeur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50)
);

CREATE TABLE parcelle (
    id_parcelle INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80),
    surface_ha DECIMAL(8,2)
);

CREATE TABLE affectation (
    id_affectation INT AUTO_INCREMENT PRIMARY KEY,
    date_jour DATE,
    id_tracteur INT,
    id_chauffeur INT,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur),
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id_chauffeur)
);

CREATE TABLE intervention (
    id_intervention INT AUTO_INCREMENT PRIMARY KEY,
    id_affectation INT,
    id_parcelle INT,
    date_debut DATETIME,
    date_fin DATETIME,
    recette DECIMAL(12,2),
    gasoil DECIMAL(12,2),
    FOREIGN KEY (id_affectation) REFERENCES affectation(id_affectation),
    FOREIGN KEY (id_parcelle) REFERENCES parcelle(id_parcelle)
);

CREATE TABLE panne (
    id_panne INT AUTO_INCREMENT PRIMARY KEY,
    id_tracteur INT,
    date_debut DATE,
    date_fin DATE,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
);

CREATE TABLE pourcentage (
    id_pourcentage INT AUTO_INCREMENT PRIMARY KEY,
    date_effet DATE,
    taux_inferieur DECIMAL(5,2),
    taux_superieur DECIMAL(5,2)
);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql

```

Résultat obtenu (copie du tableau ou capture) :

```text

```

Difficultés rencontrées :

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
| | | | |
| | | | |
| | | | |

```sql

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
