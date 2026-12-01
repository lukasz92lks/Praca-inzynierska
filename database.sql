-- Flashcards AI – schemat bazy danych (MySQL / MariaDB)
-- Import: phpMyAdmin -> Import -> database.sql

CREATE DATABASE IF NOT EXISTS `project`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `project`;

-- Użytkownicy
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Zestawy fiszek
CREATE TABLE IF NOT EXISTS `folders` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `language` VARCHAR(50) DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_folders_user` (`user_id`),
    CONSTRAINT `fk_folders_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Fiszki (level: 0-3, od 2 fiszka jest uznana za opanowaną)
CREATE TABLE IF NOT EXISTS `flashcards` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `folder_id` INT NOT NULL,
    `word_front` VARCHAR(255) NOT NULL,
    `word_back` VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `level` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_flashcards_folder` (`folder_id`),
    CONSTRAINT `fk_flashcards_folder` FOREIGN KEY (`folder_id`)
        REFERENCES `folders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Historia sesji nauki
CREATE TABLE IF NOT EXISTS `flashcard_sessions` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `folder_id` INT NOT NULL,
    `total_cards` INT NOT NULL,
    `known_cards` INT NOT NULL,
    `percentage` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `mode` ENUM('all', 'weak') NOT NULL DEFAULT 'all',
    PRIMARY KEY (`id`),
    KEY `idx_sessions_user` (`user_id`),
    KEY `idx_sessions_folder` (`folder_id`),
    CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_sessions_folder` FOREIGN KEY (`folder_id`)
        REFERENCES `folders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Statystyki zestawu (jeden wiersz na użytkownika i zestaw)
CREATE TABLE IF NOT EXISTS `flashcard_stats` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `folder_id` INT NOT NULL,
    `last_percentage` INT NOT NULL,
    `best_percentage` INT NOT NULL,
    `sessions_count` INT NOT NULL DEFAULT 0,
    `last_studied` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_folder_unique` (`user_id`, `folder_id`),
    KEY `idx_stats_folder` (`folder_id`),
    CONSTRAINT `fk_stats_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_stats_folder` FOREIGN KEY (`folder_id`)
        REFERENCES `folders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
