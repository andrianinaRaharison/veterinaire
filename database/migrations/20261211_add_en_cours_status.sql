BEGIN IMMEDIATE;

INSERT OR IGNORE INTO statut (nom_statut)
VALUES ('En cours');

INSERT OR IGNORE INTO statut_admin (libelle)
VALUES ('En cours');

COMMIT;
