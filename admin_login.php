<?php
require_once 'includes/auth.php';

// If already logged in, redirect to appropriate dashboard
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    switch ($role) {
        case 'admin':
            header('Location: /digitaledunova/admin/dashboard.php');
            break;
        case 'subadmin':
            header('Location: /digitaledunova/admin/dashboard.php');
            break;
        default:
            header('Location: /digitaledunova/index.php');
    }
    exit();
}

// Handle login form submission
$error = '';
$success = '';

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
                if ($role === 'admin' || $role === 'subadmin') {
                    header('Location: /digitaledunova/admin/dashboard.php');
                } else {
                    $error = 'This login is for administrators only. Please use the regular login page.';
                    logout();
                }
                exit();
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
    <title>Admin Login - DIGITAL EDUNOVA</title>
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
                <p>Administrator Login</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter admin email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                </div>
                
                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary btn-block">Admin Login</button>
            </form>
            
            <div class="login-footer">
                <p><a href="login.php">Regular User Login</a></p>
                <p><a href="http://localhost/digitaledunova/index.php">Back to Home</a></p>
            </div>
        </div>
    </div>
    
    <script src="includes/assets/js/theme.js"></script>
</body>
</html>
