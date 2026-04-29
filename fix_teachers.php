<?php
require_once 'includes/db.php';

echo '<h2>Fix Missing Teachers Table Entries</h2>';

// Find all users with role='teacher' but no entry in teachers table
$query = "SELECT u.user_id, u.fname, u.lname, u.email 
          FROM users u 
          LEFT JOIN teachers t ON u.user_id = t.user_id 
          WHERE u.role = 'teacher' AND t.teacher_id IS NULL";

$missing_teachers = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

if (empty($missing_teachers)) {
    echo '<p style="color: green;">All teachers have entries in the teachers table.</p>';
} else {
    echo '<p>Found ' . count($missing_teachers) . ' teachers missing from teachers table:</p>';
    echo '<ul>';
    foreach ($missing_teachers as $teacher) {
        echo '<li>' . htmlspecialchars($teacher['fname'] . ' ' . $teacher['lname']) . ' (' . htmlspecialchars($teacher['email']) . ')</li>';
    }
    echo '</ul>';
    
    // Fix by inserting missing entries
    $fixed_count = 0;
    foreach ($missing_teachers as $teacher) {
        try {
            $stmt = $db->prepare("INSERT INTO teachers (user_id) VALUES (?)");
            $stmt->execute([$teacher['user_id']]);
            $fixed_count++;
        } catch (PDOException $e) {
            echo '<p style="color: red;">Error fixing teacher ' . htmlspecialchars($teacher['email']) . ': ' . $e->getMessage() . '</p>';
        }
    }
    
    echo '<p style="color: green;">Successfully fixed ' . $fixed_count . ' teachers.</p>';
}

echo '<p><a href="teacher/batches.php">Back to Teacher Batches</a></p>';
?>
