<?php
require_once 'includes/db.php';

echo "Updating registration_number columns to VARCHAR(20) for alphanumeric support...\n";

try {
    // Update students table
    echo "Updating students.registration_number...\n";
    $db->exec("ALTER TABLE students MODIFY COLUMN registration_number VARCHAR(20)");
    echo "Students table updated.\n";
    
    // Update teachers table
    echo "Updating teachers.registration_number...\n";
    $db->exec("ALTER TABLE teachers MODIFY COLUMN registration_number VARCHAR(20)");
    echo "Teachers table updated.\n";
    
    // Update parents table
    echo "Updating parents.registration_number...\n";
    $db->exec("ALTER TABLE parents MODIFY COLUMN registration_number VARCHAR(20)");
    echo "Parents table updated.\n";
    
    echo "\nAll columns updated successfully!\n";
    
} catch (PDOException $e) {
    echo "Error updating columns: " . $e->getMessage() . "\n";
    exit(1);
}
?>
