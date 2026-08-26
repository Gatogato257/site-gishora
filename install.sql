-- Script d'installation pour le site Gishora
-- Exécutez ce script dans phpMyAdmin ou via la ligne de commande MySQL.

CREATE DATABASE IF NOT EXISTS site_gishora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site_gishora;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  content TEXT NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page_id INT NOT NULL,
  user_id INT NOT NULL,
  comment_text TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS image_comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image_filename VARCHAR(255) NOT NULL,
  user_id INT NOT NULL,
  comment_text TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Exemples de contenu de base pour tester le site
INSERT INTO pages (title, slug, content, created_at) VALUES
('Gishora : histoire et patrimoine', 'gishora-histoire', 'Découvrez l\'histoire exceptionnelle de Gishora et sa richesse culturelle.', NOW()),
('Itinéraires touristiques', 'itineraires-touristiques', 'Explorez les parcours recommandés autour de Gishora et les meilleures activités à ne pas manquer.', NOW());
