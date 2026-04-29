<?php
require_once 'includes/db.php';

echo "Updating enrollment numbers to start from 10000000...\n";

try {
    // Get all students ordered by student_id
    $stmt = $db->query("SELECT student_id FROM students WHERE status != 'deleted' ORDER BY student_id");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $current_number = 10000000;
    
    foreach ($students as $student) {
        $stmt = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
        $stmt->execute([(string)$current_number, $student['student_id']]);
        echo "Student ID {$student['student_id']}: Enrollment number $current_number assigned.\n";
        $current_number++;
    }
    
    echo "\nTotal students updated: " . count($students) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error updating enrollment numbers: " . $e->getMessage() . "\n";
    exit(1);
}
?>
