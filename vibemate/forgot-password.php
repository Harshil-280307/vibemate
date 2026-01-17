<?php
require_once 'config.php';

if (is_logged_in()) {
    header('Location: home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VibeMate - Reset Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">💭</div>
            <h1>Reset Password</h1>
            <p class="subtitle">Enter your email to reset password</p>
            
            <form id="forgotPasswordForm">
                <div class="form-group">
                    <label for="reset_email">Email</label>
                    <input type="email" id="reset_email" name="email" required 
                           placeholder="Enter your registered email">
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <div class="password-input">
                        <input type="password" id="new_password" name="new_password" required 
                               minlength="6" placeholder="Enter new password">
                        <button type="button" class="toggle-password" onclick="togglePassword('new_password')">👁️</button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_new_password">Confirm New Password</label>
                    <div class="password-input">
                        <input type="password" id="confirm_new_password" name="confirm_new_password" required 
                               minlength="6" placeholder="Confirm new password">
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_new_password')">👁️</button>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary">Reset Password</button>
            </form>
            
            <div class="auth-links">
                <a href="index.php">Back to Login</a>
            </div>
        </div>
    </div>
    
    <script src="app.js"></script>
</body>
</html>