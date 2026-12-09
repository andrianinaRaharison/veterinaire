PRAGMA foreign_keys = ON;

-- INSERT OR IGNORE INTO role (libelle) VALUES
--     ('admin'),
--     ('Receptionniste'),
--     ('Veterinaire');

CREATE TABLE IF NOT EXISTS statut_admin (
    id_statut_admin INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO statut_admin (libelle)
SELECT nom_statut
FROM statut;
