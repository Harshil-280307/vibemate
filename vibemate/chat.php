<?php
require_once 'config.php';

if (!is_logged_in()) {
    header('Location: index.php');
    exit;
}

$chat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$chat_id) {
    header('Location: home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VibeMate - Chat</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-container">
        <!-- Chat Header -->
        <header class="chat-header">
            <button id="backBtn" class="icon-btn">←</button>
            <div class="chat-info">
                <div class="chat-username" id="chatUsername">Loading...</div>
                <div class="chat-mood" id="chatMood"></div>
            </div>
            <div class="chat-actions">
                <button id="chatMenuBtn" class="icon-btn">⋮</button>
            </div>
        </header>
        
        <!-- Chat Menu Dropdown -->
        <div id="chatMenu" class="dropdown-menu hidden">
            <button id="blockUserBtn" onclick="App.toggleBlockUser()">🚫 Block User</button>
            <button onclick="App.clearChat()">🗑️ Clear Chat</button>
            <button onclick="App.removeUser()">❌ Remove User</button>
        </div>
        
        <!-- Block Warning Banner -->
        <div id="blockWarning" class="block-warning hidden">
            ⚠️ You have blocked this user. Messages cannot be sent or received.
        </div>
        
        <!-- Messages Container -->
        <div id="messagesContainer" class="messages-container">
            <p style="text-align: center; color: var(--text-secondary); margin-top: 20px;">Loading messages...</p>
        </div>
        
        <!-- Message Input Container -->
        <div class="message-input-container">
            <textarea 
                id="messageInput" 
                placeholder="Type a message..." 
                rows="1"
                maxlength="5000"></textarea>
            <button id="sendBtn" class="btn-send">Send</button>
        </div>
    </div>
    
    <script src="app.js"></script>
</body>
</html>