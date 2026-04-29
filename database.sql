-- DIGITAL EDUNOVA Database Schema
-- Create Database
CREATE DATABASE IF NOT EXISTS digitaledunova;
USE digitaledunova;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(100) NOT NULL,
    lname VARCHAR(100),
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'subadmin', 'teacher', 'student', 'parent', 'visitor') NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    approved_by INT NULL,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_approval_status (approval_status)
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    class_code VARCHAR(10) UNIQUE,
    description TEXT,
    overview TEXT,
    learning_outcomes TEXT,
    requirements TEXT,
    syllabus TEXT,
    course_image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_course_id (course_id),
    INDEX idx_class_code (class_code)
);

-- Batches Table
CREATE TABLE IF NOT EXISTS batches (
    batch_id INT AUTO_INCREMENT PRIMARY KEY,
    batch_code VARCHAR(50) UNIQUE NOT NULL,
    course_id INT NOT NULL,
    subject_code VARCHAR(10),
    medium ENUM('HM', 'EM', 'BM') DEFAULT 'EM',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    overview TEXT,
    max_students INT DEFAULT 50,
    price DECIMAL(10,2) DEFAULT 0.00,
    discount DECIMAL(10,2) DEFAULT 0.00,
    thumbnail VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    INDEX idx_batch_course (course_id),
    INDEX idx_batch_code (batch_code)
);

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT,
    batch_id INT,
    registration_number VARCHAR(20) UNIQUE,
    enrollment_date DATE DEFAULT CURRENT_DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE SET NULL,
    INDEX idx_student_user (user_id),
    INDEX idx_student_batch (batch_id),
    INDEX idx_student_reg (registration_number)
);

-- Teachers Table
CREATE TABLE IF NOT EXISTS teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT,
    registration_number VARCHAR(20) UNIQUE,
    specialization VARCHAR(200),
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    INDEX idx_teacher_user (user_id),
    INDEX idx_teacher_course (course_id),
    INDEX idx_teacher_reg (registration_number)
);

-- Parents Table
CREATE TABLE IF NOT EXISTS parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    student_id INT,
    registration_number VARCHAR(20) UNIQUE,
    relationship VARCHAR(50) DEFAULT 'Parent',
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL,
    INDEX idx_parent_user (user_id),
    INDEX idx_parent_student (student_id),
    INDEX idx_parent_reg (registration_number)
);

-- Study Materials Table
CREATE TABLE IF NOT EXISTS study_materials (
    material_id INT AUTO_INCREMENT PRIMARY KEY,
    batch_id INT NOT NULL,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(50),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    INDEX idx_material_batch (batch_id)
);

-- Assignments Table
CREATE TABLE IF NOT EXISTS assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,
    batch_id INT NOT NULL,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    due_date DATE NOT NULL,
    max_marks INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    INDEX idx_assignment_batch (batch_id)
);

-- Submissions Table
CREATE TABLE IF NOT EXISTS submissions (
    submission_id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    marks DECIMAL(5,2) DEFAULT NULL,
    feedback TEXT,
    status ENUM('pending', 'submitted', 'evaluated', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (assignment_id) REFERENCES assignments(assignment_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    INDEX idx_submission_assignment (assignment_id),
    INDEX idx_submission_student (student_id)
);

-- Tests Table
CREATE TABLE IF NOT EXISTS tests (
    test_id INT AUTO_INCREMENT PRIMARY KEY,
    batch_id INT NOT NULL,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    test_date DATE NOT NULL,
    max_marks INT DEFAULT 100,
    duration INT DEFAULT 60,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    INDEX idx_test_batch (batch_id)
);

-- Test Results Table
CREATE TABLE IF NOT EXISTS test_results (
    result_id INT AUTO_INCREMENT PRIMARY KEY,
    test_id INT NOT NULL,
    student_id INT NOT NULL,
    marks_obtained DECIMAL(5,2) DEFAULT 0,
    total_marks INT DEFAULT 100,
    remarks TEXT,
    taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (test_id) REFERENCES tests(test_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    INDEX idx_result_test (test_id),
    INDEX idx_result_student (student_id)
);

-- Attendance Table
CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    batch_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') DEFAULT 'present',
    marked_by INT,
    marked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, batch_id, date),
    INDEX idx_attendance_student (student_id),
    INDEX idx_attendance_date (date)
);

-- Payments Table
CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    batch_id INT NOT NULL,
    invoice_number VARCHAR(50) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    coupon_amount DECIMAL(10,2) DEFAULT 0,
    final_amount_paid DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'bank_transfer', 'online', 'upi', 'netbanking', 'coupon') DEFAULT 'cash',
    payment_date DATE NOT NULL,
    transaction_id VARCHAR(100),
    description TEXT,
    status ENUM('pending', 'completed', 'failed', 'paid') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    INDEX idx_payment_student (student_id),
    INDEX idx_payment_batch (batch_id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_invoice_number (invoice_number)
);

