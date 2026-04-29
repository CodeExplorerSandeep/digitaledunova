<?php
require_once 'includes/db.php';

echo "Adding registration_number column to teachers table...\n";

try {
    // Add registration_number column
    $sql = "ALTER TABLE teachers ADD COLUMN registration_number VARCHAR(8) UNIQUE AFTER user_id";
    $db->exec($sql);
    echo "Column added successfully.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column already exists. Skipping...\n";
    } else {
        echo "Error adding column: " . $e->getMessage() . "\n";
        exit(1);
    }
}

echo "Generating 8-digit registration numbers for existing teachers starting from 10000000...\n";

try {
    // Get all teachers without registration numbers
    $stmt = $db->query("SELECT teacher_id FROM teachers WHERE registration_number IS NULL OR registration_number = '' ORDER BY teacher_id");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Start from 10000000
    $current_number = 10000000;
    
    foreach ($teachers as $teacher) {
        $stmt = $db->prepare("UPDATE teachers SET registration_number = ? WHERE teacher_id = ?");
        $stmt->execute([(string)$current_number, $teacher['teacher_id']]);
        echo "Teacher ID {$teacher['teacher_id']}: Registration number $current_number assigned.\n";
        $current_number++;
    }
    
    echo "\nTotal teachers updated: " . count($teachers) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error generating registration numbers: " . $e->getMessage() . "\n";
    exit(1);
}
?>
