-- 1. Table centrale des personnes (propriétaires, contacts d'urgence, vétérinaires)
CREATE TABLE personne (
    id_personne INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(16)
);

-- 2. Table des races
CREATE TABLE race (
    id_race INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    poids_moyen FLOAT DEFAULT NULL
);

-- 3. Table des animaux
CREATE TABLE animal (
    id_animal INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    espece VARCHAR(50) NOT NULL,
    poids FLOAT DEFAULT NULL,
    id_race INT DEFAULT NULL,
    CONSTRAINT fk_animal_race FOREIGN KEY (id_race) REFERENCES race(id_race)
);

-- 4. Table des propriétaires
CREATE TABLE proprietaire (
    id_proprietaire INT PRIMARY KEY AUTO_INCREMENT,
    id_personne INT NOT NULL,
    adresse VARCHAR(50) DEFAULT NULL,
    CONSTRAINT fk_proprietaire_personne FOREIGN KEY (id_personne) REFERENCES personne(id_personne)
);

-- 5. Table d'association plusieurs-à-plusieurs entre propriétaires et animaux
CREATE TABLE proprietaire_animal (
    id_proprietaire_animal INT PRIMARY KEY AUTO_INCREMENT,
    id_proprietaire INT NOT NULL,
    id_animal INT NOT NULL,
    CONSTRAINT fk_pa_proprietaire FOREIGN KEY (id_proprietaire) REFERENCES proprietaire(id_proprietaire),
    CONSTRAINT fk_pa_animal FOREIGN KEY (id_animal) REFERENCES animal(id_animal),
    UNIQUE KEY uq_proprietaire_animal (id_proprietaire, id_animal)
);

-- 6. Table des contacts d'urgence liés à un animal
CREATE TABLE contact_urgence (
    id_contact_urgence INT PRIMARY KEY AUTO_INCREMENT,
    id_personne INT NOT NULL,
    id_animal INT NOT NULL,
    CONSTRAINT fk_cu_personne FOREIGN KEY (id_personne) REFERENCES personne(id_personne),
    CONSTRAINT fk_cu_animal FOREIGN KEY (id_animal) REFERENCES animal(id_animal)
);

-- 7. Table des vétérinaires
CREATE TABLE veterinaire (
    id_veterinaire INT PRIMARY KEY AUTO_INCREMENT,
    id_personne INT NOT NULL,
    specialite VARCHAR(50) DEFAULT NULL,
    CONSTRAINT fk_veterinaire_personne FOREIGN KEY (id_personne) REFERENCES personne(id_personne)
);