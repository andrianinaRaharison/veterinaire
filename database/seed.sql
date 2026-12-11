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

PRAGMA foreign_keys = ON;
BEGIN TRANSACTION;

-- ============================================================================
-- 1. RACES COMPLÉMENTAIRES (conservation des 4 races déjà présentes)
-- ============================================================================
INSERT OR IGNORE INTO race (nom, poids_moyen) VALUES
    ('Labrador Retriever', 30.0),
    ('Berger Allemand', 34.0),
    ('Bulldog Francais', 12.0),
    ('Caniche', 8.0),
    ('Siamois', 4.0),
    ('Maine Coon', 7.5),
    ('Persan', 4.8),
    ('Lapin Nain', 1.5),
    ('Tortue Hermann', 1.2);

-- ============================================================================
-- 2. PERSONNES SUPPLÉMENTAIRES
--    (36 Visiteurs/Propriétaires + 6 Vétérinaires, mot de passe = "password")
-- ============================================================================
INSERT OR IGNORE INTO personne (nom, email, mot_de_passe, telephone, id_role) VALUES
    -- 36 nouveaux Visiteurs (propriétaires & contacts d'urgence)
    ('Randria', 'randria@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000010', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Razanamasy', 'razanamasy@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000011', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rajaona', 'rajaona@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000012', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Raharison', 'raharison@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000013', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Ravelo', 'ravelo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000014', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakotomalala', 'rakotomalala@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000015', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Ramaroson', 'ramaroson@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000016', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Andrianina', 'andrianina@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000017', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Ratsimbazafy', 'ratsimbazafy@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000018', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rafanomezantsoa', 'rafano@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000019', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rasoanaivo', 'rasoanaivo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000020', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakotonirina', 'rakotonirina@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000021', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Randrianarisoa', 'randrianarisoa@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000022', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rabemananjara', 'rabemananjara@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000023', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Razafindrakoto', 'razafindrakoto@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000024', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Ranaivo', 'ranaivo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000025', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Andriamanantena', 'andriamanantena@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000026', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakotondrabe', 'rakotondrabe@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000027', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rasoamanana', 'rasoamanana@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000028', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rajaonarivelo', 'rajaonarivelo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000029', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Raharimalala', 'raharimalala@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000030', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Ravelojaona', 'ravelojaona@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000031', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakotoarisoa', 'rakotoarisoa@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000032', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Randriamampianina', 'randriamampianina@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000033', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Razanajatovo', 'razanajatovo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000034', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Andriantsitohaina', 'andriantsitohaina@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000035', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rabetokotany', 'rabetokotany@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000036', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rasolofoson', 'rasolofoson@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000037', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakotomanana', 'rakotomanana@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000038', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Randrianasolo', 'randrianasolo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000039', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Razafindrabe', 'razafindrabe@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000040', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Ranaivoson', 'ranaivoson@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000041', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Andriamihaja', 'andriamihaja@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000042', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rakotondrazaka', 'rakotondrazaka@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000043', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rasoarimalala', 'rasoarimalala@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000044', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),
    ('Rajaobelina', 'rajaobelina@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000045', (SELECT id_role FROM role WHERE libelle = 'Visiteur')),

    -- 6 nouveaux Vétérinaires
    ('Razafy', 'razafy@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000005', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Rakotozafy', 'rakotozafy@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000006', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Rasoanirina', 'rasoanirina@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0340000007', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Randriamanana', 'randriamanana@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0370000008', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Raveloson', 'raveloson@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000009', (SELECT id_role FROM role WHERE libelle = 'Veterinaire')),
    ('Raharinirina', 'raharinirina@veto.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0330000010', (SELECT id_role FROM role WHERE libelle = 'Veterinaire'));

-- ============================================================================
-- 3. PROPRIÉTAIRES SUPPLÉMENTAIRES (tous les Visiteurs pas encore enregistrés)
-- ============================================================================
INSERT INTO proprietaire (id_personne, adresse)
SELECT pe.id_personne,
       CASE (pe.id_personne % 12)
           WHEN 0 THEN 'ivandry'
           WHEN 1 THEN 'analakely'
           WHEN 2 THEN 'mahamasina'
           WHEN 3 THEN 'tsiadana'
           WHEN 4 THEN 'ankadifotsy'
           WHEN 5 THEN 'isoraka'
           WHEN 6 THEN 'andoharanofotsy'
           WHEN 7 THEN 'tanjombato'
           WHEN 8 THEN 'talatamaty'
           WHEN 9 THEN 'ivato'
           WHEN 10 THEN 'ambohipo'
           ELSE 'antsakaviro'
       END
FROM personne pe
JOIN role r ON pe.id_role = r.id_role
WHERE r.libelle = 'Visiteur'
  AND NOT EXISTS (
      SELECT 1 FROM proprietaire pr WHERE pr.id_personne = pe.id_personne
  );

-- ============================================================================
-- 4. VÉTÉRINAIRES SUPPLÉMENTAIRES (tous les Vétérinaires pas encore enregistrés)
-- ============================================================================
INSERT INTO veterinaire (id_personne, specialite)
SELECT pe.id_personne,
       CASE (pe.id_personne % 6)
           WHEN 0 THEN 'chirurgien'
           WHEN 1 THEN 'dermatologue'
           WHEN 2 THEN 'cardiologue'
           WHEN 3 THEN 'ophtalmologue'
           WHEN 4 THEN 'orthopediste'
           ELSE 'urgentiste'
       END
FROM personne pe
JOIN role r ON pe.id_role = r.id_role
WHERE r.libelle = 'Veterinaire'
  AND NOT EXISTS (
      SELECT 1 FROM veterinaire v WHERE v.id_personne = pe.id_personne
  );

-- ============================================================================
-- 5. 96 NOUVEAUX ANIMAUX (pour atteindre 100 animaux au total avec les 4 existants)
-- ============================================================================
WITH RECURSIVE
    noms(idx, nom, espece, race_nom, poids) AS (
        VALUES
        (1, 'Rex', 'Chien', 'alika gasy', 21.5),
        (2, 'Bella', 'Chien', 'Labrador Retriever', 28.5),
        (3, 'Max', 'Chien', 'Berger Allemand', 35.0),
        (4, 'Luna', 'Chat', 'saka gasy', 4.2),
        (5, 'Charlie', 'Chien', 'Bulldog Francais', 12.4),
        (6, 'Milo', 'Chat', 'Siamois', 3.9),
        (7, 'Rocky', 'Chien', 'alika gasy', 23.0),
        (8, 'Nala', 'Chat', 'Maine Coon', 7.8),
        (9, 'Oscar', 'Chien', 'Caniche', 7.5),
        (10, 'Chloe', 'Chat', 'Persan', 4.6),
        (11, 'Simba', 'Chat', 'saka gasy', 5.1),
        (12, 'Daisy', 'Lapin', 'lapin americain', 5.8),
        (13, 'Panpan', 'Lapin', 'Lapin Nain', 1.4),
        (14, 'Noisette', 'Lapin', 'lapin americain', 6.2),
        (15, 'Caroline', 'Tortue', 'tortue de mer', 28.0),
        (16, 'Franklin', 'Tortue', 'Tortue Hermann', 1.3),
        (17, 'Buddy', 'Chien', 'alika gasy', 20.8),
        (18, 'Lola', 'Chien', 'Berger Allemand', 33.4),
        (19, 'Felix', 'Chat', 'saka gasy', 4.7),
        (20, 'Toby', 'Chien', 'Bulldog Francais', 11.9),
        (21, 'Mia', 'Chat', 'Siamois', 4.1),
        (22, 'Jack', 'Chien', 'Labrador Retriever', 29.5),
        (23, 'Tigrou', 'Chat', 'Maine Coon', 8.1),
        (24, 'Molly', 'Chien', 'Caniche', 8.2),
        (25, 'Duchesse', 'Chat', 'Persan', 4.9),
        (26, 'Leo', 'Chat', 'saka gasy', 5.4),
        (27, 'Snoopy', 'Chien', 'alika gasy', 22.3),
        (28, 'Flocon', 'Lapin', 'Lapin Nain', 1.6),
        (29, 'Caramel', 'Lapin', 'lapin americain', 5.9),
        (30, 'Speedy', 'Tortue', 'Tortue Hermann', 1.2),
        (31, 'Donatello', 'Tortue', 'tortue de mer', 31.0),
        (32, 'Zeus', 'Chien', 'Labrador Retriever', 32.0),
        (33, 'Roxy', 'Chien', 'Berger Allemand', 34.8),
        (34, 'Minette', 'Chat', 'saka gasy', 4.3),
        (35, 'Buster', 'Chien', 'Bulldog Francais', 12.8),
        (36, 'Cleo', 'Chat', 'Siamois', 3.8),
        (37, 'Marley', 'Chien', 'alika gasy', 21.0),
        (38, 'Oreo', 'Chat', 'Maine Coon', 7.2),
        (39, 'Ruby', 'Chien', 'Caniche', 7.9),
        (40, 'Perle', 'Chat', 'Persan', 4.5),
        (41, 'Bagheera', 'Chat', 'saka gasy', 5.6),
        (42, 'Cooper', 'Chien', 'alika gasy', 23.4),
        (43, 'Boule', 'Lapin', 'Lapin Nain', 1.5),
        (44, 'Cannelle', 'Lapin', 'lapin americain', 6.1),
        (45, 'Leonardo', 'Tortue', 'tortue de mer', 29.5),
        (46, 'Raphael', 'Tortue', 'Tortue Hermann', 1.4),
        (47, 'Duke', 'Chien', 'Labrador Retriever', 29.4),
        (48, 'Maya', 'Chien', 'Berger Allemand', 32.9),
        (49, 'Gribouille', 'Chat', 'saka gasy', 4.8),
        (50, 'Louie', 'Chien', 'Bulldog Francais', 11.7),
        (51, 'Saphir', 'Chat', 'Siamois', 4.2),
        (52, 'Sam', 'Chien', 'alika gasy', 20.5),
        (53, 'Garfield', 'Chat', 'Maine Coon', 8.4),
        (54, 'Zoey', 'Chien', 'Caniche', 8.4),
        (55, 'Neige', 'Chat', 'Persan', 4.7),
        (56, 'ShereKhan', 'Chat', 'saka gasy', 5.3),
        (57, 'Bailey', 'Chien', 'alika gasy', 22.8),
        (58, 'Pompon', 'Lapin', 'Lapin Nain', 1.4),
        (59, 'Chocolat', 'Lapin', 'lapin americain', 5.7),
        (60, 'Michelangelo', 'Tortue', 'tortue de mer', 30.2),
        (61, 'Tuga', 'Tortue', 'Tortue Hermann', 1.1),
        (62, 'Bear', 'Chien', 'Labrador Retriever', 31.5),
        (63, 'Kira', 'Chien', 'Berger Allemand', 33.7),
        (64, 'Moustache', 'Chat', 'saka gasy', 4.4),
        (65, 'Gus', 'Chien', 'Bulldog Francais', 12.1),
        (66, 'Iris', 'Chat', 'Siamois', 4.0),
        (67, 'Finn', 'Chien', 'alika gasy', 21.7),
        (68, 'Thor', 'Chat', 'Maine Coon', 7.9),
        (69, 'Lily', 'Chien', 'Caniche', 7.6),
        (70, 'Opale', 'Chat', 'Persan', 4.6),
        (71, 'Jaguar', 'Chat', 'saka gasy', 5.2),
        (72, 'Oliver', 'Chien', 'alika gasy', 22.1),
        (73, 'Plume', 'Lapin', 'Lapin Nain', 1.5),
        (74, 'Moka', 'Lapin', 'lapin americain', 6.3),
        (75, 'Kapoaka', 'Tortue', 'Tortue Hermann', 1.3),
        (76, 'Sokatra', 'Tortue', 'tortue de mer', 28.7),
        (77, 'Apollo', 'Chien', 'Labrador Retriever', 30.8),
        (78, 'Naya', 'Chien', 'Berger Allemand', 34.2),
        (79, 'Salem', 'Chat', 'saka gasy', 4.9),
        (80, 'Hugo', 'Chien', 'Bulldog Francais', 12.5),
        (81, 'Jade', 'Chat', 'Siamois', 3.9),
        (82, 'Murphy', 'Chien', 'alika gasy', 23.1),
        (83, 'Atlas', 'Chat', 'Maine Coon', 7.6),
        (84, 'Rosie', 'Chien', 'Caniche', 8.1),
        (85, 'Coton', 'Chat', 'Persan', 4.8),
        (86, 'Puma', 'Chat', 'saka gasy', 5.0),
        (87, 'Baxter', 'Chien', 'alika gasy', 21.9),
        (88, 'Neigeux', 'Lapin', 'Lapin Nain', 1.6),
        (89, 'Biscuit', 'Lapin', 'lapin americain', 6.0),
        (90, 'Fano', 'Tortue', 'tortue de mer', 30.5),
        (91, 'Mina', 'Tortue', 'Tortue Hermann', 1.2),
        (92, 'Shadow', 'Chien', 'Labrador Retriever', 29.9),
        (93, 'Tara', 'Chien', 'Berger Allemand', 33.1),
        (94, 'Pixel', 'Chat', 'saka gasy', 4.5),
        (95, 'Mochi', 'Chien', 'Bulldog Francais', 11.8),
        (96, 'Yumi', 'Chat', 'Siamois', 4.1)
    )
INSERT INTO animal (nom, espece, poids, id_race)
SELECT n.nom, n.espece, n.poids, r.id_race
FROM noms n
JOIN race r ON r.nom = n.race_nom;

-- ============================================================================
-- 6. ASSOCIATIONS PROPRIÉTAIRE <-> ANIMAL
--    (attribue un propriétaire à chaque animal qui n'en a pas encore)
-- ============================================================================
WITH
    animaux_sans_prop AS (
        SELECT a.id_animal,
               ROW_NUMBER() OVER (ORDER BY a.id_animal) AS rn
        FROM animal a
        WHERE NOT EXISTS (
            SELECT 1 FROM proprietaire_animal pa WHERE pa.id_animal = a.id_animal
        )
    ),
    liste_prop AS (
        SELECT pr.id_proprietaire,
               ROW_NUMBER() OVER (ORDER BY pr.id_proprietaire) AS rn,
               COUNT(*) OVER () AS total_prop
        FROM proprietaire pr
    )
INSERT OR IGNORE INTO proprietaire_animal (id_proprietaire, id_animal)
SELECT lp.id_proprietaire, asp.id_animal
FROM animaux_sans_prop asp
JOIN liste_prop lp
  ON lp.rn = ((asp.rn - 1) % lp.total_prop) + 1;

-- ============================================================================
-- 7. CONTACTS D'URGENCE
--    (attribue un contact d'urgence Visiteur à chaque animal qui n'en a pas)
-- ============================================================================
WITH
    animaux_sans_cu AS (
        SELECT a.id_animal,
               ROW_NUMBER() OVER (ORDER BY a.id_animal) AS rn
        FROM animal a
        WHERE NOT EXISTS (
            SELECT 1 FROM contact_urgence cu WHERE cu.id_animal = a.id_animal
        )
    ),
    liste_visiteurs AS (
        SELECT pe.id_personne,
               ROW_NUMBER() OVER (ORDER BY pe.id_personne) AS rn,
               COUNT(*) OVER () AS total_vis
        FROM personne pe
        JOIN role r ON pe.id_role = r.id_role
        WHERE r.libelle = 'Visiteur'
    )
INSERT INTO contact_urgence (id_personne, id_animal)
SELECT lv.id_personne, ascu.id_animal
FROM animaux_sans_cu ascu
JOIN liste_visiteurs lv
  ON lv.rn = ((ascu.rn - 1) % lv.total_vis) + 1;

COMMIT;

-- mdp=password
INSERT INTO personne (nom, email, mot_de_passe, telephone, id_role) VALUES
    ('admin', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000000', (SELECT id_role FROM role WHERE libelle = 'admin'));

