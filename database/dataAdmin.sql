-- mdp=password
INSERT INTO personne (nom, email, mot_de_passe, telephone, id_role) VALUES
    ('admin', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0320000000', (SELECT id_role FROM role WHERE libelle = 'admin'));