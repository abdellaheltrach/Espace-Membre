USE espace_membre;

-- Members with their formation, by last name
SELECT m.nom, m.prenom, f.nom AS formation
FROM membres m JOIN formations f ON f.id = m.formation_id
ORDER BY m.nom;

-- Members per formation, including empty ones
SELECT f.nom, COUNT(m.id) AS membres
FROM formations f LEFT JOIN membres m ON m.formation_id = f.id
GROUP BY f.id, f.nom
ORDER BY f.id;

-- Members who never logged in
SELECT m.prenom, m.nom
FROM membres m LEFT JOIN connexions c ON c.membre_id = m.id
WHERE c.id IS NULL;

-- Last login of each member
SELECT m.prenom, MAX(c.date_connexion) AS derniere_connexion
FROM membres m LEFT JOIN connexions c ON c.membre_id = m.id
GROUP BY m.id, m.prenom
ORDER BY derniere_connexion DESC;

-- All logins, newest first
SELECT m.prenom, m.nom, f.nom AS formation, c.date_connexion
FROM connexions c
JOIN membres m ON m.id = c.membre_id
JOIN formations f ON f.id = m.formation_id
ORDER BY c.date_connexion DESC;
