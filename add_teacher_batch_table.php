<?php
require_once 'includes/db.php';

// Create teacher_batch table for many-to-many relationship
$sql = "CREATE TABLE IF NOT EXISTS teacher_batch (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    batch_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    assigned_by INT,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(user_id) ON DELETE SET NULL,
    UNIQUE KEY unique_teacher_batch (teacher_id, batch_id),
    INDEX idx_teacher (teacher_id),
    INDEX idx_batch (batch_id)
)";

try {
    $db->exec($sql);
    echo "teacher_batch table created successfully or already exists.<br>";
    
    // Display current table structure
    echo "<h3>teacher_batch table structure:</h3>";
    $result = $db->query("DESCRIBE teacher_batch");
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "Error creating teacher_batch table: " . $e->getMessage();
}
?>
