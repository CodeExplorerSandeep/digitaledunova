<?php
require_once 'includes/db.php';

echo "Updating all registration numbers...\n";

try {
    // Update students without registration numbers
    echo "\nUpdating students without registration numbers...\n";
    $stmt = $db->query("SELECT student_id FROM students WHERE registration_number IS NULL OR registration_number = ''");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($students) > 0) {
        $stmt2 = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM students WHERE registration_number LIKE 'SE%'");
        $result = $stmt2->fetch(PDO::FETCH_ASSOC);
        $next_reg = ($result['max_reg'] ?? 9999999) + 1;
        
        foreach ($students as $student) {
            $new_reg = 'SE' . (string)$next_reg;
            $update = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
            $update->execute([$new_reg, $student['student_id']]);
            echo "Student ID {$student['student_id']}: $new_reg\n";
            $next_reg++;
        }
    } else {
        echo "All students have registration numbers.\n";
    }
    
    // Update teachers without registration numbers
    echo "\nUpdating teachers without registration numbers...\n";
    $stmt = $db->query("SELECT teacher_id FROM teachers WHERE registration_number IS NULL OR registration_number = ''");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($teachers) > 0) {
        $stmt2 = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM teachers WHERE registration_number LIKE 'TR%'");
        $result = $stmt2->fetch(PDO::FETCH_ASSOC);
        $next_reg = ($result['max_reg'] ?? 9999999) + 1;
        
        foreach ($teachers as $teacher) {
            $new_reg = 'TR' . (string)$next_reg;
            $update = $db->prepare("UPDATE teachers SET registration_number = ? WHERE teacher_id = ?");
            $update->execute([$new_reg, $teacher['teacher_id']]);
            echo "Teacher ID {$teacher['teacher_id']}: $new_reg\n";
            $next_reg++;
        }
    } else {
        echo "All teachers have registration numbers.\n";
    }
    
    // Update parents without registration numbers
    echo "\nUpdating parents without registration numbers...\n";
    $stmt = $db->query("SELECT parent_id FROM parents WHERE registration_number IS NULL OR registration_number = ''");
    $parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($parents) > 0) {
        $stmt2 = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM parents WHERE registration_number LIKE 'PM%'");
        $result = $stmt2->fetch(PDO::FETCH_ASSOC);
        $next_reg = ($result['max_reg'] ?? 9999999) + 1;
        
        foreach ($parents as $parent) {
            $new_reg = 'PM' . (string)$next_reg;
            $update = $db->prepare("UPDATE parents SET registration_number = ? WHERE parent_id = ?");
            $update->execute([$new_reg, $parent['parent_id']]);
            echo "Parent ID {$parent['parent_id']}: $new_reg\n";
            $next_reg++;
        }
    } else {
        echo "All parents have registration numbers.\n";
    }
    
    echo "\nAll registration numbers updated successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
