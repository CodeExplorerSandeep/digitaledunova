<?php
require_once 'includes/db.php';

echo "Checking user ID 1014...\n";

// Check if user exists
$stmt = $db->prepare("SELECT user_id, fname, lname, user_code, email, phone, role, status FROM users WHERE user_id = ?");
$stmt->execute([1014]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "User found:\n";
    echo "User ID: {$user['user_id']}\n";
    echo "Name: {$user['fname']} {$user['lname']}\n";
    echo "Username: {$user['user_code']}\n";
    echo "Email: {$user['email']}\n";
    echo "Role: {$user['role']}\n";
    echo "Status: {$user['status']}\n";
    
    // Check role-specific record
    if ($user['role'] === 'student') {
        $stmt = $db->prepare("SELECT * FROM students WHERE user_id = ?");
        $stmt->execute([1014]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($student) {
            echo "\nStudent record exists:\n";
            print_r($student);
        } else {
            echo "\nStudent record MISSING!\n";
        }
    } elseif ($user['role'] === 'teacher') {
        $stmt = $db->prepare("SELECT * FROM teachers WHERE user_id = ?");
        $stmt->execute([1014]);
        $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($teacher) {
            echo "\nTeacher record exists:\n";
            print_r($teacher);
        } else {
            echo "\nTeacher record MISSING!\n";
        }
    } elseif ($user['role'] === 'parent') {
        $stmt = $db->prepare("SELECT * FROM parents WHERE user_id = ?");
        $stmt->execute([1014]);
        $parent = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($parent) {
            echo "\nParent record exists:\n";
            print_r($parent);
        } else {
            echo "\nParent record MISSING!\n";
        }
    }
} else {
    echo "User ID 1014 not found in database.\n";
}

// Check all users without role-specific records
echo "\n\nChecking all users without role-specific records...\n";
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

if (count($users_without_records) > 0) {
    echo "Found " . count($users_without_records) . " users without role-specific records:\n";
    foreach ($users_without_records as $u) {
        echo "- User ID {$u['user_id']}: {$u['email']} (Role: {$u['role']})\n";
    }
} else {
    echo "All users have role-specific records.\n";
}
?>
