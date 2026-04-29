<?php
require_once 'includes/db.php';

echo "Adding registration_number column to students table...\n";

try {
    // Add registration_number column
    $sql = "ALTER TABLE students ADD COLUMN registration_number VARCHAR(8) UNIQUE AFTER batch_id";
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

echo "Generating 8-digit registration numbers for existing students...\n";

try {
    // Get all students without registration numbers
    $stmt = $db->query("SELECT student_id FROM students WHERE registration_number IS NULL OR registration_number = ''");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($students as $student) {
        $reg_number = null;
        $attempts = 0;
        $max_attempts = 100;
        
        // Generate unique 8-digit number
        while ($reg_number === null && $attempts < $max_attempts) {
            $reg_number = str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            
            // Check if it's unique
            $check = $db->prepare("SELECT COUNT(*) FROM students WHERE registration_number = ?");
            $check->execute([$reg_number]);
            if ($check->fetchColumn() > 0) {
                $reg_number = null; // Not unique, try again
            }
            $attempts++;
        }
        
        if ($reg_number) {
            $update = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
            $update->execute([$reg_number, $student['student_id']]);
            echo "Student ID {$student['student_id']}: Registration number $reg_number assigned.\n";
        } else {
            echo "Student ID {$student['student_id']}: Failed to generate unique registration number after $max_attempts attempts.\n";
        }
    }
    
    echo "\nTotal students updated: " . count($students) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error generating registration numbers: " . $e->getMessage() . "\n";
    exit(1);
}
?>
