<?php
require_once 'includes/db.php';

echo "Fixing users without role-specific records...\n";

try {
    // Get users without role-specific records
    $stmt = $db->query("
        SELECT u.user_id, u.fname, u.lname, u.email, u.role
        FROM users u
        LEFT JOIN students s ON u.user_id = s.user_id
        LEFT JOIN teachers t ON u.user_id = t.user_id
        LEFT JOIN parents p ON u.user_id = p.user_id
        WHERE s.user_id IS NULL AND t.user_id IS NULL AND p.user_id IS NULL
        AND u.role IN ('student', 'teacher', 'parent')
    ");
    $users_without_records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Found " . count($users_without_records) . " users without role-specific records.\n\n";
    
    foreach ($users_without_records as $user) {
        echo "Processing User ID {$user['user_id']} ({$user['email']}, Role: {$user['role']})...\n";
        
        if ($user['role'] === 'student') {
            $stmt = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM students WHERE registration_number LIKE 'SE%'");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $next_reg = ($result['max_reg'] ?? 9999999) + 1;
            if ($next_reg < 10000000) {
                $next_reg = 10000000;
            }
            $reg_number = 'SE' . (string)$next_reg;
            
            // Find a course and batch to assign
            $stmt = $db->query("SELECT course_id FROM courses LIMIT 1");
            $course = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($course) {
                $course_id = $course['course_id'];
                $stmt = $db->prepare("SELECT batch_id FROM batches WHERE course_id = ? LIMIT 1");
                $stmt->execute([$course_id]);
                $batch = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($batch) {
                    $batch_id = $batch['batch_id'];
                } else {
                    echo "  Skipped student record (no batches available for course)\n";
                    continue;
                }
            } else {
                echo "  Skipped student record (no courses available)\n";
                continue;
            }
            
            $stmt = $db->prepare("INSERT INTO students (user_id, course_id, batch_id, registration_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user['user_id'], $course_id, $batch_id, $reg_number]);
            echo "  Created student record with registration number: $reg_number (course: $course_id, batch: $batch_id)\n";
            
        } elseif ($user['role'] === 'teacher') {
            $stmt = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM teachers WHERE registration_number LIKE 'TR%'");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $next_reg = ($result['max_reg'] ?? 9999999) + 1;
            if ($next_reg < 10000000) {
                $next_reg = 10000000;
            }
            $reg_number = 'TR' . (string)$next_reg;
            
            $stmt = $db->prepare("INSERT INTO teachers (user_id, course_id, registration_number) VALUES (?, NULL, ?)");
            $stmt->execute([$user['user_id'], $reg_number]);
            echo "  Created teacher record with registration number: $reg_number\n";
            
        } elseif ($user['role'] === 'parent') {
            $stmt = $db->query("SELECT MAX(CAST(SUBSTRING(registration_number, 3) AS UNSIGNED)) as max_reg FROM parents WHERE registration_number LIKE 'PM%'");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $next_reg = ($result['max_reg'] ?? 9999999) + 1;
            if ($next_reg < 10000000) {
                $next_reg = 10000000;
            }
            $reg_number = 'PM' . (string)$next_reg;
            
            // First, find a student to link with or use NULL if possible
            $stmt = $db->query("SELECT student_id FROM students LIMIT 1");
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($student) {
                $student_id = $student['student_id'];
            } else {
                // If no students exist, skip parent record creation
                echo "  Skipped parent record (no students available to link)\n";
                continue;
            }
            
            $stmt = $db->prepare("INSERT INTO parents (user_id, student_id, registration_number) VALUES (?, ?, ?)");
            $stmt->execute([$user['user_id'], $student_id, $reg_number]);
            echo "  Created parent record with registration number: $reg_number (linked to student $student_id)\n";
        }
    }
    
    echo "\nAll users fixed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
