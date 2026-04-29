<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Database Structure and Data Check ===\n\n";

// Check study_materials table structure
echo "1. Study Materials Table Structure:\n";
try {
    $columns = $db->query("DESCRIBE study_materials")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo "   - {$col['Field']}: {$col['Type']} ({$col['Null']}, {$col['Key']})\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n2. Total Materials Count:\n";
try {
    $count = $db->query("SELECT COUNT(*) as total FROM study_materials")->fetch(PDO::FETCH_ASSOC);
    echo "   Total: {$count['total']}\n";
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n3. Recent Materials Data:\n";
try {
    $materials = $db->query("SELECT * FROM study_materials ORDER BY uploaded_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($materials as $material) {
        echo "   - ID: {$material['material_id']}\n";
        echo "     Teacher ID: {$material['teacher_id']}\n";
        echo "     Batch ID: {$material['batch_id']}\n";
        echo "     Title: {$material['title']}\n";
        echo "     File Path: {$material['file_path']}\n";
        echo "     Status: {$material['status']}\n";
        echo "     Uploaded At: {$material['uploaded_at']}\n";
        echo "\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n4. Check if batches table exists and has data:\n";
try {
    $batch_count = $db->query("SELECT COUNT(*) as total FROM batches")->fetch(PDO::FETCH_ASSOC);
    echo "   Total Batches: {$batch_count['total']}\n";
    
    $batches = $db->query("SELECT batch_id, batch_code, course_id FROM batches LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    echo "   Sample Batches:\n";
    foreach ($batches as $batch) {
        echo "   - Batch ID: {$batch['batch_id']}, Code: {$batch['batch_code']}, Course ID: {$batch['course_id']}\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n5. Check if courses table exists:\n";
try {
    $course_count = $db->query("SELECT COUNT(*) as total FROM courses")->fetch(PDO::FETCH_ASSOC);
    echo "   Total Courses: {$course_count['total']}\n";
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n6. Check if users table exists and has teachers:\n";
try {
    $teacher_count = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'teacher'")->fetch(PDO::FETCH_ASSOC);
    echo "   Total Teachers: {$teacher_count['total']}\n";
    
    $teachers = $db->query("SELECT user_id, fname, lname FROM users WHERE role = 'teacher' LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    echo "   Sample Teachers:\n";
    foreach ($teachers as $teacher) {
        echo "   - User ID: {$teacher['user_id']}, Name: {$teacher['fname']} {$teacher['lname']}\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n=== Check Complete ===\n";
?>
