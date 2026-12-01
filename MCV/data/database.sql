CREATE DATABASE IF NOT EXISTS plateforme_de_cours;
USE plateforme_de_cours;

CREATE TABLE IF NOT EXISTS matiere (
    id_matiere INT AUTO_INCREMENT PRIMARY KEY,
    nom_matiere VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

INSERT INTO matiere (nom_matiere, description) VALUES
('Informatique', 'Développement, réseaux et systèmes'),
('Finance', 'Comptabilité et gestion financière'),
('Marketing', 'Communication et stratégie digitale');

CREATE TABLE IF NOT EXISTS cours (
    id_cours INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    duree INT NOT NULL,
    id_formateur INT NOT NULL,
    id_matiere INT NOT NULL,
    INDEX idx_cours_matiere (id_matiere),
    CONSTRAINT fk_cours_matiere
        FOREIGN KEY (id_matiere) REFERENCES matiere (id_matiere)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
