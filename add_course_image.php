<?php
require_once 'includes/db.php';

try {
    // Add course_image column to courses table
    $db->query("ALTER TABLE courses ADD COLUMN course_image VARCHAR(255) DEFAULT NULL AFTER requirements");
    echo "Success: course_image column added to courses table\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Info: course_image column already exists\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
