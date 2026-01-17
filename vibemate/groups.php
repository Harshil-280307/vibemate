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
    <title>VibeMate - Groups</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-container">
        <header class="app-header">
            <h1>Groups</h1>
            <div class="header-actions">
                <button id="searchGroupBtn" class="icon-btn">🔍</button>
                <button id="createGroupBtn" class="icon-btn">➕</button>
            </div>
        </header>
        
        <!-- Search Groups Panel -->
        <div id="searchGroupPanel" class="search-panel hidden">
            <input type="text" id="searchGroupInput" placeholder="Search groups..." autocomplete="off">
            <div id="searchGroupResults" class="search-results"></div>
        </div>
        
        <!-- Create Group Panel -->
        <div id="createGroupPanel" class="create-panel hidden">
            <h3>Create New Group</h3>
            <input type="text" id="groupName" placeholder="Group name..." maxlength="100">
            <div class="group-type-selector">
                <label>
                    <input type="radio" name="groupType" value="public" checked>
                    <span>Public (Anyone can join)</span>
                </label>
                <label>
                    <input type="radio" name="groupType" value="private">
                    <span>Private (Approval required)</span>
                </label>
            </div>
            <div class="button-group">
                <button id="cancelCreateBtn" class="btn-secondary">Cancel</button>
                <button id="confirmCreateBtn" class="btn-primary">Create</button>
            </div>
        </div>
        
        
        <!-- My Groups -->
        <div class="section">
            <h3>My Groups</h3>
            <div id="myGroupsList" class="groups-list"></div>
        </div>
        
        <!-- Public Groups -->
        <div class="section">
            <h3>Public Groups</h3>
            <div id="publicGroupsList" class="groups-list"></div>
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
</div>
    
    <script src="app.js"></script>
</body>
</html>