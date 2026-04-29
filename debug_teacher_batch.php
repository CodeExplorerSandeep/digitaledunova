<?php
require_once 'includes/db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

$user_id = $_SESSION['user_id'];

echo "<h2>Debug: Teacher Batch Assignments</h2>";

// Get teacher info
$teacher_check = $db->prepare("SELECT teacher_id FROM teachers WHERE user_id = ?");
$teacher_check->execute([$user_id]);
$teacher = $teacher_check->fetch(PDO::FETCH_ASSOC);

if (!$teacher) {
    die("Teacher record not found. Please run check_fix_teacher.php first");
}

$teacher_id = $teacher['teacher_id'];
echo "<p><strong>Your Teacher ID:</strong> $teacher_id</p>";
echo "<p><strong>Your User ID:</strong> $user_id</p>";

// Check teacher_batch table for this teacher_id
echo "<h3>Assignments in teacher_batch table for Teacher ID: $teacher_id</h3>";
$assignments = $db->prepare("SELECT tb.*, b.batch_code, c.title as course_title 
                              FROM teacher_batch tb 
                              LEFT JOIN batches b ON tb.batch_id = b.batch_id
                              LEFT JOIN courses c ON b.course_id = c.course_id
                              WHERE tb.teacher_id = ?");
$assignments->execute([$teacher_id]);
$assignments = $assignments->fetchAll(PDO::FETCH_ASSOC);

if (empty($assignments)) {
    echo "<p><strong>No assignments found in teacher_batch table.</strong></p>";
    echo "<p>This means you have not been assigned to any batches yet.</p>";
} else {
    echo "<p><strong>Found " . count($assignments) . " assignment(s):</strong></p>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Teacher ID</th><th>Batch ID</th><th>Batch Code</th><th>Course</th><th>Assigned At</th></tr>";
    foreach ($assignments as $a) {
        echo "<tr>";
        echo "<td>" . $a['id'] . "</td>";
        echo "<td>" . $a['teacher_id'] . "</td>";
        echo "<td>" . $a['batch_id'] . "</td>";
        echo "<td>" . ($a['batch_code'] ?? 'N/A') . "</td>";
        echo "<td>" . ($a['course_title'] ?? 'N/A') . "</td>";
        echo "<td>" . $a['assigned_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Show all entries in teacher_batch table
echo "<h3>All entries in teacher_batch table:</h3>";
$all = $db->query("SELECT tb.*, u.fname, u.lname 
                    FROM teacher_batch tb 
                    JOIN teachers t ON tb.teacher_id = t.teacher_id
                    JOIN users u ON t.user_id = u.user_id")->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Teacher ID</th><th>Teacher Name</th><th>Batch ID</th><th>Assigned At</th></tr>";
foreach ($all as $a) {
    echo "<tr>";
    echo "<td>" . $a['id'] . "</td>";
    echo "<td>" . $a['teacher_id'] . "</td>";
    echo "<td>" . htmlspecialchars($a['fname'] . ' ' . $a['lname']) . "</td>";
    echo "<td>" . $a['batch_id'] . "</td>";
    echo "<td>" . $a['assigned_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
