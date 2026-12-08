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

INSERT INTO rendezvous (id_veterinaire, id_animal, date_heure, id_statut)
SELECT v.id_veterinaire, a.id_animal, '2026-12-10 09:00:00', s.id_statut
FROM veterinaire v
JOIN personne p ON p.id_personne = v.id_personne
JOIN animal a ON a.nom = 'Boby'
JOIN statut s ON s.nom_statut = 'Planifié'
WHERE p.email = 'veterinarian@veto.mg'
  AND NOT EXISTS (
      SELECT 1
      FROM rendezvous r
      WHERE r.id_veterinaire = v.id_veterinaire
        AND r.id_animal = a.id_animal
        AND r.date_heure = '2026-12-10 09:00:00'
  );

INSERT INTO rendezvous (id_veterinaire, id_animal, date_heure, id_statut)
SELECT v.id_veterinaire, a.id_animal, '2026-12-10 11:00:00', s.id_statut
FROM veterinaire v
JOIN personne p ON p.id_personne = v.id_personne
JOIN animal a ON a.nom = 'Toky'
JOIN statut s ON s.nom_statut = 'Confirmé'
WHERE p.email = 'dokotera@veto.mg'
  AND NOT EXISTS (
      SELECT 1
      FROM rendezvous r
      WHERE r.id_veterinaire = v.id_veterinaire
        AND r.id_animal = a.id_animal
        AND r.date_heure = '2026-12-10 11:00:00'
  );

INSERT INTO rendezvous (id_veterinaire, id_animal, date_heure, id_statut)
SELECT v.id_veterinaire, a.id_animal, '2026-12-11 14:30:00', s.id_statut
FROM veterinaire v
JOIN personne p ON p.id_personne = v.id_personne
JOIN animal a ON a.nom = 'Ninja'
JOIN statut s ON s.nom_statut = 'Planifié'
WHERE p.email = 'veterinarian@veto.mg'
  AND NOT EXISTS (
      SELECT 1
      FROM rendezvous r
      WHERE r.id_veterinaire = v.id_veterinaire
        AND r.id_animal = a.id_animal
        AND r.date_heure = '2026-12-11 14:30:00'
  );
