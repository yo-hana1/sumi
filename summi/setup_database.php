-- setup_database.sql
CREATE DATABASE IF NOT EXISTS sumi_db;
USE sumi_db;

-- Tabel untuk menyimpan responden
CREATE TABLE IF NOT EXISTS respondents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    password_hash VARCHAR(255) NOT NULL,
    software_use TEXT NOT NULL,
    importance ENUM('extremely_important', 'important', 'not_very_important', 'not_important_at_all') NOT NULL,
    skills ENUM('very_experienced_and_technical', 'experienced_but_not_technical', 'can_cope_with_most_software', 'find_most_software_difficult') NOT NULL,
    best_aspect TEXT NOT NULL,
    improvement TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk menyimpan jawaban SUMI
CREATE TABLE IF NOT EXISTS sumi_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    respondent_id INT,
    question_number INT NOT NULL,
    answer ENUM('agree', 'undecided', 'disagree') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (respondent_id) REFERENCES respondents(id) ON DELETE CASCADE
);

-- Tabel untuk analisis hasil (opsional, untuk caching)
CREATE TABLE IF NOT EXISTS sumi_analysis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    analysis_date DATE NOT NULL,
    total_respondents INT DEFAULT 0,
    agree_count INT DEFAULT 0,
    undecided_count INT DEFAULT 0,
    disagree_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);