<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "Making student_id nullable in parents table...\n";

try {
    // Make student_id nullable
    $db->exec("ALTER TABLE parents MODIFY COLUMN student_id INT NULL");
    echo "✓ Made student_id nullable\n";
    
    // Drop existing foreign key
    $db->exec("ALTER TABLE parents DROP FOREIGN KEY IF EXISTS parents_ibfk_2");
    echo "✓ Dropped existing foreign key\n";
    
    // Add new foreign key with ON DELETE SET NULL
    $db->exec("ALTER TABLE parents ADD CONSTRAINT fk_parents_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL");
    echo "✓ Added new foreign key with ON DELETE SET NULL\n";
    
    echo "\n✅ Parent student link made optional successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\nDone.\n";
?>
