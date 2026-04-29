<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Adding Parent Enrollment System Tables ===\n\n";

try {
    // Create parent_student_requests table
    echo "1. Creating parent_student_requests table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS parent_student_requests (
        request_id INT AUTO_INCREMENT PRIMARY KEY,
        parent_id INT NOT NULL,
        student_user_id INT NOT NULL,
        batch_id INT NOT NULL,
        request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        approved_by INT,
        approved_date TIMESTAMP NULL,
        rejection_reason TEXT,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_parent_id (parent_id),
        INDEX idx_student_user_id (student_user_id),
        INDEX idx_batch_id (batch_id),
        INDEX idx_status (status)
    )");
    echo "   ✓ parent_student_requests table created\n";
    
    // Create parent_student_relationships table for approved relationships
    echo "2. Creating parent_student_relationships table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS parent_student_relationships (
        relationship_id INT AUTO_INCREMENT PRIMARY KEY,
        parent_id INT NOT NULL,
        student_id INT NOT NULL,
        batch_id INT NOT NULL,
        relationship_type ENUM('parent', 'guardian', 'other') DEFAULT 'parent',
        approved_by INT,
        approved_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('active', 'inactive') DEFAULT 'active',
        can_monitor BOOLEAN DEFAULT TRUE,
        can_manage BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_parent_id (parent_id),
        INDEX idx_student_id (student_id),
        INDEX idx_batch_id (batch_id),
        INDEX idx_status (status),
        UNIQUE KEY unique_parent_student_batch (parent_id, student_id, batch_id)
    )");
    echo "   ✓ parent_student_relationships table created\n";
    
    // Add parent role to users table if not exists
    echo "3. Checking if parent role exists in users table...\n";
    $role_check = $db->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch(PDO::FETCH_ASSOC);
    if ($role_check) {
        echo "   ✓ role column exists\n";
        
        // Check if parent is in enum values
        $enum_values = $db->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch(PDO::FETCH_ASSOC);
        if (strpos($enum_values['Type'], 'parent') === false) {
            echo "   Adding parent to role enum...\n";
            $db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'teacher', 'student', 'parent')");
            echo "   ✓ parent role added\n";
        } else {
            echo "   ✓ parent role already exists\n";
        }
    }
    
    echo "\n✅ Parent Enrollment System tables created successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
?>
