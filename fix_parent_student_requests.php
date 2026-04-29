<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Fix Parent Student Requests Table ===\n\n";

try {
    // Check if student_id column exists
    $check_stmt = $db->query("SHOW COLUMNS FROM parent_student_requests LIKE 'student_id'");
    $column_exists = $check_stmt->fetch();
    
    if ($column_exists) {
        echo "1. Renaming student_id to student_user_id...\n";
        $db->exec("ALTER TABLE parent_student_requests CHANGE COLUMN student_id student_user_id INT NOT NULL");
        echo "   ✓ Column renamed\n";
    } else {
        echo "1. Column student_user_id already exists\n";
    }
    
    // Check if index exists and update it
    echo "2. Checking and updating indexes...\n";
    $db->exec("ALTER TABLE parent_student_requests DROP INDEX IF EXISTS idx_student_id");
    $db->exec("ALTER TABLE parent_student_requests ADD INDEX idx_student_user_id (student_user_id)");
    echo "   ✓ Indexes updated\n";
    
    echo "\n✅ Parent student requests table updated successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
?>
