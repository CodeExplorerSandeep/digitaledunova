<?php
require_once 'includes/db.php';

echo "Adding registration_number column to parents table...\n";

try {
    // Add registration_number column
    $sql = "ALTER TABLE parents ADD COLUMN registration_number VARCHAR(8) UNIQUE AFTER relationship";
    $db->exec($sql);
    echo "Column added successfully.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column already exists. Skipping...\n";
    } else {
        echo "Error adding column: " . $e->getMessage() . "\n";
        exit(1);
    }
}

echo "Generating 8-digit registration numbers for existing parents starting from 10000000...\n";

try {
    // Get all parents without registration numbers
    $stmt = $db->query("SELECT parent_id FROM parents WHERE registration_number IS NULL OR registration_number = '' ORDER BY parent_id");
    $parents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Start from 10000000
    $current_number = 10000000;
    
    foreach ($parents as $parent) {
        $stmt = $db->prepare("UPDATE parents SET registration_number = ? WHERE parent_id = ?");
        $stmt->execute([(string)$current_number, $parent['parent_id']]);
        echo "Parent ID {$parent['parent_id']}: Registration number $current_number assigned.\n";
        $current_number++;
    }
    
    echo "\nTotal parents updated: " . count($parents) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error generating registration numbers: " . $e->getMessage() . "\n";
    exit(1);
}
?>