-- Invoices Table
CREATE TABLE IF NOT EXISTS invoices (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    payment_id INT NOT NULL,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    gst_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    gst_percentage DECIMAL(5,2) NOT NULL DEFAULT 18.00,
    invoice_date DATE NOT NULL,
    due_date DATE,
    status ENUM('paid', 'pending', 'overdue') DEFAULT 'paid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES payments(payment_id) ON DELETE CASCADE,
    INDEX idx_invoice_student (student_id),
    INDEX idx_invoice_number (invoice_number)
);

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_notification_user (user_id),
    INDEX idx_notification_read (is_read)
);

-- Feedback Table
CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comments TEXT,
    category VARCHAR(50),
    date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_feedback_user (user_id),
    INDEX idx_feedback_date (date)
);

-- Audit Log Table
CREATE TABLE IF NOT EXISTS audit_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_log_user (user_id),
    INDEX idx_log_action (action)
);

-- Settings Table (for logo and other settings)
CREATE TABLE IF NOT EXISTS settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
);

-- Coupons/Gift Cards Table
CREATE TABLE IF NOT EXISTS coupons (
    coupon_id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    type ENUM('coupon', 'gift_card') NOT NULL,
    value DECIMAL(10,2) NOT NULL,
    is_percentage TINYINT(1) DEFAULT 0,
    max_uses INT DEFAULT 1,
    uses_count INT DEFAULT 0,
    status ENUM('active', 'expired', 'used') DEFAULT 'active',
    expiry_date DATE NULL,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_coupon_code (code),
    INDEX idx_coupon_status (status)
);

-- User Wallet Table
CREATE TABLE IF NOT EXISTS user_wallet (
    wallet_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    coupon_id INT NULL,
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (coupon_id) REFERENCES coupons(coupon_id) ON DELETE SET NULL,
    INDEX idx_wallet_user (user_id)
);

-- Batch Enrollments Table
CREATE TABLE IF NOT EXISTS batch_enrollments (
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
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    INDEX idx_enrollment_student (student_id),
    INDEX idx_enrollment_batch (batch_id),
    INDEX idx_enrollment_status (status),
    INDEX idx_enrollment_payment (payment_status),
    UNIQUE KEY unique_student_batch (student_id, batch_id)
);

-- Parent Student Requests Table
CREATE TABLE IF NOT EXISTS parent_student_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    student_id INT NOT NULL,
    batch_id INT NOT NULL,
    notes TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_by INT NULL,
    approved_date TIMESTAMP NULL,
    rejection_reason TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    INDEX idx_request_parent (parent_id),
    INDEX idx_request_student (student_id),
    INDEX idx_request_status (status)
);

-- Parent Student Relationships Table
CREATE TABLE IF NOT EXISTS parent_student_relationships (
    relationship_id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    student_user_id INT NOT NULL,
    batch_id INT NOT NULL,
    approved_by INT NULL,
    approved_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (student_user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    INDEX idx_relationship_parent (parent_id),
    INDEX idx_relationship_student_user (student_user_id),
    INDEX idx_relationship_status (status)
);

-- MCQ Questions Table
CREATE TABLE IF NOT EXISTS mcq_questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    test_id INT NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('single', 'multiple') DEFAULT 'single',
    marks INT DEFAULT 1,
    order_number INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (test_id) REFERENCES tests(test_id) ON DELETE CASCADE,
    INDEX idx_mcq_question_test (test_id)
);

-- MCQ Options Table
CREATE TABLE IF NOT EXISTS mcq_options (
    option_id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text TEXT NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    order_number INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES mcq_questions(question_id) ON DELETE CASCADE,
    INDEX idx_mcq_option_question (question_id)
);

