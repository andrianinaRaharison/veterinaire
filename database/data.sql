-- ============================================================================
-- INSERTION DES DONNÉES
-- ============================================================================

INSERT OR IGNORE INTO role (libelle) VALUES
    ('Veterinaire'),
    ('Receptionniste'),
    ('Visiteur'),
    ('admin');

-- Personnes (mot de passe par défaut pour tous les comptes de test : "password")
INSERT INTO personne (nom, email, mot_de_passe, telephone, id_role) VALUES
    ('Rakoto', 'rakoto@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000000', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rabe', 'rabe@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000000', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rasoa', 'rasoa@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000000', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakely', 'rakely@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000000', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Radoko', 'radoko@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000001', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Vety', 'vety@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000002', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Veterinarian', 'veterinarian@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000003', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Dokotera', 'dokotera@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000004', (SELECT id_role FROM role WHERE libelle = 'Veterinaire'));

-- Races et poids moyens
INSERT INTO race (nom, poids_moyen) VALUES
    ('alika gasy', 22),
    ('saka gasy', 30),
    ('lapin americain', 6),
    ('tortue de mer', 30);

-- Animaux
INSERT INTO animal (nom, espece, poids, id_race)
SELECT 'Boby', 'Chien', 20, id_race FROM race WHERE nom = 'alika gasy'
UNION ALL
SELECT 'Toky', 'Chat', 26, id_race FROM race WHERE nom = 'saka gasy'
UNION ALL
SELECT 'Patrick', 'Lapin', 5, id_race FROM race WHERE nom = 'lapin americain'
UNION ALL
SELECT 'Ninja', 'Tortue', 29, id_race FROM race WHERE nom = 'tortue de mer';

-- Propriétaires
INSERT INTO proprietaire (id_personne, adresse)
SELECT id_personne, 'itaosy' FROM personne WHERE email = 'rakoto@gmail.com'
UNION ALL
SELECT id_personne, 'anosipatrana' FROM personne WHERE email = 'rabe@gmail.com'
UNION ALL
SELECT id_personne, 'ampefiloha' FROM personne WHERE email = 'rasoa@gmail.com'
UNION ALL
SELECT id_personne, 'anosy' FROM personne WHERE email = 'rakely@gmail.com';

-- Associations propriétaire <-> animal
INSERT INTO proprietaire_animal (id_proprietaire, id_animal)
SELECT pr.id_proprietaire, a.id_animal
FROM proprietaire pr
JOIN personne pe ON pr.id_personne = pe.id_personne
JOIN animal a ON a.nom = 'Boby'
WHERE pe.email = 'rakoto@gmail.com'
UNION ALL
SELECT pr.id_proprietaire, a.id_animal
FROM proprietaire pr
JOIN personne pe ON pr.id_personne = pe.id_personne
JOIN animal a ON a.nom = 'Toky'
WHERE pe.email = 'rabe@gmail.com'
UNION ALL
SELECT pr.id_proprietaire, a.id_animal
FROM proprietaire pr
JOIN personne pe ON pr.id_personne = pe.id_personne
JOIN animal a ON a.nom = 'Patrick'
WHERE pe.email = 'rasoa@gmail.com'
UNION ALL
SELECT pr.id_proprietaire, a.id_animal
FROM proprietaire pr
JOIN personne pe ON pr.id_personne = pe.id_personne
JOIN animal a ON a.nom = 'Ninja'
WHERE pe.email = 'rakely@gmail.com';

-- Contacts d'urgence
INSERT INTO contact_urgence (id_personne, id_animal)
SELECT pe.id_personne, a.id_animal
FROM personne pe
JOIN animal a ON a.nom = 'Boby'
WHERE pe.email = 'rakoto@gmail.com'
UNION ALL
SELECT pe.id_personne, a.id_animal
FROM personne pe
JOIN animal a ON a.nom = 'Toky'
WHERE pe.email = 'rabe@gmail.com'
UNION ALL
SELECT pe.id_personne, a.id_animal
FROM personne pe
JOIN animal a ON a.nom = 'Patrick'
WHERE pe.email = 'rasoa@gmail.com'
UNION ALL
SELECT pe.id_personne, a.id_animal
FROM personne pe
JOIN animal a ON a.nom = 'Ninja'
WHERE pe.email = 'rakely@gmail.com';

-- Vétérinaires
INSERT INTO veterinaire (id_personne, specialite)
SELECT id_personne, 'dentiste' FROM personne WHERE email = 'radoko@veto.mg'
UNION ALL
SELECT id_personne, 'urologue' FROM personne WHERE email = 'vety@veto.mg'
UNION ALL
SELECT id_personne, 'ostheopathe' FROM personne WHERE email = 'veterinarian@veto.mg'
UNION ALL
SELECT id_personne, 'nutritionniste' FROM personne WHERE email = 'dokotera@veto.mg';

-- Rendez-vous de démonstration, répartis sur les prochains jours
INSERT INTO rendezvous (id_veterinaire, id_animal, date_heure, id_statut)
SELECT v.id_veterinaire, a.id_animal, sample.date_heure, s.id_statut
FROM (
    SELECT 'radoko@veto.mg' AS veterinaire_email, 'Boby' AS animal_nom,
           date('now', '+1 day') || ' 09:00:00' AS date_heure, 'Planifié' AS statut
    UNION ALL
    SELECT 'vety@veto.mg', 'Toky', date('now', '+1 day') || ' 10:30:00', 'Confirmé'
    UNION ALL
    SELECT 'veterinarian@veto.mg', 'Patrick', date('now', '+2 days') || ' 14:00:00', 'Planifié'
    UNION ALL
    SELECT 'dokotera@veto.mg', 'Ninja', date('now', '+3 days') || ' 11:15:00', 'Confirmé'
    UNION ALL
    SELECT 'vety@veto.mg', 'Boby', date('now', '+4 days') || ' 09:30:00', 'Confirmé'
    UNION ALL
    SELECT 'radoko@veto.mg', 'Toky', date('now', '+5 days') || ' 13:30:00', 'Planifié'
    UNION ALL
    SELECT 'veterinarian@veto.mg', 'Patrick', date('now', '+7 days') || ' 15:00:00', 'Confirmé'
    UNION ALL
    SELECT 'dokotera@veto.mg', 'Ninja', date('now', '+8 days') || ' 16:00:00', 'Planifié'
) AS sample
JOIN personne p ON p.email = sample.veterinaire_email
JOIN veterinaire v ON v.id_personne = p.id_personne
JOIN animal a ON a.nom = sample.animal_nom
JOIN statut s ON s.nom_statut = sample.statut
WHERE NOT EXISTS (
    SELECT 1
    FROM rendezvous rv
    WHERE rv.id_veterinaire = v.id_veterinaire
      AND rv.id_animal = a.id_animal
      AND rv.date_heure = sample.date_heure
);