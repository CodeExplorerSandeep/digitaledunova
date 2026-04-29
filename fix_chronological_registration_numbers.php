<?php
require_once 'includes/db.php';

echo "Fixing registration numbers to follow strict chronological order...\n";

try {
    // Fix students
    echo "\n--- Students ---\n";
    $stmt = $db->query("SELECT student_id, registration_number FROM students ORDER BY student_id");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $next_num = 10000000;
    foreach ($students as $student) {
        $new_reg = 'SE' . (string)$next_num;
        if ($student['registration_number'] !== $new_reg) {
            $update = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
            $update->execute([$new_reg, $student['student_id']]);
            echo "Student ID {$student['student_id']}: {$student['registration_number']} -> $new_reg\n";
        } else {
            echo "Student ID {$student['student_id']}: $new_reg (already correct)\n";
        }
        $next_num++;
    }
    
    // Fix teachers
    echo "\n--- Teachers ---\n";
    $stmt = $db->query("SELECT teacher_id, registration_number FROM teachers ORDER BY teacher_id");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $next_num = 10000000;
    foreach ($teachers as $teacher) {
        $new_reg = 'TR' . (string)$next_num;
        if ($teacher['registration_number'] !== $new_reg) {
            $update = $db->prepare("UPDATE teachers SET registration_number = ? WHERE teacher_id = ?");
            $update->execute([$new_reg, $teacher['teacher_id']]);
            echo "Teacher ID {$teacher['teacher_id']}: {$teacher['registration_number']} -> $new_reg\n";
        } else {
            echo "Teacher ID {$teacher['teacher_id']}: $new_reg (already correct)\n";
        }
        $next_num++;
    }
    
    // Fix parents
    echo "\n--- Parents ---\n";
    $stmt = $db->query("SELECT parent_id, registration_number FROM parents ORDER BY parent_id");
    $parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $next_num = 10000000;
    foreach ($parents as $parent) {
        $new_reg = 'PM' . (string)$next_num;
        if ($parent['registration_number'] !== $new_reg) {
            $update = $db->prepare("UPDATE parents SET registration_number = ? WHERE parent_id = ?");
            $update->execute([$new_reg, $parent['parent_id']]);
            echo "Parent ID {$parent['parent_id']}: {$parent['registration_number']} -> $new_reg\n";
        } else {
            echo "Parent ID {$parent['parent_id']}: $new_reg (already correct)\n";
        }
        $next_num++;
    }
    
    echo "\nAll registration numbers updated to follow strict chronological order!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
