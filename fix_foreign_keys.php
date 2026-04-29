<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "Fixing foreign key constraints...\n";

try {
    // First, make columns nullable
    echo "Making course_id and batch_id nullable in students table...\n";
    $db->exec("ALTER TABLE students MODIFY COLUMN course_id INT NULL");
    $db->exec("ALTER TABLE students MODIFY COLUMN batch_id INT NULL");
    echo "✓ Made columns nullable\n";
    
    // Drop existing foreign keys
    echo "Dropping existing foreign keys...\n";
    $db->exec("ALTER TABLE students DROP FOREIGN KEY IF EXISTS students_ibfk_2");
    $db->exec("ALTER TABLE students DROP FOREIGN KEY IF EXISTS students_ibfk_3");
    echo "✓ Dropped existing foreign keys\n";
    
    // Add new foreign keys with ON DELETE SET NULL
    echo "Adding new foreign keys with ON DELETE SET NULL...\n";
    $db->exec("ALTER TABLE students ADD CONSTRAINT fk_students_course FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL");
    $db->exec("ALTER TABLE students ADD CONSTRAINT fk_students_batch FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE SET NULL");
    echo "✓ Added new foreign keys\n";
    
    echo "\n✅ Foreign key constraints fixed successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\nDone.\n";
?>
