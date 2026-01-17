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
    <title>VibeMate - Chats</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-container">
        <header class="app-header">
            <h1>VibeMate</h1>
            <button id="searchBtn" class="icon-btn">🔍</button>
        </header>
        
        <!-- Search Panel -->
<!-- Mood Search Overlay -->
<div id="moodSearchOverlay" class="mood-search-overlay hidden">
    <div class="mood-search-header">
        <h2>Find People by Mood</h2>
        <button class="modal-close" onclick="App.closeMoodSearch()">×</button>
    </div>
    
    <div class="mood-search-body">
        <div class="mood-filter-buttons">
            <button class="mood-filter-btn active" data-mood="" onclick="App.filterByMood('')">
                🌐 All
            </button>
            <button class="mood-filter-btn" data-mood="Normal" onclick="App.filterByMood('Normal')">
                😐 Normal
            </button>
            <button class="mood-filter-btn" data-mood="Happy" onclick="App.filterByMood('Happy')">
                😊 Happy
            </button>
            <button class="mood-filter-btn" data-mood="Sad" onclick="App.filterByMood('Sad')">
                😔 Sad
            </button>
            <button class="mood-filter-btn" data-mood="Stressed" onclick="App.filterByMood('Stressed')">
                😰 Stressed
            </button>
            <button class="mood-filter-btn" data-mood="Lonely" onclick="App.filterByMood('Lonely')">
                😢 Lonely
            </button>
        </div>
        
        <input type="text" id="moodSearchInput" placeholder="Search by username..." class="mood-search-input">
        
        <div id="moodSearchResults" class="mood-search-results">
            <p class="loading">Select a mood to see people</p>
        </div>
    </div>
</div>

<!-- Search Panel (Keep existing for backward compatibility) -->
<div id="searchPanel" class="search-panel hidden">
    <!-- Keep existing search panel code -->
</div>        
        
        <!-- Chat List -->
        <div class="section">
            <h3>My Chats</h3>
            <div id="chatsList" class="chats-list">
                <p class="loading">Loading chats...</p>
            </div>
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