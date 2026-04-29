<?php
require_once 'includes/db.php';

// Add description column to batches table
$sql = "ALTER TABLE batches ADD COLUMN description TEXT AFTER end_date";

try {
    $db->exec($sql);
    echo "description column added to batches table successfully.<br>";
    
    // Display updated table structure
    echo "<h3>batches table structure:</h3>";
    $result = $db->query("DESCRIBE batches");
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
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "description column already exists in batches table.<br>";
    } else {
        echo "Error adding description column: " . $e->getMessage();
    }
}
?>
