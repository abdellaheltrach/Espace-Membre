
-- database creation
DROP DATABASE IF EXISTS espace_membre;
CREATE DATABASE espace_membre CHARACTER SET utf8mb4;
USE espace_membre;

CREATE TABLE formations (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE membres (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(60)  NOT NULL,
    prenom        VARCHAR(60)  NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe  VARCHAR(255) NOT NULL,
    formation_id  INT NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE RESTRICT
);

CREATE TABLE connexions (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    membre_id      INT NOT NULL,
    date_connexion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE
);


-- insertion

INSERT INTO formations (nom) VALUES
('Développement web'), ('Design graphique'), ('Data'), ('Cybersécurité');

-- 2) members (password: Membre2026)
INSERT INTO membres (nom, prenom, email, mot_de_passe, formation_id) VALUES
('Martin', 'Léa', 'lea.martin@example.com', '$2y$10$KWu4leDDOvsmpgmh7Jd03uJTgrE93uMRQrZ0Qs.mR.czpEvTMLOh6', 1),
('Bernard', 'Hugo', 'hugo.bernard@example.com', '$2y$10$KWu4leDDOvsmpgmh7Jd03uJTgrE93uMRQrZ0Qs.mR.czpEvTMLOh6', 1),
('Laurent', 'Emma', 'emma.laurent@example.com', '$2y$10$KWu4leDDOvsmpgmh7Jd03uJTgrE93uMRQrZ0Qs.mR.czpEvTMLOh6', 2),
('Moreau', 'Lucas', 'lucas.moreau@example.com', '$2y$10$KWu4leDDOvsmpgmh7Jd03uJTgrE93uMRQrZ0Qs.mR.czpEvTMLOh6', 1),
('Petit', 'Chloé', 'chloe.petit@example.com', '$2y$10$KWu4leDDOvsmpgmh7Jd03uJTgrE93uMRQrZ0Qs.mR.czpEvTMLOh6', 3),
('Roux', 'Nathan', 'nathan.roux@example.com', '$2y$10$KWu4leDDOvsmpgmh7Jd03uJTgrE93uMRQrZ0Qs.mR.czpEvTMLOh6', 2);

-- 3) logins
INSERT INTO connexions (membre_id, date_connexion) VALUES
(1,'2026-12-21 09:05'),
(1,'2026-12-22 09:10'), 
(1,'2026-12-24 14:30'),
(2,'2026-12-21 09:12'),
(2,'2026-12-23 10:00'),
(3,'2026-12-22 08:55'),
(5,'2026-12-23 16:20'),
(5,'2026-12-24 09:00');
