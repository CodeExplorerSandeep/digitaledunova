<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "=== Ensure Student Records with Registration Numbers ===\n\n";

try {
    // Get all student users without student records
    echo "1. Finding student users without student records...\n";
    $stmt = $db->query("SELECT u.user_id, u.fname, u.lname 
                        FROM users u 
                        LEFT JOIN students s ON u.user_id = s.user_id 
                        WHERE u.role = 'student' AND s.student_id IS NULL");
    $students_without_records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "   Found " . count($students_without_records) . " student users without records\n";
    
    if (!empty($students_without_records)) {
        echo "2. Creating student records...\n";
        
        // Get the highest existing registration number
        $max_reg_stmt = $db->query("SELECT registration_number FROM students WHERE registration_number LIKE 'ST-%' ORDER BY registration_number DESC LIMIT 1");
        $max_reg = $max_reg_stmt->fetchColumn();
        $start_seq = 1;
        
        if ($max_reg) {
            // Extract the sequence number from the last registration number
            if (preg_match('/ST-\d{4}-(\d+)/', $max_reg, $matches)) {
                $start_seq = intval($matches[1]) + 1;
            }
        }
        
        $count = 0;
        foreach ($students_without_records as $user) {
            // Generate unique registration number
            $year = date('Y');
            $seq = str_pad($start_seq + $count, 4, '0', STR_PAD_LEFT);
            $registration_number = 'ST-' . $year . '-' . $seq;
            
            $insert_stmt = $db->prepare("INSERT INTO students (user_id, registration_number, enrollment_date, status) VALUES (?, ?, CURDATE(), 'active')");
            $insert_stmt->execute([$user['user_id'], $registration_number]);
            
            echo "   ✓ Created record for {$user['fname']} {$user['lname']} (Reg: $registration_number)\n";
            $count++;
        }
    }
    
    // Update existing students without registration numbers
    echo "\n3. Checking for students without registration numbers...\n";
    $stmt = $db->query("SELECT student_id, user_id FROM students WHERE registration_number IS NULL OR registration_number = ''");
    $students_without_reg = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($students_without_reg)) {
        echo "   Found " . count($students_without_reg) . " students without registration numbers\n";
        
        // Get the highest existing registration number
        $max_reg_stmt = $db->query("SELECT registration_number FROM students WHERE registration_number LIKE 'ST-%' ORDER BY registration_number DESC LIMIT 1");
        $max_reg = $max_reg_stmt->fetchColumn();
        $start_seq = 1;
        
        if ($max_reg) {
            if (preg_match('/ST-\d{4}-(\d+)/', $max_reg, $matches)) {
                $start_seq = intval($matches[1]) + 1;
            }
        }
        
        $count = 0;
        foreach ($students_without_reg as $student) {
            $year = date('Y');
            $seq = str_pad($start_seq + $count, 4, '0', STR_PAD_LEFT);
            $registration_number = 'ST-' . $year . '-' . $seq;
            
            $update_stmt = $db->prepare("UPDATE students SET registration_number = ? WHERE student_id = ?");
            $update_stmt->execute([$registration_number, $student['student_id']]);
            
            echo "   ✓ Updated student ID {$student['student_id']} (Reg: $registration_number)\n";
            $count++;
        }
    } else {
        echo "   All students have registration numbers\n";
    }
    
    echo "\n✅ Student records updated successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
?>
