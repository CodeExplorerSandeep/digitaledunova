<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "Debug: Checking study_materials table and data...\n";

// Get teacher info
$teacher_id = $db->prepare("SELECT teacher_id FROM teachers WHERE user_id = ?");
$teacher_id->execute([$_SESSION['user_id']]);
$teacher_data = $teacher_id->fetch(PDO::FETCH_ASSOC);
$teacher_id = $teacher_data['teacher_id'] ?? 0;

echo "Teacher ID: $teacher_id\n";

// Check if study_materials table exists and has data
try {
    $count = $db->query("SELECT COUNT(*) as total FROM study_materials")->fetch(PDO::FETCH_ASSOC);
    echo "Total materials in database: " . $count['total'] . "\n";
    
    // Show recent materials
    $recent = $db->query("SELECT * FROM study_materials ORDER BY uploaded_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    echo "Recent materials:\n";
    foreach ($recent as $material) {
        echo "- ID: {$material['material_id']}, Teacher ID: {$material['teacher_id']}, Batch ID: {$material['batch_id']}, Title: {$material['title']}, Status: {$material['status']}\n";
    }
    
    // Check materials uploaded by this teacher
    $teacher_materials = $db->prepare("SELECT * FROM study_materials WHERE teacher_id = ?");
    $teacher_materials->execute([$teacher_id]);
    $teacher_materials = $teacher_materials->fetchAll(PDO::FETCH_ASSOC);
    echo "Materials uploaded by this teacher: " . count($teacher_materials) . "\n";
    
    // Check teacher_batch assignments
    $teacher_batches = $db->prepare("SELECT * FROM teacher_batch WHERE teacher_id = ?");
    $teacher_batches->execute([$teacher_id]);
    $teacher_batches = $teacher_batches->fetchAll(PDO::FETCH_ASSOC);
    echo "Teacher batch assignments: " . count($teacher_batches) . "\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nDone.\n";
?>
