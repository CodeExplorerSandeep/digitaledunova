<?php
require_once 'includes/auth.php';

// If already logged in, redirect to appropriate dashboard
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    switch ($role) {
        case 'admin':
            header('Location: /digitaledunova/admin/dashboard.php');
            break;
        case 'teacher':
            header('Location: /digitaledunova/teacher/dashboard.php');
            break;
        case 'student':
            header('Location: /digitaledunova/student/dashboard.php');
            break;
        case 'parent':
            header('Location: /digitaledunova/parent/dashboard.php');
            break;
        default:
            header('Location: /digitaledunova/visitor/index.php');
    }
    exit();
}

// Handle login form submission
$error = '';
$success = '';
$admin_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $email = sanitizeInput($_POST['email']);
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            $error = 'Please fill in all fields';
        } elseif (!validateEmail($email)) {
            $error = 'Invalid email format';
        } else {
            $result = login($email, $password);
            if ($result['success']) {
                $role = $_SESSION['role'];
                // Prevent admins from logging in through regular login page
                if ($role === 'admin' || $role === 'subadmin') {
                    // Manually destroy session without redirect
                    session_unset();
                    session_destroy();
                    $admin_error = 'You are an administrator. Please use the <a href="admin_login.php">admin login page</a>.';
                } else {
                    switch ($role) {
                        case 'teacher':
                            header('Location: /digitaledunova/teacher/dashboard.php');
                            break;
                        case 'student':
                            header('Location: /digitaledunova/student/dashboard.php');
                            break;
                        case 'parent':
                            header('Location: /digitaledunova/parent/dashboard.php');
                            break;
                        default:
                            header('Location: /digitaledunova/visitor/index.php');
                    }
                    exit();
                }
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get logo from settings
global $db;
$logo_url = DEFAULT_LOGO;
try {
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'site_logo'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result && !empty($result['setting_value'])) {
        $logo_url = $result['setting_value'];
    }
} catch (PDOException $e) {
    // Use default logo
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DIGITAL EDUNOVA</title>
    <link rel="stylesheet" href="includes/assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <?php if ($logo_url): ?>
                    <a href="index.php"><img src="<?php echo htmlspecialchars($logo_url); ?>" alt="Logo" class="login-logo"></a>
                <?php endif; ?>
                <a href="index.php" style="text-decoration: none; color: inherit;">
                    <h1><span class="brand-digital">DIGITAL</span> <span class="brand-edunova">EDUNOVA</span></h1>
                </a>
                <p>Virtual Classroom Management System</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($admin_error): ?>
                <div class="alert alert-error"><?php echo $admin_error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" required placeholder="Enter your password" style="width: 100%; padding-right: 50px;">
                        <button type="button" id="togglePassword" class="password-toggle-btn">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="login-footer">
                <p>Don't have an account? <a href="visitor/register.php">Register here</a></p>
                <p><a href="index.php">Back to Home</a></p>
            </div>
        </div>
    </div>
    
    <script src="includes/assets/js/theme.js"></script>
    <script>
        // Handle Enter key for form navigation and submission
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const loginForm = document.querySelector('.login-form');
            const togglePassword = document.getElementById('togglePassword');
            
            // Toggle password visibility
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    const icon = togglePassword.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }
            
            if (emailInput && passwordInput) {
                // When Enter is pressed on email field, focus on password field
                emailInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        passwordInput.focus();
                    }
                });
                
                // When Enter is pressed on password field, submit the form
                passwordInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        loginForm.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>
