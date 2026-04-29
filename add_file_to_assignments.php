<?php
require_once 'includes/db.php';

echo '<h2>Add File Column to Assignments Table</h2>';

try {
    // Add file_path column to assignments table
    $sql = "ALTER TABLE assignments 
            ADD COLUMN file_path VARCHAR(255) AFTER description,
            ADD COLUMN file_name VARCHAR(255) AFTER file_path";
    
    $db->exec($sql);
    echo '<p style="color: green;">Successfully added file columns to assignments table.</p>';
    
} catch (PDOException $e) {
    echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
}

echo '<p><a href="admin/dashboard.php">Back to Dashboard</a></p>';
?>
