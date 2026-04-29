<?php
require_once 'includes/db.php';

echo "<h2>Fix Missing Students Table Entries</h2>";

// Find users with role='student' who don't have a students table entry
$stmt = $db->query("
    SELECT u.user_id, u.fname, u.lname, u.email
    FROM users u
    LEFT JOIN students s ON u.user_id = s.user_id
    WHERE u.role = 'student' AND s.student_id IS NULL
");

$missing_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($missing_students)) {
    echo "<p>No missing student entries found. All students are properly linked.</p>";
} else {
    echo "<p>Found " . count($missing_students) . " students missing from students table:</p>";
    echo "<ul>";
    
    // Get default course and batch
    $default_course = $db->query("SELECT course_id FROM courses LIMIT 1")->fetchColumn();
    $default_batch = $db->query("SELECT batch_id FROM batches LIMIT 1")->fetchColumn();
    
    if (!$default_course || !$default_batch) {
        echo "<p style='color: red;'>Error: No courses or batches found in database. Please create courses and batches first.</p>";
        exit;
    }
    
    $fixed = 0;
    foreach ($missing_students as $student) {
        echo "<li>" . htmlspecialchars($student['fname'] . ' ' . $student['lname']) . " (" . htmlspecialchars($student['email']) . ")</li>";
        
        // Insert into students table
        try {
            $insert = $db->prepare("INSERT INTO students (user_id, course_id, batch_id) VALUES (?, ?, ?)");
            $insert->execute([$student['user_id'], $default_course, $default_batch]);
            $fixed++;
        } catch (PDOException $e) {
            echo "<p style='color: red;'>Failed to insert student " . htmlspecialchars($student['email']) . ": " . $e->getMessage() . "</p>";
        }
    }
    
    echo "</ul>";
    echo "<p style='color: green;'>Successfully fixed $fixed students.</p>";
}

echo "<p><a href='admin/users.php'>Back to Manage Users</a></p>";
