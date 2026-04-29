<?php
require_once 'config.php';
require_once 'includes/db.php';

try {
    // Add registration_number column to students table
    echo "Adding registration_number column to students table...\n";
    $db->exec("ALTER TABLE students ADD COLUMN registration_number VARCHAR(20) UNIQUE AFTER batch_id");
    echo "✓ Added registration_number to students table\n";
    
    // Add registration_number column to teachers table  
    echo "Adding registration_number column to teachers table...\n";
    $db->exec("ALTER TABLE teachers ADD COLUMN registration_number VARCHAR(20) UNIQUE AFTER course_id");
    echo "✓ Added registration_number to teachers table\n";
    
    // Add registration_number column to parents table
    echo "Adding registration_number column to parents table...\n";
    $db->exec("ALTER TABLE parents ADD COLUMN registration_number VARCHAR(20) UNIQUE AFTER student_id");
    echo "✓ Added registration_number to parents table\n";
    
    // Make course_id and batch_id nullable in students table
    echo "Making course_id and batch_id nullable in students table...\n";
    $db->exec("ALTER TABLE students MODIFY COLUMN course_id INT NULL");
    $db->exec("ALTER TABLE students MODIFY COLUMN batch_id INT NULL");
    echo "✓ Made course_id and batch_id nullable in students table\n";
    
    // Make course_id nullable in teachers table
    echo "Making course_id nullable in teachers table...\n";
    $db->exec("ALTER TABLE teachers MODIFY COLUMN course_id INT NULL");
    echo "✓ Made course_id nullable in teachers table\n";
    
    // Update foreign key constraints to SET NULL
    echo "Updating foreign key constraints...\n";
    try {
        $db->exec("ALTER TABLE students DROP FOREIGN KEY students_ibfk_2");
        $db->exec("ALTER TABLE students DROP FOREIGN KEY students_ibfk_3");
        $db->exec("ALTER TABLE students ADD FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL");
        $db->exec("ALTER TABLE students ADD FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE SET NULL");
        echo "✓ Updated students foreign key constraints\n";
    } catch (PDOException $e) {
        echo "⚠️  Foreign key update for students failed (may already be updated): " . $e->getMessage() . "\n";
    }
    
    try {
        $db->exec("ALTER TABLE teachers DROP FOREIGN KEY teachers_ibfk_2");
        $db->exec("ALTER TABLE teachers ADD FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL");
        echo "✓ Updated teachers foreign key constraints\n";
    } catch (PDOException $e) {
        echo "⚠️  Foreign key update for teachers failed (may already be updated): " . $e->getMessage() . "\n";
    }
    
    // Add indexes for registration_number columns
    echo "Adding indexes for registration_number columns...\n";
    try {
        $db->exec("ALTER TABLE students ADD INDEX idx_student_reg (registration_number)");
        echo "✓ Added students registration_number index\n";
    } catch (PDOException $e) {
        echo "⚠️  Students index already exists or failed: " . $e->getMessage() . "\n";
    }
    
    try {
        $db->exec("ALTER TABLE teachers ADD INDEX idx_teacher_reg (registration_number)");
        echo "✓ Added teachers registration_number index\n";
    } catch (PDOException $e) {
        echo "⚠️  Teachers index already exists or failed: " . $e->getMessage() . "\n";
    }
    
    try {
        $db->exec("ALTER TABLE parents ADD INDEX idx_parent_reg (registration_number)");
        echo "✓ Added parents registration_number index\n";
    } catch (PDOException $e) {
        echo "⚠️  Parents index already exists or failed: " . $e->getMessage() . "\n";
    }
    
    echo "\n✅ Database schema updated successfully!\n";
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "⚠️  Column already exists. Continuing...\n";
    } else {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nDatabase migration completed.\n";
?>
