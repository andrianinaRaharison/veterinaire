CREATE TABLE IF NOT EXISTS audit_log (
    id_audit_log INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    id_utilisateur INTEGER DEFAULT NULL,
    entite_cible TEXT DEFAULT NULL,
    id_cible INTEGER DEFAULT NULL,
    adresse_ip TEXT DEFAULT NULL,
    date_action DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_log_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES personne(id_personne) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_audit_log_action_date
    ON audit_log (action, date_action);
CREATE INDEX IF NOT EXISTS idx_audit_log_utilisateur_date
    ON audit_log (id_utilisateur, date_action);
