-- =========================================================
-- AimeNganomo Services — Schéma de base de données
-- À importer via phpMyAdmin dans le panneau InfinityFree
-- (Zone Manager > MySQL Databases > phpMyAdmin > Importer)
-- =========================================================

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) DEFAULT '',
  message TEXT NOT NULL,
  status ENUM('new','read','archived') DEFAULT 'new',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payment_declarations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(150) NOT NULL,
  amount_fcfa INT NOT NULL,
  operator ENUM('orange','mtn') NOT NULL,
  payer_name VARCHAR(120) NOT NULL,
  payer_phone VARCHAR(30) NOT NULL,
  reference VARCHAR(40) NOT NULL UNIQUE,
  note TEXT,
  status ENUM('pending','confirmed','rejected') DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  category VARCHAR(80) DEFAULT 'Général',
  summary VARCHAR(300) DEFAULT '',
  content_html LONGTEXT,
  pdf_path VARCHAR(255) DEFAULT NULL,
  status ENUM('draft','published') DEFAULT 'draft',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Compte admin par défaut : identifiant "aime" / mot de passe "ChangeMoi123!"
-- ⚠️ IMPORTANT : connecte-toi une fois puis CHANGE ce mot de passe immédiatement
-- depuis /admin/change_password.php — ne laisse jamais ce mot de passe par défaut en ligne.
INSERT INTO admin_users (username, password_hash) VALUES
('aime', '$2b$10$6jRV8D3QnYXvkYWf3bejRO/GlLIMFRvo7xsoPa1u2aKM4Eqx7v3Ja')
ON DUPLICATE KEY UPDATE username=username;

-- =========================================================
-- Document de démonstration : retour d'expérience sécurité
-- (contenu rédigé à un niveau général — sans détails techniques
--  d'exploitation — à ajuster/compléter depuis l'espace admin)
-- =========================================================
INSERT INTO documents (title, slug, category, summary, content_html, status) VALUES (
'Retour d''expérience : quand des sites Joomla ont été compromis',
'retour-experience-incident-joomla',
'Sécurité',
'Ce que la gestion d''un incident de compromission réel sur plusieurs sites Joomla m''a appris, et ce que ça change dans ma façon de sécuriser un site.',
'<h2>Le contexte</h2><p>Dans le cadre de mes fonctions d''administrateur réseau &amp; systèmes, j''ai été mobilisé pour piloter la réponse à un incident de sécurité réel touchant plusieurs sites web reposant sur Joomla. L''alerte est venue de l''apparition de pages d''accueil défigurées, remplacées par un message revendiquant l''intrusion.</p><p>L''investigation a montré que la compromission ne datait pas de la veille : des traces plus anciennes indiquaient un accès non autorisé déjà présent depuis plusieurs mois, resté invisible faute de surveillance active.</p><h2>Ce qui s''est passé, en résumé</h2><p>Des composants du CMS (thème et extensions tierces) n''étaient plus à jour. Cela a permis à un ou plusieurs attaquants de déposer des fichiers non autorisés sur le serveur, de créer des accès administrateur frauduleux, et de modifier l''apparence publique des sites — tout en bloquant, via des règles serveur malveillantes, l''accès légitime à certains répertoires.</p><h2>Ma part dans la réponse</h2><ul><li>Délimiter précisément le périmètre touché (quels sites, quels répertoires, depuis quand)</li><li>Effectuer un scan complet du serveur pour identifier les fichiers malveillants restants</li><li>Isoler les sites compromis pendant l''assainissement</li><li>Restaurer à partir de sauvegardes saines et vérifiées</li><li>Refermer les accès non autorisés et renforcer les permissions</li></ul><h2>Ce que j''en retiens, concrètement</h2><ul><li><strong>Les mises à jour ne sont pas optionnelles.</strong> La quasi-totalité des compromissions de ce type exploitent des failles déjà connues et déjà corrigées ailleurs.</li><li><strong>Le panneau d''administration ne doit jamais être exposé sans restriction.</strong> Restriction par IP, mots de passe uniques et robustes, authentification à deux facteurs quand c''est possible.</li><li><strong>La surveillance doit être active, pas ponctuelle.</strong> Un scan anti-malware régulier aurait permis de détecter la première compromission bien plus tôt.</li><li><strong>Les sauvegardes ne servent que si elles sont saines et testées.</strong> Une sauvegarde infectée ne résout rien.</li><li><strong>Un plan de réponse à incident doit exister avant l''incident</strong>, pas être improvisé pendant.</li></ul><p>Cette expérience nourrit directement la façon dont j''aborde le service de cybersécurité que je propose aujourd''hui : je ne me contente pas de livrer un site, je le construis — et je le maintiens — pour qu''il résiste à ce type de pression.</p>',
'published'
) ON DUPLICATE KEY UPDATE title=title;
