<?php
require_once 'includes/db.php';

echo "Updating feedback table to allow NULL user_id for public feedback...\n";

try {
    // Drop foreign key constraint
    $db->query("ALTER TABLE feedback DROP FOREIGN KEY feedback_ibfk_1");
    echo "Dropped foreign key constraint...\n";
    
    // Modify user_id to allow NULL
    $db->query("ALTER TABLE feedback MODIFY user_id INT NULL");
    echo "Modified user_id column to allow NULL...\n";
    
    // Re-add foreign key constraint with ON DELETE SET NULL
    $db->query("ALTER TABLE feedback ADD FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL");
    echo "Re-added foreign key constraint with ON DELETE SET NULL...\n";
    
    echo "SUCCESS: Feedback table updated successfully!\n";
    echo "Public feedback and public feedback reports should now work.\n";
    
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "You may need to run this manually in phpMyAdmin or MySQL:\n";
    echo "ALTER TABLE feedback DROP FOREIGN KEY feedback_ibfk_1;\n";
    echo "ALTER TABLE feedback MODIFY user_id INT NULL;\n";
    echo "ALTER TABLE feedback ADD FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL;\n";
}
?>
