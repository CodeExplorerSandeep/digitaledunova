<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Teachers Table Check ===\n\n";

// Check teachers table structure
echo "1. Teachers Table Structure:\n";
try {
    $columns = $db->query("DESCRIBE teachers")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo "   - {$col['Field']}: {$col['Type']} ({$col['Null']}, {$col['Key']})\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n2. Teachers Table Data:\n";
try {
    $teachers = $db->query("SELECT * FROM teachers LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($teachers as $teacher) {
        echo "   - Teacher ID: {$teacher['teacher_id']}, User ID: {$teacher['user_id']}, Course ID: {$teacher['course_id']}\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n3. Check if teacher_id 13 exists:\n";
try {
    $teacher_13 = $db->prepare("SELECT * FROM teachers WHERE teacher_id = ?");
    $teacher_13->execute([13]);
    $result = $teacher_13->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        echo "   Found teacher_id 13: User ID = {$result['user_id']}\n";
    } else {
        echo "   Teacher ID 13 not found in teachers table\n";
    }
} catch (PDOException $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n=== Check Complete ===\n";
?>
