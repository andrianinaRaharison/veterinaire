PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

CREATE TABLE statut (
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_statut TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO statut (nom_statut)
SELECT DISTINCT TRIM(statut)
FROM rendezvous;

CREATE TABLE rendezvous_new (
    id_rendezvous INTEGER PRIMARY KEY AUTOINCREMENT,
    id_veterinaire INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,
    date_heure DATETIME NOT NULL,
    id_statut INTEGER NOT NULL,
    CONSTRAINT fk_rendezvous_veterinaire FOREIGN KEY (id_veterinaire) REFERENCES veterinaire(id_veterinaire),
    CONSTRAINT fk_rendezvous_animal FOREIGN KEY (id_animal) REFERENCES animal(id_animal),
    CONSTRAINT fk_rendezvous_statut FOREIGN KEY (id_statut) REFERENCES statut(id_statut)
);

INSERT INTO rendezvous_new (id_rendezvous, id_veterinaire, id_animal, date_heure, id_statut)
SELECT rv.id_rendezvous, rv.id_veterinaire, rv.id_animal, rv.date_heure, statut.id_statut
FROM rendezvous rv
JOIN statut ON statut.nom_statut = TRIM(rv.statut);

DROP TABLE rendezvous;
ALTER TABLE rendezvous_new RENAME TO rendezvous;

CREATE INDEX idx_rendezvous_veterinaire_date
    ON rendezvous (id_veterinaire, date_heure);

COMMIT;

PRAGMA foreign_keys = ON;
