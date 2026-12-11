CREATE TABLE IF NOT EXISTS statut (
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_statut TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO statut (nom_statut)
VALUES ('Planifié'), ('Confirmé');

CREATE TABLE IF NOT EXISTS rendezvous (
    id_rendezvous INTEGER PRIMARY KEY AUTOINCREMENT,
    id_veterinaire INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,
    date_heure DATETIME NOT NULL,
    id_statut INTEGER NOT NULL,
    CONSTRAINT fk_rendezvous_veterinaire FOREIGN KEY (id_veterinaire) REFERENCES veterinaire(id_veterinaire),
    CONSTRAINT fk_rendezvous_animal FOREIGN KEY (id_animal) REFERENCES animal(id_animal),
    CONSTRAINT fk_rendezvous_statut FOREIGN KEY (id_statut) REFERENCES statut(id_statut)
);

CREATE INDEX IF NOT EXISTS idx_rendezvous_veterinaire_date
    ON rendezvous (id_veterinaire, date_heure);
