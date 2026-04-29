<?php
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_reset'])) {
        $email = sanitizeInput($_POST['email']);
        
        if (empty($email)) {
            $error = 'Please enter your email';
        } elseif (!validateEmail($email)) {
            $error = 'Invalid email format';
        } else {
            $result = generateResetToken($email);
            if ($result['success']) {
                $success = 'Password reset link has been sent to your email';
                // In production, send email with reset link
                // For demo, show the reset link
                $reset_link = SITE_URL . '/reset-password.php?token=' . $result['token'];
                $success .= '<br><a href="' . $reset_link . '" class="btn btn-primary">Reset Password</a>';
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - DIGITAL EDUNOVA</title>
    <link rel="stylesheet" href="includes/assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Forgot Password</h1>
                <p>Enter your email to reset your password</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>
                
                <button type="submit" name="send_reset" class="btn btn-primary btn-block">Send Reset Link</button>
            </form>
            
            <div class="login-footer">
                <p><a href="index.php">Back to Login</a></p>
            </div>
        </div>
    </div>
    
    <script src="includes/assets/js/theme.js"></script>
</body>
</html>
