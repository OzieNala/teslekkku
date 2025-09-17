-- OTF / Only The Family — Database Schema
-- Engine: MySQL 5.7+/MariaDB 10+
-- Charset: utf8mb4

CREATE DATABASE IF NOT EXISTS `otf_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `otf_db`;

-- Admins
CREATE TABLE IF NOT EXISTS `admins` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`email` VARCHAR(190) NOT NULL UNIQUE,
	`password_hash` VARCHAR(255) NOT NULL,
	`role` VARCHAR(50) NOT NULL DEFAULT 'admin',
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Settings (single row)
CREATE TABLE IF NOT EXISTS `settings` (
	`id` TINYINT UNSIGNED NOT NULL DEFAULT 1 PRIMARY KEY,
	`site_name` VARCHAR(190) NOT NULL,
	`tagline` VARCHAR(255) NOT NULL,
	`discord_invite` VARCHAR(255) NOT NULL,
	`discord_widget` VARCHAR(255) NOT NULL,
	`radio_embed` VARCHAR(255) NOT NULL,
	`logo` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Homies (members)
CREATE TABLE IF NOT EXISTS `homies` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(190) NOT NULL,
	`role` VARCHAR(120) NOT NULL,
	`active_time` VARCHAR(120) NULL,
	`bio` VARCHAR(255) NULL,
	`quote` VARCHAR(255) NULL,
	`avatar` VARCHAR(255) NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Organization ranks
CREATE TABLE IF NOT EXISTS `org_ranks` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`rank` VARCHAR(120) NOT NULL,
	`description` VARCHAR(255) NOT NULL,
	`sort_order` INT NOT NULL DEFAULT 0,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Slogans
CREATE TABLE IF NOT EXISTS `slogans` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`text` VARCHAR(255) NOT NULL,
	`sort_order` INT NOT NULL DEFAULT 0,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contents (html blocks)
CREATE TABLE IF NOT EXISTS `contents` (
	`key` VARCHAR(64) NOT NULL PRIMARY KEY,
	`html` MEDIUMTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Gallery
CREATE TABLE IF NOT EXISTS `gallery` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`path` VARCHAR(255) NOT NULL,
	`caption` VARCHAR(255) NULL,
	`date` VARCHAR(64) NULL,
	`location` VARCHAR(190) NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Defaults
INSERT INTO `settings` (`id`,`site_name`,`tagline`,`discord_invite`,`discord_widget`,`radio_embed`,`logo`)
VALUES (1,'OTF — Only The Family','Only The Family — Unity Over Everything','https://discord.com/invite/your-city','https://discord.com/widget?id=000000000000000000&theme=dark','https://example.com/radio-player-embed',NULL)
ON DUPLICATE KEY UPDATE `site_name`=VALUES(`site_name`);

INSERT INTO `org_ranks` (`rank`,`description`,`sort_order`) VALUES
('Boss','Pemegang visi. Final call, protect the fam.',1),
('Underboss','Right hand. Eksekusi rencana, jaga alur.',2),
('Capo','Lead unit. Bagi tugas, jaga disiplin.',3),
('Soldier','Operative. Jalan senyap, kerja bersih.',4),
('Support','Logistik, intel, medis. Backbone operasi.',5)
ON DUPLICATE KEY UPDATE `rank`=`rank`;

INSERT INTO `slogans` (`text`,`sort_order`) VALUES
('Family First.',1),
('Respect Earned.',2),
('Shadows Move Silent.',3)
ON DUPLICATE KEY UPDATE `text`=`text`;

INSERT INTO `contents` (`key`,`html`) VALUES
('rules','<ol>\n<li>No IRL hate. Keep it in-character, keep it real.</li>\n<li>No metagaming. Info OOC bukan buat IC. Respect the line.</li>\n<li>Respect consent. Skena dewasa? Pastikan semua setuju.</li>\n<li>No griefing. Kita crew berkelas, bukan chaos kids.</li>\n</ol>\n<p><strong>Pelanggaran serius akan kena ban permanen.</strong></p>')
ON DUPLICATE KEY UPDATE `html`=`html`;

INSERT INTO `contents` (`key`,`html`) VALUES
('about','<h3>2018 — Origin Story</h3><p>Di pojok kota yang selalu terlelap, beberapa fam ketemu visi sama: family first, hustle clean. Dari obrolan larut malam lahir OTF — bukan sekadar kru, tapi keluarga.</p><h3>2019 — First Ops</h3><p>Operasi pertama low-profile, precise. Kita belajar ritme kota, bangun jaringan, dan jaga integritas. Respect is earned, not asked.</p><h3>2021 — Rebrand</h3><p>Nama bergema, tapi arah kita bikin lebih tajam. O’Block jadi markah jalan, OTF jadi standar disiplin.</p><h3>2024 — Active Era</h3><p>Semakin solid. Struktur rapi, komunikasi berlapis, dan setiap langkah ada maksudnya. Unity over everything.</p>')
ON DUPLICATE KEY UPDATE `html`=`html`;

INSERT INTO `contents` (`key`,`html`) VALUES
('philosophy','<p><strong>Loyalty</strong> — Family dulu, selalu. Kita jaga satu sama lain.</p><p><strong>Respect</strong> — Hormati waktu, ruang, dan proses. Respect is earned.</p><p><strong>Discipline</strong> — Struktur, timing, eksekusi bersih. No sloppiness.</p><p><strong>Secrecy</strong> — Bicara seperlunya. Ops bicara lewat hasil.</p>')
ON DUPLICATE KEY UPDATE `html`=`html`;

-- Seed admin (email: admin@otf-roleplay.local / pass: V@ult!2025_OTF)
-- Password disimpan dalam bentuk hash (PASSWORD_DEFAULT)
INSERT INTO `admins` (`email`,`password_hash`,`role`)
VALUES ('admin@otf-roleplay.local', '$2y$10$9eZ9xQJq4O3w3V3o0Wg7ue7p2QmCXk8jxz1bP3hD3Lw0c6vQ8b.6C', 'superadmin')
ON DUPLICATE KEY UPDATE `role`='superadmin';
-- Hash di atas adalah placeholder. Setelah import, jalankan skrip PHP sekali untuk memperbarui jika perlu. 