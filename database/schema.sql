CREATE DATABASE IF NOT EXISTS football_club
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE football_club;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE players (
    player_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    position VARCHAR(60) NOT NULL,
    jersey_no TINYINT UNSIGNED NOT NULL UNIQUE,
    dob DATE NULL,
    profile_picture VARCHAR(255) NULL,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_players_user FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE matches (
    match_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    opponent VARCHAR(120) NOT NULL,
    match_date DATE NOT NULL,
    venue VARCHAR(150) NOT NULL,
    result VARCHAR(40) NOT NULL,
    opponent_logo VARCHAR(255) NULL,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_matches_user FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE trainings (
    training_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    training_date DATE NOT NULL,
    focus_area VARCHAR(150) NOT NULL,
    attendance_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trainings_user FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;
