<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Fix Parent Student Relationships Table ===\n\n";

try {
    // Check if student_id column exists
    $check_stmt = $db->query("SHOW COLUMNS FROM parent_student_relationships LIKE 'student_id'");
    $column_exists = $check_stmt->fetch();
    
    if ($column_exists) {
        echo "1. Renaming student_id to student_user_id...\n";
        $db->exec("ALTER TABLE parent_student_relationships CHANGE COLUMN student_id student_user_id INT NOT NULL");
        echo "   ✓ Column renamed\n";
    } else {
        echo "1. Column student_user_id already exists\n";
    }
    
    // Check if index exists and update it
    echo "2. Checking and updating indexes...\n";
    $db->exec("ALTER TABLE parent_student_relationships DROP INDEX IF EXISTS idx_relationship_student");
    $db->exec("ALTER TABLE parent_student_relationships ADD INDEX idx_relationship_student_user (student_user_id)");
    echo "   ✓ Indexes updated\n";
    
    echo "\n✅ Parent student relationships table updated successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
?>
