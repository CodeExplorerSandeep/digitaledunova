<?php
require_once 'includes/db.php';

echo "Starting migration for Course & Batch Management System...\n\n";

try {
    // 1. Add class_code to courses table
    echo "1. Adding class_code to courses table...\n";
    $db->exec("ALTER TABLE courses ADD COLUMN class_code VARCHAR(10) UNIQUE AFTER title");
    echo "   - class_code column added\n";
} catch (PDOException $e) {
    echo "   - class_code column may already exist: " . $e->getMessage() . "\n";
}

try {
    // 2. Add subject_code, medium to batches table
    echo "2. Adding subject_code and medium to batches table...\n";
    $db->exec("ALTER TABLE batches ADD COLUMN subject_code VARCHAR(10) AFTER batch_code");
    $db->exec("ALTER TABLE batches ADD COLUMN medium ENUM('HM', 'EM', 'BM') DEFAULT 'EM' AFTER subject_code");
    $db->exec("ALTER TABLE batches ADD COLUMN overview TEXT AFTER medium COMMENT 'Brief overview of the batch'");
    echo "   - subject_code column added\n";
    echo "   - medium column added\n";
    echo "   - overview column added\n";
} catch (PDOException $e) {
    echo "   - Columns may already exist: " . $e->getMessage() . "\n";
}

// Add overview/details to courses table
try {
    echo "Adding overview/details to courses table...\n";
    $db->exec("ALTER TABLE courses ADD COLUMN overview TEXT AFTER description");
    $db->exec("ALTER TABLE courses ADD COLUMN learning_outcomes TEXT AFTER overview");
    $db->exec("ALTER TABLE courses ADD COLUMN requirements TEXT AFTER learning_outcomes");
    echo "   - overview column added to courses\n";
    echo "   - learning_outcomes column added to courses\n";
    echo "   - requirements column added to courses\n";
} catch (PDOException $e) {
    echo "   - Columns may already exist: " . $e->getMessage() . "\n";
}

// 3. Create subjects table
try {
    echo "3. Creating subjects table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS subjects (
        subject_id INT AUTO_INCREMENT PRIMARY KEY,
        subject_code VARCHAR(10) UNIQUE NOT NULL,
        subject_name VARCHAR(100) NOT NULL,
        class_relevance TEXT COMMENT 'Comma-separated class codes where this subject is applicable',
        description TEXT,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "   - subjects table created\n";
} catch (PDOException $e) {
    echo "   - subjects table may already exist: " . $e->getMessage() . "\n";
}

// Add class_relevance column if subjects table exists
try {
    $db->exec("ALTER TABLE subjects ADD COLUMN class_relevance TEXT COMMENT 'Comma-separated class codes where this subject is applicable'");
    echo "   - class_relevance column added to subjects table\n";
} catch (PDOException $e) {
    echo "   - class_relevance column may already exist\n";
}

// 4. Create batch_enrollments table for batch purchases
try {
    echo "4. Creating batch_enrollments table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS batch_enrollments (
        enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        batch_id INT NOT NULL,
        enrollment_date DATE DEFAULT CURRENT_DATE,
        purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        amount_paid DECIMAL(10,2) DEFAULT 0.00,
        payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
        payment_id INT NULL,
        status ENUM('active', 'inactive', 'expired') DEFAULT 'active',
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
        FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
        FOREIGN KEY (payment_id) REFERENCES payments(payment_id) ON DELETE SET NULL,
        UNIQUE KEY unique_student_batch (student_id, batch_id),
        INDEX idx_enrollment_student (student_id),
        INDEX idx_enrollment_batch (batch_id)
    )");
    echo "   - batch_enrollments table created\n";
} catch (PDOException $e) {
    echo "   - batch_enrollments table may already exist: " . $e->getMessage() . "\n";
}

// 5. Create batch_teachers table for multiple teachers per batch
try {
    echo "5. Creating batch_teachers table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS batch_teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        batch_id INT NOT NULL,
        teacher_id INT NOT NULL,
        assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
        FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
        UNIQUE KEY unique_batch_teacher (batch_id, teacher_id),
        INDEX idx_batch_teacher_batch (batch_id),
        INDEX idx_batch_teacher_teacher (teacher_id)
    )");
    echo "   - batch_teachers table created\n";
} catch (PDOException $e) {
    echo "   - batch_teachers table may already exist: " . $e->getMessage() . "\n";
}

