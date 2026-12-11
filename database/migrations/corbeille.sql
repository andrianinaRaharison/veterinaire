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
