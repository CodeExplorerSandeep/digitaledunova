<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'digitaledunova');

// Site Configuration
define('SITE_NAME', 'DIGITAL EDUNOVA');
define('SITE_URL', 'http://localhost/digitaledunova');

// File Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 104857600); // 100MB in bytes
define('ALLOWED_FILE_TYPES', ['pdf', 'docx', 'jpg', 'jpeg', 'png']);

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Pagination
define('RECORDS_PER_PAGE', 10);

// Default Logo
define('DEFAULT_LOGO', SITE_URL . '/includes/assets/images/default-logo.svg');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
