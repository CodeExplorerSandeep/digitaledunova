<?php
require_once 'includes/db.php';

echo '<h2>Add Profile Picture Column to Users Table</h2>';

try {
    // Add profile_picture column to users table
    $sql = "ALTER TABLE users 
            ADD COLUMN profile_picture VARCHAR(255) NULL AFTER approval_status";
    
    $db->exec($sql);
    echo '<p style="color: green;">Successfully added profile_picture column to users table.</p>';
    
    // Create uploads/profiles directory if it doesn't exist
    $uploadDir = 'uploads/profiles';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
        echo '<p style="color: green;">Created uploads/profiles directory.</p>';
    } else {
        echo '<p style="color: blue;">uploads/profiles directory already exists.</p>';
    }
    
} catch (PDOException $e) {
    echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
}

echo '<p><a href="admin/dashboard.php">Back to Dashboard</a></p>';
?>
