<?php
require_once 'includes/db.php';

echo "Updating existing registration numbers with prefixes...\n";

try {
    // Update student registration numbers with SE prefix
    echo "\nUpdating students...\n";
    $stmt = $db->query("SELECT student_id, registration_number FROM students WHERE registration_number IS NOT NULL AND registration_number != '' AND registration_number NOT LIKE 'SE%'");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($students as $student) {
        $new_reg = 'SE' . $student['registration_number'];
        $update = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
        $update->execute([$new_reg, $student['student_id']]);
        echo "Student ID {$student['student_id']}: {$student['registration_number']} -> $new_reg\n";
    }
    echo "Total students updated: " . count($students) . "\n";
    
    // Update teacher registration numbers with TR prefix
    echo "\nUpdating teachers...\n";
    $stmt = $db->query("SELECT teacher_id, registration_number FROM teachers WHERE registration_number IS NOT NULL AND registration_number != '' AND registration_number NOT LIKE 'TR%'");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($teachers as $teacher) {
        $new_reg = 'TR' . $teacher['registration_number'];
        $update = $db->prepare("UPDATE teachers SET registration_number = ? WHERE teacher_id = ?");
        $update->execute([$new_reg, $teacher['teacher_id']]);
        echo "Teacher ID {$teacher['teacher_id']}: {$teacher['registration_number']} -> $new_reg\n";
    }
    echo "Total teachers updated: " . count($teachers) . "\n";
    
    // Update parent registration numbers with PM prefix
    echo "\nUpdating parents...\n";
    $stmt = $db->query("SELECT parent_id, registration_number FROM parents WHERE registration_number IS NOT NULL AND registration_number != '' AND registration_number NOT LIKE 'PM%'");
    $parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($parents as $parent) {
        $new_reg = 'PM' . $parent['registration_number'];
        $update = $db->prepare("UPDATE parents SET registration_number = ? WHERE parent_id = ?");
        $update->execute([$new_reg, $parent['parent_id']]);
        echo "Parent ID {$parent['parent_id']}: {$parent['registration_number']} -> $new_reg\n";
    }
    echo "Total parents updated: " . count($parents) . "\n";
    
    echo "\nMigration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error updating registration numbers: " . $e->getMessage() . "\n";
    exit(1);
}
?>
