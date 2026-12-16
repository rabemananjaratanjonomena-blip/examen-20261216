PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS intervention;
DROP TABLE IF EXISTS affectation;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS pourcentage;
DROP TABLE IF EXISTS parcelle;
DROP TABLE IF EXISTS chauffeur;
DROP TABLE IF EXISTS tracteur;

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




