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
    <title>VibeMate - Requests</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-container">
        <header class="app-header">
            <h1>Requests</h1>
        </header>
        
        <!-- Chat Requests Section -->
        <div class="section">
            <h3>Chat Requests</h3>
            <div id="chatRequestsList" class="requests-list">
                <p class="loading">Loading chat requests...</p>
            </div>
        </div>
        
        <!-- Group Join Requests Section -->
        <div class="section">
            <h3>Group Join Requests</h3>
            <div id="groupRequestsList" class="requests-list">
                <p class="loading">Loading group requests...</p>
            </div>
        </div>
        
        <nav class="bottom-nav">
            <a href="home.php" class="nav-item">
                <span class="nav-icon">
                    💬
                    <span class="unread-badge hidden" id="chatsBadge">0</span>
                </span>
                <span class="nav-label">Chats</span>
            </a>
            <a href="groups.php" class="nav-item">
                <span class="nav-icon">
                    👥
                    <span class="unread-badge hidden" id="groupsBadge">0</span>
                </span>
                <span class="nav-label">Groups</span>
            </a>
            <a href="requests.php" class="nav-item active">
                <span class="nav-icon">
                    📩
                    <span class="unread-badge hidden" id="requestsBadge">0</span>
                </span>
                <span class="nav-label">Requests</span>
            </a>
            <a href="profile.php" class="nav-item">
                <span class="nav-icon">👤</span>
                <span class="nav-label">Profile</span>
            </a>
        </nav>
    </div>
    
    <script src="app.js"></script>
</body>
</html>