PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO role (libelle) VALUES ('admin');

CREATE TABLE IF NOT EXISTS employes (
    id_employe INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    role TEXT NOT NULL CHECK (role IN ('Receptionniste', 'Veterinaire')),
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    mot_de_passe TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS statut_admin (
    id_statut_admin INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO statut_admin (libelle)
SELECT nom_statut
FROM statut;
