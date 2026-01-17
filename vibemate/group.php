<?php
require_once 'config.php';

if (!is_logged_in()) {
    header('Location: index.php');
    exit;
}

$group_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$group_id) {
    header('Location: groups.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VibeMate - Group</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="app-container">
        <!-- Group Header -->
        <header class="chat-header">
            <button id="backBtn" class="icon-btn">←</button>
            <div class="chat-info">
                <div class="chat-username" id="groupName">Loading...</div>
                <div class="chat-mood" id="groupMembers"></div>
            </div>
            <div class="chat-actions">
                <button id="groupMenuBtn" class="icon-btn">⋮</button>
            </div>
        </header>
        
        <!-- Group Menu -->
        <div id="groupMenu" class="dropdown-menu hidden">
            <button id="viewMembersBtn">👥 View Members</button>
            <button id="leaveGroupBtn">🚪 Leave Group</button>
            <button id="deleteGroupBtn" class="hidden">🗑️ Delete Group</button>
        </div>
        
        <!-- Members Modal -->
        <div id="membersModal" class="modal-overlay hidden">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Group Members</h2>
                    <button class="modal-close" onclick="App.closeMembersModal()">×</button>
                </div>
                <div class="modal-body">
                    <div id="membersList"></div>
                </div>
            </div>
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