// 6. Insert default subjects with class relevance
echo "6. Inserting default subjects with class relevance...\n";
$default_subjects = [
    // Nursery/LKG/UKG subjects
    ['PRE', 'Pre-Primary (Rhymes, Art, Basic Math)', 'Nursery,LKG,UKG'],
    ['ENG', 'English Language', 'Nursery,LKG,UKG,C01,C02,C03,C04,C05'],
    ['HIN', 'Hindi Language', 'Nursery,LKG,UKG,C01,C02,C03,C04,C05'],
    ['MAT', 'Mathematics', 'Nursery,LKG,UKG,C01,C02,C03,C04,C05,C06,C07,C08,C09,C10,C11,C12'],
    ['EVS', 'Environmental Studies', 'Nursery,LKG,UKG,C01,C02,C03,C04,C05'],
    ['ART', 'Art & Craft', 'Nursery,LKG,UKG,C01,C02,C03,C04,C05'],
    
    // Classes 1-5 subjects
    ['SCI', 'General Science', 'C01,C02,C03,C04,C05'],
    ['SOC', 'Social Studies', 'C01,C02,C03,C04,C05'],
    ['GK', 'General Knowledge', 'C01,C02,C03,C04,C05'],
    ['COM', 'Computer Basics', 'C01,C02,C03,C04,C05'],
    
    // Classes 6-8 subjects
    ['PHY', 'Physics', 'C06,C07,C08,C09,C10,C11,C12'],
    ['CHE', 'Chemistry', 'C06,C07,C08,C09,C10,C11,C12'],
    ['BIO', 'Biology', 'C06,C07,C08,C09,C10,C11,C12'],
    ['HIS', 'History', 'C06,C07,C08,C09,C10'],
    ['GEO', 'Geography', 'C06,C07,C08,C09,C10'],
    ['CIV', 'Civics', 'C06,C07,C08,C09,C10'],
    
    // Classes 9-10 subjects
    ['PCM', 'Physics, Chemistry, Mathematics', 'C09,C10,C11,C12'],
    ['PCB', 'Physics, Chemistry, Biology', 'C09,C10,C11,C12'],
    ['MSE', 'Mathematics, Science, English', 'C06,C07,C08'],
    ['ALL', 'All Subjects', 'Nursery,LKG,UKG,C01,C02,C03,C04,C05,C06,C07,C08,C09,C10,C11,C12'],
    
    // Classes 11-12 (Streams)
    ['MAT', 'Mathematics (Advanced)', 'C11,C12'],
    ['ACC', 'Accountancy', 'C11,C12'],
    ['ECO', 'Economics', 'C11,C12'],
    ['BST', 'Business Studies', 'C11,C12'],
    ['IPS', 'Political Science', 'C11,C12'],
    ['PSY', 'Psychology', 'C11,C12'],
    ['SOC', 'Sociology', 'C11,C12'],
];

foreach ($default_subjects as $subject) {
    try {
        $stmt = $db->prepare("INSERT IGNORE INTO subjects (subject_code, subject_name, class_relevance) VALUES (?, ?, ?)");
        $stmt->execute([$subject[0], $subject[1], $subject[2]]);
    } catch (PDOException $e) {
        // Ignore duplicates
    }
}
echo "   - Default subjects inserted\n";

// 7. Insert default courses with class codes
echo "7. Inserting default courses with class codes...\n";
$default_courses = [
    ['Nursery', 'CNR', 'Nursery class for children aged 2-4 years'],
    ['LKG', 'CLK', 'Lower Kindergarten for children aged 3-5 years'],
    ['UKG', 'CUK', 'Upper Kindergarten for children aged 4-6 years']
];

for ($i = 1; $i <= 12; $i++) {
    $class_name = 'Class ' . $i;
    $class_code = 'C' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $default_courses[] = [$class_name, $class_code, $class_name . ' for students'];
}

foreach ($default_courses as $course) {
    try {
        $stmt = $db->prepare("INSERT IGNORE INTO courses (title, class_code, description, status) VALUES (?, ?, ?, 'active')");
        $stmt->execute([$course[0], $course[1], $course[2]]);
    } catch (PDOException $e) {
        // Ignore duplicates
    }
}
echo "   - Default courses inserted\n";

echo "\nMigration completed successfully!\n";
echo "Summary:\n";
echo "- Added class_code to courses table\n";
echo "- Added subject_code and medium to batches table\n";
echo "- Created subjects table\n";
echo "- Created batch_enrollments table\n";
echo "- Created batch_teachers table\n";
echo "- Inserted default subjects\n";
echo "- Inserted default courses with class codes\n";
?>
