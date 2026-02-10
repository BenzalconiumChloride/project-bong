<?php
require_once 'global-library/database.php';

$sqls = [
    "CREATE TABLE IF NOT EXISTS sessions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT DEFAULT 1,
        start_time DATETIME NOT NULL,
        end_time DATETIME NULL,
        total_score INT DEFAULT 0,
        total_questions INT DEFAULT 0,
        correct_answers INT DEFAULT 0,
        duration_seconds INT DEFAULT 0
    )",
    "CREATE TABLE IF NOT EXISTS questions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        session_id INT NOT NULL,
        game_type ENUM('phonics', 'sightwords', 'vocabulary', 'spelling', 'comprehension', 'sentences', 'addition', 'subtraction', 'multiplication', 'division', 'mixed', 'counting') NOT NULL,
        difficulty ENUM('beginner', 'intermediate', 'advanced', 'expert', 'easy', 'medium', 'hard') NOT NULL,
        word VARCHAR(100),
        is_correct BOOLEAN DEFAULT FALSE,
        time_taken DECIMAL(5,2) DEFAULT 0,
        score_earned INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS words_learned (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT DEFAULT 1,
        word VARCHAR(100) NOT NULL,
        game_type VARCHAR(50),
        difficulty VARCHAR(50),
        times_correct INT DEFAULT 0,
        times_attempted INT DEFAULT 0,
        first_learned TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_practiced TIMESTAMP NULL,
        UNIQUE KEY unique_word_user (user_id, word)
    )",
    "CREATE TABLE IF NOT EXISTS progress (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT DEFAULT 1,
        date DATE NOT NULL,
        total_score INT DEFAULT 0,
        questions_answered INT DEFAULT 0,
        correct_answers INT DEFAULT 0,
        accuracy DECIMAL(5,2) DEFAULT 0,
        games_played INT DEFAULT 0,
        UNIQUE KEY unique_user_date (user_id, date)
    )",
    "CREATE TABLE IF NOT EXISTS achievements (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT DEFAULT 1,
        achievement_type VARCHAR(50) NOT NULL,
        achievement_name VARCHAR(100) NOT NULL,
        achieved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($sqls as $sql) {
    try {
        $conn->exec($sql);
        echo "Successfully executed: " . substr($sql, 0, 30) . "...\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>