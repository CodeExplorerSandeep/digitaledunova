<?php
require_once 'includes/db.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

$user_id = $_SESSION['user_id'];

echo "<h2>Checking Teacher Account for User ID: $user_id</h2>";

// Check if user exists
$user_check = $db->prepare("SELECT user_id, role FROM users WHERE user_id = ?");
$user_check->execute([$user_id]);
$user = $user_check->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found");
}

echo "<p>User Role: " . htmlspecialchars($user['role']) . "</p>";

if ($user['role'] !== 'teacher') {
    die("User is not a teacher");
}

// Check if teacher record exists
$teacher_check = $db->prepare("SELECT teacher_id, course_id FROM teachers WHERE user_id = ?");
$teacher_check->execute([$user_id]);
$teacher = $teacher_check->fetch(PDO::FETCH_ASSOC);

if ($teacher) {
    echo "<p>Teacher record exists. Teacher ID: " . $teacher['teacher_id'] . "</p>";
    if ($teacher['course_id']) {
        echo "<p>Course ID: " . $teacher['course_id'] . "</p>";
    } else {
        echo "<p>No course assigned to teacher</p>";
    }
} else {
    echo "<p><strong>Teacher record NOT found. Creating teacher record...</strong></p>";
    
    try {
        // Check if course_id is required or nullable
        $course_check = $db->query("DESCRIBE teachers")->fetchAll(PDO::FETCH_ASSOC);
        $course_nullable = false;
        foreach ($course_check as $column) {
            if ($column['Field'] === 'course_id' && $column['Null'] === 'YES') {
                $course_nullable = true;
                break;
            }
        }
        
        if ($course_nullable) {
            // Course ID is nullable, insert without course
            $stmt = $db->prepare("INSERT INTO teachers (user_id) VALUES (?)");
            $stmt->execute([$user_id]);
            $new_teacher_id = $db->lastInsertId();
            echo "<p><strong>Teacher record created successfully without course. Teacher ID: $new_teacher_id</strong></p>";
        } else {
            // Course ID is required, we need to make it nullable first
            echo "<p><strong>Course ID is required in teachers table. Making it nullable...</strong></p>";
            try {
                $db->exec("ALTER TABLE teachers MODIFY COLUMN course_id INT NULL");
                echo "<p><strong>Course ID column made nullable.</strong></p>";
                
                // Now insert teacher without course
                $stmt = $db->prepare("INSERT INTO teachers (user_id) VALUES (?)");
                $stmt->execute([$user_id]);
                $new_teacher_id = $db->lastInsertId();
                echo "<p><strong>Teacher record created successfully. Teacher ID: $new_teacher_id</strong></p>";
            } catch (PDOException $e) {
                echo "<p>Error making course_id nullable: " . $e->getMessage() . "</p>";
                echo "<p>Please run this SQL manually: ALTER TABLE teachers MODIFY COLUMN course_id INT NULL;</p>";
            }
        }
        echo "<p><strong>Please refresh the page to continue.</strong></p>";
    } catch (PDOException $e) {
        echo "<p>Error creating teacher record: " . $e->getMessage() . "</p>";
    }
}

// Show all teachers
echo "<h3>All Teachers in Database:</h3>";
$all_teachers = $db->query("SELECT t.teacher_id, t.user_id, t.course_id, u.fname, u.lname, u.email 
                            FROM teachers t 
                            JOIN users u ON t.user_id = u.user_id")->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'><th>Teacher ID</th><th>User ID</th><th>Name</th><th>Email</th><th>Course ID</th></tr>";
foreach ($all_teachers as $t) {
    echo "<tr>";
    echo "<td>" . $t['teacher_id'] . "</td>";
    echo "<td>" . $t['user_id'] . "</td>";
    echo "<td>" . htmlspecialchars($t['fname'] . ' ' . $t['lname']) . "</td>";
    echo "<td>" . htmlspecialchars($t['email']) . "</td>";
    echo "<td>" . ($t['course_id'] ?: 'None') . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
