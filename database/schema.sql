-- 1. Table centrale des personnes (propriétaires, contacts d'urgence, vétérinaires)
CREATE TABLE role (
    id_role INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(100) NOT NULL
);
CREATE UNIQUE INDEX uq_role_libelle ON role (libelle);

CREATE TABLE personne (
    id_personne INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mot_de_passe TEXT NOT NULL,
    telephone VARCHAR(16),
    id_role INTEGER NOT NULL,
    CONSTRAINT fk_personne_role FOREIGN KEY (id_role) REFERENCES role(id_role),
    CONSTRAINT uk_email UNIQUE (email)
);

CREATE TABLE audit_log (
    id_audit_log INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    id_utilisateur INTEGER DEFAULT NULL,
    entite_cible TEXT DEFAULT NULL,
    id_cible INTEGER DEFAULT NULL,
    adresse_ip TEXT DEFAULT NULL,
    role_precedent TEXT DEFAULT NULL,
    role_nouveau TEXT DEFAULT NULL,
    date_action DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_log_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES personne(id_personne) ON DELETE SET NULL
);
CREATE INDEX idx_audit_log_action_date ON audit_log (action, date_action);
CREATE INDEX idx_audit_log_utilisateur_date ON audit_log (id_utilisateur, date_action);

-- 2. Table des races 
CREATE TABLE race (
    id_race INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    poids_moyen REAL DEFAULT NULL
);

-- 3. Table des animaux
CREATE TABLE animal (
    id_animal INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    espece VARCHAR(50) NOT NULL,
    poids REAL DEFAULT NULL,
    id_race INTEGER DEFAULT NULL,
    CONSTRAINT fk_animal_race FOREIGN KEY (id_race) REFERENCES race(id_race)
);

-- 4. Table des propriétaires
CREATE TABLE proprietaire (
    id_proprietaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_personne INTEGER NOT NULL,
    adresse VARCHAR(50) DEFAULT NULL,
    CONSTRAINT fk_proprietaire_personne FOREIGN KEY (id_personne) REFERENCES personne(id_personne)
);

-- 5. Table d'association plusieurs-à-plusieurs entre propriétaires et animaux
CREATE TABLE proprietaire_animal (
    id_proprietaire_animal INTEGER PRIMARY KEY AUTOINCREMENT,
    id_proprietaire INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,
    CONSTRAINT fk_pa_proprietaire FOREIGN KEY (id_proprietaire) REFERENCES proprietaire(id_proprietaire),
    CONSTRAINT fk_pa_animal FOREIGN KEY (id_animal) REFERENCES animal(id_animal),
    CONSTRAINT uq_proprietaire_animal UNIQUE (id_proprietaire, id_animal)
);

-- 6. Table des contacts d'urgence liés à un animal
CREATE TABLE contact_urgence (
    id_contact_urgence INTEGER PRIMARY KEY AUTOINCREMENT,
    id_personne INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,
    CONSTRAINT fk_cu_personne FOREIGN KEY (id_personne) REFERENCES personne(id_personne),
    CONSTRAINT fk_cu_animal FOREIGN KEY (id_animal) REFERENCES animal(id_animal)
);

-- 7. Table des vétérinaires
CREATE TABLE veterinaire (
    id_veterinaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_personne INTEGER NOT NULL,
    specialite VARCHAR(50) DEFAULT NULL,
    CONSTRAINT fk_veterinaire_personne FOREIGN KEY (id_personne) REFERENCES personne(id_personne)
);

BEGIN TRANSACTION;

ALTER TABLE personne ADD COLUMN deleted_at DATETIME DEFAULT NULL;
ALTER TABLE race ADD COLUMN deleted_at DATETIME DEFAULT NULL;
ALTER TABLE animal ADD COLUMN deleted_at DATETIME DEFAULT NULL;
ALTER TABLE proprietaire ADD COLUMN deleted_at DATETIME DEFAULT NULL;
ALTER TABLE proprietaire_animal ADD COLUMN deleted_at DATETIME DEFAULT NULL;
ALTER TABLE contact_urgence ADD COLUMN deleted_at DATETIME DEFAULT NULL;
ALTER TABLE veterinaire ADD COLUMN deleted_at DATETIME DEFAULT NULL;

COMMIT;

CREATE TABLE IF NOT EXISTS statut (
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_statut TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO statut (nom_statut)
VALUES ('Planifié'), ('Confirmé'), ('En cours');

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

ALTER TABLE rendezvous ADD COLUMN deleted_at DATETIME DEFAULT NULL;

CREATE TABLE IF NOT EXISTS corbeille_action (
    id_corbeille_action INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    entity_label TEXT NOT NULL,
    record_id INTEGER NOT NULL,
    record_label TEXT NOT NULL,
    actor_id INTEGER DEFAULT NULL,
    actor_name TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_corbeille_action_created
    ON corbeille_action (created_at);

CREATE TABLE IF NOT EXISTS statut_admin (
    id_statut_admin INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO statut_admin (libelle)
SELECT nom_statut
FROM statut;