-- MCQ Results Table
CREATE TABLE IF NOT EXISTS mcq_results (
    result_id INT AUTO_INCREMENT PRIMARY KEY,
    test_id INT NOT NULL,
    student_id INT NOT NULL,
    question_id INT NOT NULL,
    selected_option_id INT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    marks_obtained DECIMAL(5,2) DEFAULT 0,
    answered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (test_id) REFERENCES tests(test_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES mcq_questions(question_id) ON DELETE CASCADE,
    FOREIGN KEY (selected_option_id) REFERENCES mcq_options(option_id) ON DELETE SET NULL,
    INDEX idx_mcq_result_test (test_id),
    INDEX idx_mcq_result_student (student_id)
);

-- Teacher Batch Table
CREATE TABLE IF NOT EXISTS teacher_batch (
    teacher_batch_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    batch_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(batch_id) ON DELETE CASCADE,
    INDEX idx_teacher_batch_teacher (teacher_id),
    INDEX idx_teacher_batch_batch (batch_id),
    UNIQUE KEY unique_teacher_batch (teacher_id, batch_id)
);

-- Insert Default Admin User (password: admin123)
INSERT INTO users (fname, lname, email, phone, password, role, status, approval_status) VALUES
('Admin', 'User', 'admin@digitaledunova.com', '1234567890', '$2y$10$dUjYQ8Scg76qlbao6YOzGu3FD.VOOlF06gbCqozubN2UaZV0TJlpu', 'admin', 'active', 'approved');

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_logo', ''),
('site_name', 'DIGITAL EDUNOVA'),
('dark_mode', 'false');

-- Insert Default Courses
INSERT INTO courses (title, class_code, description, syllabus, status) VALUES
('Web Development', 'WD', 'Learn to build modern websites using HTML, CSS, JavaScript, and PHP.', 'HTML5, CSS3, JavaScript, PHP, MySQL, Responsive Design', 'active'),
('Mobile App Development', 'MAD', 'Create mobile applications for Android and iOS using React Native and Flutter.', 'React Native, Flutter, Mobile UI/UX, App Deployment', 'active'),
('Data Science & Analytics', 'DSA', 'Master data analysis, visualization, and machine learning with Python.', 'Python, Pandas, NumPy, Matplotlib, Machine Learning, SQL', 'active'),
('Digital Marketing', 'DM', 'Learn SEO, social media marketing, content marketing, and paid advertising.', 'SEO, Social Media, Content Marketing, Google Ads, Analytics', 'active'),
('Graphic Design', 'GD', 'Create stunning visuals using Adobe Photoshop, Illustrator, and Figma.', 'Photoshop, Illustrator, Figma, Color Theory, Typography', 'active'),
('Cloud Computing', 'CC', 'Understand cloud platforms like AWS, Azure, and Google Cloud.', 'AWS, Azure, GCP, DevOps, Containerization, Serverless', 'active');

-- Insert Default Batches
INSERT INTO batches (course_id, batch_code, subject_code, start_date, end_date, max_students, price, status) VALUES
(1, 'WD-2024-01', 'WD', '2024-01-01', '2024-06-30', 50, 15000.00, 'active'),
(1, 'WD-2024-02', 'WD', '2024-07-01', '2024-12-31', 50, 15000.00, 'active'),
(2, 'MAD-2024-01', 'MAD', '2024-01-01', '2024-06-30', 40, 18000.00, 'active'),
(2, 'MAD-2024-02', 'MAD', '2024-07-01', '2024-12-31', 40, 18000.00, 'active'),
(3, 'DSA-2024-01', 'DSA', '2024-01-01', '2024-06-30', 45, 20000.00, 'active'),
(3, 'DSA-2024-02', 'DSA', '2024-07-01', '2024-12-31', 45, 20000.00, 'active'),
(4, 'DM-2024-01', 'DM', '2024-01-01', '2024-06-30', 60, 12000.00, 'active'),
(4, 'DM-2024-02', 'DM', '2024-07-01', '2024-12-31', 60, 12000.00, 'active'),
(5, 'GD-2024-01', 'GD', '2024-01-01', '2024-06-30', 35, 10000.00, 'active'),
(5, 'GD-2024-02', 'GD', '2024-07-01', '2024-12-31', 35, 10000.00, 'active'),
(6, 'CC-2024-01', 'CC', '2024-01-01', '2024-06-30', 45, 25000.00, 'active'),
(6, 'CC-2024-02', 'CC', '2024-07-01', '2024-12-31', 45, 25000.00, 'active');

-- End of Database Schema
