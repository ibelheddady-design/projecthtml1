# Script SQL – Plateforme Web de Gestion Académique

sql
-- =====================================================
-- Création de la base de données
-- =====================================================

CREATE DATABASE IF NOT EXISTS mundiapolis_academic_platform;
USE mundiapolis_academic_platform;

-- =====================================================
-- TABLE : roles
-- =====================================================

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO roles (role_name) VALUES
('Administrateur'),
('Enseignant'),
('Étudiant');

-- =====================================================
-- TABLE : departements
-- =====================================================

CREATE TABLE departements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_departement VARCHAR(100) NOT NULL
);

INSERT INTO departements (nom_departement) VALUES
('Génie Informatique'),
('Intelligence Artificielle'),
('Cybersécurité'),
('Data Science'),
('Réseaux et Télécommunications');

-- =====================================================
-- TABLE : semestre
-- =====================================================

CREATE TABLE semestre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_semestre VARCHAR(20) NOT NULL
);

INSERT INTO semestre (nom_semestre) VALUES
('S1'),
('S2'),
('S3'),
('S4'),
('S5'),
('S6');

-- =====================================================
-- TABLE : users
-- =====================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (role_id) REFERENCES roles(id)
);

INSERT INTO users (nom, prenom, email, password, role_id) VALUES
('El Alaoui', 'Yassine', 'yassine.elalaoui@mundiapolis.ma', '123456', 1),
('Bennani', 'Salma', 'salma.bennani@mundiapolis.ma', '123456', 2),
('Amrani', 'Omar', 'omar.amrani@mundiapolis.ma', '123456', 3),
('Tazi', 'Hajar', 'hajar.tazi@mundiapolis.ma', '123456', 3),
('Lahlou', 'Karim', 'karim.lahlou@mundiapolis.ma', '123456', 2);

-- =====================================================
-- TABLE : teachers
-- =====================================================

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    specialite VARCHAR(100),
    departement_id INT,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (departement_id) REFERENCES departements(id)
);

INSERT INTO teachers (user_id, specialite, departement_id) VALUES
(2, 'Développement Web', 1),
(5, 'Base de Données', 4);

-- =====================================================
-- TABLE : students
-- =====================================================

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    cne VARCHAR(20) UNIQUE NOT NULL,
    date_naissance DATE,
    filiere VARCHAR(100),
    semestre_id INT,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (semestre_id) REFERENCES semestre(id)
);

INSERT INTO students (user_id, cne, date_naissance, filiere, semestre_id) VALUES
(3, 'R148596321', '2004-05-14', 'Génie Informatique', 6),
(4, 'R148596322', '2003-11-21', 'Data Science', 6);

-- =====================================================
-- TABLE : modules
-- =====================================================

CREATE TABLE modules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_module VARCHAR(100) NOT NULL,
    code_module VARCHAR(20) UNIQUE NOT NULL,
    coefficient INT DEFAULT 1,
    teacher_id INT,
    semestre_id INT,

    FOREIGN KEY (teacher_id) REFERENCES teachers(id),
    FOREIGN KEY (semestre_id) REFERENCES semestre(id)
);

INSERT INTO modules (nom_module, code_module, coefficient, teacher_id, semestre_id) VALUES
('Développement Web', 'WEB-S6', 3, 1, 6),
('Base de Données', 'BDD-S6', 2, 2, 6),
('JavaScript Avancé', 'JS-S6', 2, 1, 6),
('Sécurité Informatique', 'SEC-S6', 3, 2, 6);

-- =====================================================
-- TABLE : enrollements
-- =====================================================

CREATE TABLE enrollements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    module_id INT,
    date_inscription DATE DEFAULT (CURRENT_DATE),

    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (module_id) REFERENCES modules(id)
);

INSERT INTO enrollements (student_id, module_id) VALUES
(1,1),
(1,2),
(1,3),
(2,1),
(2,4);

-- =====================================================
-- TABLE : grades
-- =====================================================

CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    module_id INT,
    note FLOAT CHECK (note >= 0 AND note <= 20),
    session_type ENUM('Normale', 'Rattrapage') DEFAULT 'Normale',

    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (module_id) REFERENCES modules(id)
);

INSERT INTO grades (student_id, module_id, note, session_type) VALUES
(1,1,16.5,'Normale'),
(1,2,14.0,'Normale'),
(1,3,18.0,'Normale'),
(2,1,12.5,'Normale'),
(2,4,15.5,'Normale');

-- =====================================================
-- AFFICHAGE DES TABLES
-- =====================================================

SHOW TABLES;

-- =====================================================
-- REQUÊTES DE TEST
-- =====================================================

-- Liste des étudiants
SELECT
    students.id,
    users.nom,
    users.prenom,
    students.cne,
    students.filiere
FROM students
JOIN users ON students.user_id = users.id;

-- Liste des enseignants
SELECT
    teachers.id,
    users.nom,
    users.prenom,
    teachers.specialite
FROM teachers
JOIN users ON teachers.user_id = users.id;

-- Liste des notes
SELECT
    users.nom,
    users.prenom,
    modules.nom_module,
    grades.note
FROM grades
JOIN students ON grades.student_id = students.id
JOIN users ON students.user_id = users.id
JOIN modules ON grades.module_id = modules.id;

-- Calcul des moyennes
SELECT
    users.nom,
    users.prenom,
    ROUND(AVG(grades.note),2) AS moyenne_generale
FROM grades
JOIN students ON grades.student_id = students.id
JOIN users ON students.user_id = users.id
GROUP BY students.id;

