<?php
require_once 'includes/db.php';

echo "Fixing incorrectly formatted registration numbers...\n";

try {
    // Fix students
    echo "\nFixing students...\n";
    $stmt = $db->query("SELECT student_id, registration_number FROM students WHERE registration_number NOT LIKE 'SE%' OR LENGTH(registration_number) != 10");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($students as $student) {
        // Extract numeric part or generate new
        if (preg_match('/\d+/', $student['registration_number'], $matches)) {
            $numeric = $matches[0];
            // Pad to 8 digits
            $numeric = str_pad($numeric, 8, '0', STR_PAD_RIGHT);
            $new_reg = 'SE' . $numeric;
        } else {
            // Generate new number
            $stmt2 = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM students WHERE registration_number LIKE 'SE%'");
            $result = $stmt2->fetch(PDO::FETCH_ASSOC);
            $next_reg = ($result['max_reg'] ?? 9999999) + 1;
            $new_reg = 'SE' . (string)$next_reg;
        }
        
        $update = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
        $update->execute([$new_reg, $student['student_id']]);
        echo "Student ID {$student['student_id']}: {$student['registration_number']} -> $new_reg\n";
    }
    
    // Fix teachers
    echo "\nFixing teachers...\n";
    $stmt = $db->query("SELECT teacher_id, registration_number FROM teachers WHERE registration_number NOT LIKE 'TR%' OR LENGTH(registration_number) != 10");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($teachers as $teacher) {
        if (preg_match('/\d+/', $teacher['registration_number'], $matches)) {
            $numeric = $matches[0];
            $numeric = str_pad($numeric, 8, '0', STR_PAD_RIGHT);
            $new_reg = 'TR' . $numeric;
        } else {
            $stmt2 = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM teachers WHERE registration_number LIKE 'TR%'");
            $result = $stmt2->fetch(PDO::FETCH_ASSOC);
            $next_reg = ($result['max_reg'] ?? 9999999) + 1;
            $new_reg = 'TR' . (string)$next_reg;
        }
        
        $update = $db->prepare("UPDATE teachers SET registration_number = ? WHERE teacher_id = ?");
        $update->execute([$new_reg, $teacher['teacher_id']]);
        echo "Teacher ID {$teacher['teacher_id']}: {$teacher['registration_number']} -> $new_reg\n";
    }
    
    // Fix parents
    echo "\nFixing parents...\n";
    $stmt = $db->query("SELECT parent_id, registration_number FROM parents WHERE registration_number NOT LIKE 'PM%' OR LENGTH(registration_number) != 10");
    $parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($parents as $parent) {
        if (preg_match('/\d+/', $parent['registration_number'], $matches)) {
            $numeric = $matches[0];
            $numeric = str_pad($numeric, 8, '0', STR_PAD_RIGHT);
            $new_reg = 'PM' . $numeric;
        } else {
            $stmt2 = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM parents WHERE registration_number LIKE 'PM%'");
            $result = $stmt2->fetch(PDO::FETCH_ASSOC);
            $next_reg = ($result['max_reg'] ?? 9999999) + 1;
            $new_reg = 'PM' . (string)$next_reg;
        }
        
        $update = $db->prepare("UPDATE parents SET registration_number = ? WHERE parent_id = ?");
        $update->execute([$new_reg, $parent['parent_id']]);
        echo "Parent ID {$parent['parent_id']}: {$parent['registration_number']} -> $new_reg\n";
    }
    
    echo "\nFix completed!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
