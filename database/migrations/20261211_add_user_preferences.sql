BEGIN IMMEDIATE;

CREATE TABLE IF NOT EXISTS user_preference (
    id_personne INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'mg')),
    notifications_enabled INTEGER NOT NULL DEFAULT 0
        CHECK (notifications_enabled IN (0, 1)),
    CONSTRAINT fk_user_preference_personne
        FOREIGN KEY (id_personne) REFERENCES personne(id_personne) ON DELETE CASCADE
);

INSERT OR IGNORE INTO user_preference (id_personne, langue, notifications_enabled)
SELECT id_personne, 'fr', 0
FROM personne
WHERE deleted_at IS NULL;

COMMIT;
