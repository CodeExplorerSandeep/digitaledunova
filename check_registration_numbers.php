<?php
require_once 'includes/db.php';

echo "Checking registration numbers in database...\n\n";

echo "STUDENTS:\n";
$stmt = $db->query("SELECT student_id, registration_number FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($students as $student) {
    echo "ID {$student['student_id']}: {$student['registration_number']}\n";
}

echo "\nTEACHERS:\n";
$stmt = $db->query("SELECT teacher_id, registration_number FROM teachers");
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($teachers as $teacher) {
    echo "ID {$teacher['teacher_id']}: {$teacher['registration_number']}\n";
}

echo "\nPARENTS:\n";
$stmt = $db->query("SELECT parent_id, registration_number FROM parents");
$parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($parents as $parent) {
    echo "ID {$parent['parent_id']}: {$parent['registration_number']}\n";
}
?>
