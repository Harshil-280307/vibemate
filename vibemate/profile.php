<?php
require_once 'config.php';

if (!is_logged_in()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VibeMate - Profile</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-container">
        <header class="app-header">
            <h1>Profile</h1>
        </header>
        
        <div class="profile-container">
            <div class="profile-info">
                <div class="profile-field">
                    <label>Username</label>
                    <div id="profileUsername" class="profile-value">Loading...</div>
                </div>
                
                <div class="profile-field">
                    <label>Email</label>
                    <div id="profileEmail" class="profile-value">Loading...</div>
                </div>
                
                <div class="profile-field">
                    <label>Gender</label>
                    <div id="profileGender" class="profile-value">Loading...</div>
                    <small class="permanent-note">Cannot be changed</small>
                </div>
                
                <div class="profile-field">
                    <label>Date of Birth</label>
                    <div id="profileDOB" class="profile-value">Loading...</div>
                    <small class="permanent-note">Cannot be changed</small>
                </div>
            </div>
            
            <div class="profile-mood-section">
                <h3>Current Mood</h3>
                <p class="mood-description">Your mood is visible to others and used for filtering</p>
                <div class="mood-selector">
                    <button class="mood-btn" data-mood="Normal">😐 Normal</button>
                    <button class="mood-btn" data-mood="Happy">😊 Happy</button>
                    <button class="mood-btn" data-mood="Sad">😔 Sad</button>
                    <button class="mood-btn" data-mood="Stressed">😰 Stressed</button>
                    <button class="mood-btn" data-mood="Lonely">😢 Lonely</button>
                </div>
            </div>
            
            <button id="logoutBtn" class="btn-danger">Logout</button>
        </div>
        
        <nav class="bottom-nav">
    <a href="home.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : ''; ?>">
        <span class="nav-icon">
            💬
            <span class="unread-badge hidden" id="chatsBadge">0</span>
        </span>
        <span class="nav-label">Chats</span>
    </a>
    <a href="groups.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'groups.php' ? 'active' : ''; ?>">
        <span class="nav-icon">
            👥
            <span class="unread-badge hidden" id="groupsBadge">0</span>
        </span>
        <span class="nav-label">Groups</span>
    </a>
    <a href="requests.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'requests.php' ? 'active' : ''; ?>">
        <span class="nav-icon">
            📩
            <span class="unread-badge hidden" id="requestsBadge">0</span>
        </span>
        <span class="nav-label">Requests</span>
    </a>
    <a href="profile.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
        <span class="nav-icon">👤</span>
        <span class="nav-label">Profile</span>
    </a>
</nav>
  <button id="logoutBtn" class="btn-danger">Logout</button>

    </div>
    
    <script src="app.js"></script>
</body>
</html>