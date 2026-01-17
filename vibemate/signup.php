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
    <title>VibeMate - Sign Up</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">💭</div>
            <h1>VibeMate</h1>
            <p class="subtitle">Create your account</p>
            
            <div class="age-warning">⚠️ You must be 18 or older</div>
            
            <form id="signupForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           pattern="[A-Za-z0-9_]{3,50}" 
                           placeholder="Choose a username">
                    <small>3-50 characters, alphanumeric and underscore only</small>
                </div>
                
                <div class="form-group">
                    <label for="signup_email">Email</label>
                    <input type="email" id="signup_email" name="email" required 
                           placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label>Gender (Cannot be changed)</label>
                    <div class="gender-selector">
                        <label class="gender-option">
                            <input type="radio" name="gender" value="male" required>
                            <span class="gender-label">👨 Male</span>
                        </label>
                        <label class="gender-option">
                            <input type="radio" name="gender" value="female" required>
                            <span class="gender-label">👩 Female</span>
                        </label>
                        <label class="gender-option">
                            <input type="radio" name="gender" value="other" required>
                            <span class="gender-label">🧑 Other</span>
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>
                    <small>You must be 18 or older to register</small>
                </div>
                
                <div class="form-group">
                    <label for="signup_password">Password</label>
                    <div class="password-input">
                        <input type="password" id="signup_password" name="password" required 
                               minlength="6" placeholder="Create a password">
                        <button type="button" class="toggle-password" onclick="togglePassword('signup_password')">👁️</button>
                    </div>
                    <small>Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-input">
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               minlength="6" placeholder="Confirm your password">
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁️</button>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary">Create Account</button>
            </form>
            
            <div class="auth-links">
                Already have an account? <a href="index.php">Login</a>
            </div>
        </div>
    </div>
    
    <script src="app.js"></script>
</body>
</html>