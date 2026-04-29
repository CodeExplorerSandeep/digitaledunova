<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Creating MCQ Tables ===\n\n";

try {
    // Create mcq_questions table
    echo "1. Creating mcq_questions table...\n";
    $sql = "CREATE TABLE IF NOT EXISTS mcq_questions (
        question_id INT AUTO_INCREMENT PRIMARY KEY,
        test_id INT NOT NULL,
        question_text TEXT NOT NULL,
        question_type ENUM('single', 'multiple') DEFAULT 'single',
        marks INT DEFAULT 1,
        order_number INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (test_id) REFERENCES tests(test_id) ON DELETE CASCADE,
        INDEX idx_mcq_question_test (test_id)
    )";
    
    $db->exec($sql);
    echo "   ✓ mcq_questions table created\n";
    
    // Create mcq_options table
    echo "2. Creating mcq_options table...\n";
    $sql = "CREATE TABLE IF NOT EXISTS mcq_options (
        option_id INT AUTO_INCREMENT PRIMARY KEY,
        question_id INT NOT NULL,
        option_text TEXT NOT NULL,
        is_correct BOOLEAN DEFAULT FALSE,
        order_number INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (question_id) REFERENCES mcq_questions(question_id) ON DELETE CASCADE,
        INDEX idx_mcq_option_question (question_id)
    )";
    
    $db->exec($sql);
    echo "   ✓ mcq_options table created\n";
    
    // Create mcq_results table
    echo "3. Creating mcq_results table...\n";
    $sql = "CREATE TABLE IF NOT EXISTS mcq_results (
        result_id INT AUTO_INCREMENT PRIMARY KEY,
        test_id INT NOT NULL,
        student_id INT NOT NULL,
        question_id INT NOT NULL,
        selected_option_id INT NULL,
        is_correct BOOLEAN DEFAULT FALSE,
        marks_obtained DECIMAL(5,2) DEFAULT 0,
        answered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (test_id) REFERENCES tests(test_id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
        FOREIGN KEY (question_id) REFERENCES mcq_questions(question_id) ON DELETE CASCADE,
        FOREIGN KEY (selected_option_id) REFERENCES mcq_options(option_id) ON DELETE SET NULL,
        INDEX idx_mcq_result_test (test_id),
        INDEX idx_mcq_result_student (student_id)
    )";
    
    $db->exec($sql);
    echo "   ✓ mcq_results table created\n";
    
    echo "\n✅ MCQ tables created successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
?>
