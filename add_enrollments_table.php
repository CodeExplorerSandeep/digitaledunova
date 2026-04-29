<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Creating Batch Enrollments Table ===\n\n";

try {
    // Create batch_enrollments table
    echo "1. Creating batch_enrollments table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS batch_enrollments (
        enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        batch_id INT NOT NULL,
        enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
        payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
        amount_paid DECIMAL(10,2) DEFAULT 0.00,
        payment_date TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_enrollment_student (student_id),
        INDEX idx_enrollment_batch (batch_id),
        INDEX idx_enrollment_status (status),
        INDEX idx_enrollment_payment (payment_status),
        UNIQUE KEY unique_student_batch (student_id, batch_id)
    )");
    echo "   ✓ batch_enrollments table created\n";
    
    echo "\n✅ Batch enrollments table created successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
?>
