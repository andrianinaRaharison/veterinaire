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