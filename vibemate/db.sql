-- ============================================
-- VIBEMATE DATABASE - COMPLETE SCHEMA
-- WITH ALL FEATURES AND UPDATES
-- ============================================

-- Drop database if exists and create fresh
DROP DATABASE IF EXISTS vibemate;
CREATE DATABASE vibemate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vibemate;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    date_of_birth DATE NOT NULL,
    current_mood ENUM('Normal', 'Happy', 'Sad', 'Stressed', 'Lonely') DEFAULT 'Normal',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_mood (current_mood),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CHAT REQUESTS TABLE
-- ============================================
CREATE TABLE chat_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    responded_at TIMESTAMP NULL,
    is_seen TINYINT(1) DEFAULT 0,
    FOREIGN KEY (sender_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_request (sender_id, receiver_id),
    INDEX idx_receiver_status (receiver_id, status),
    INDEX idx_sender (sender_id),
    INDEX idx_seen (is_seen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CHATS TABLE
-- ============================================
CREATE TABLE chats (
    chat_id INT AUTO_INCREMENT PRIMARY KEY,
    user1_id INT NOT NULL,
    user2_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_message_at TIMESTAMP NULL,
    FOREIGN KEY (user1_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (user2_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_chat (user1_id, user2_id),
    INDEX idx_user1 (user1_id),
    INDEX idx_user2 (user2_id),
    INDEX idx_last_message (last_message_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- MESSAGES TABLE (WITH IS_READ)
-- ============================================
CREATE TABLE messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    chat_id INT NOT NULL,
    sender_id INT NOT NULL,
    message_text TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) DEFAULT 0,
    is_read TINYINT(1) DEFAULT 0,
    FOREIGN KEY (chat_id) REFERENCES chats(chat_id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_chat (chat_id),
    INDEX idx_sender (sender_id),
    INDEX idx_sent_at (sent_at),
    INDEX idx_deleted (is_deleted),
    INDEX idx_read (chat_id, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- BLOCKED USERS TABLE
-- ============================================
CREATE TABLE blocked_users (
    block_id INT AUTO_INCREMENT PRIMARY KEY,
    blocker_id INT NOT NULL,
    blocked_id INT NOT NULL,
    blocked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (blocker_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (blocked_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_block (blocker_id, blocked_id),
    INDEX idx_blocker (blocker_id),
    INDEX idx_blocked (blocked_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- GROUPS TABLE
-- ============================================
CREATE TABLE groups_table (
    group_id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(100) NOT NULL,
    group_type ENUM('public', 'private') DEFAULT 'public',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_group_name (group_name),
    INDEX idx_group_type (group_type),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- GROUP MEMBERS TABLE
-- ============================================
CREATE TABLE group_members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    user_id INT NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (group_id) REFERENCES groups_table(group_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_membership (group_id, user_id),
    INDEX idx_group (group_id),
    INDEX idx_user (user_id),
    INDEX idx_admin (group_id, is_admin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- GROUP JOIN REQUESTS TABLE (WITH IS_SEEN)
-- ============================================
CREATE TABLE group_join_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    responded_at TIMESTAMP NULL,
    is_seen TINYINT(1) DEFAULT 0,
    FOREIGN KEY (group_id) REFERENCES groups_table(group_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_join_request (group_id, user_id),
    INDEX idx_group_status (group_id, status),
    INDEX idx_user (user_id),
    INDEX idx_seen (is_seen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- GROUP MESSAGES TABLE (WITH IS_READ)
-- ============================================
CREATE TABLE group_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    sender_id INT NOT NULL,
    message_text TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0,
    FOREIGN KEY (group_id) REFERENCES groups_table(group_id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_group (group_id),
    INDEX idx_sender (sender_id),
    INDEX idx_sent_at (sent_at),
    INDEX idx_read (group_id, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SAMPLE DATA FOR TESTING
-- ============================================

-- Insert test users (passwords are 'password123' hashed with bcrypt cost 12)
INSERT INTO users (username, email, password_hash, gender, date_of_birth, current_mood) VALUES
('alice_wonder', 'alice@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmkKq6H9HqC', 'female', '1995-05-15', 'Happy'),
('bob_builder', 'bob@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmkKq6H9HqC', 'male', '1992-08-20', 'Normal'),
('charlie_brown', 'charlie@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmkKq6H9HqC', 'male', '1998-03-10', 'Sad'),
('diana_prince', 'diana@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmkKq6H9HqC', 'female', '1990-12-25', 'Stressed'),
('eve_online', 'eve@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmkKq6H9HqC', 'other', '1997-07-07', 'Lonely');

-- Insert test chats
INSERT INTO chats (user1_id, user2_id, last_message_at) VALUES
(1, 2, NOW()),
(1, 3, NOW() - INTERVAL 1 HOUR),
(2, 4, NOW() - INTERVAL 2 HOUR);

-- Insert test messages
INSERT INTO messages (chat_id, sender_id, message_text, is_read) VALUES
(1, 1, 'Hey Bob! How are you doing?', 1),
(1, 2, 'Hi Alice! I am doing great, thanks!', 1),
(1, 1, 'That is awesome! Want to grab coffee later?', 0),
(2, 1, 'Hey Charlie, hope you feel better soon!', 1),
(2, 3, 'Thanks Alice, I appreciate it.', 0);

-- Insert test groups
INSERT INTO groups_table (group_name, group_type, created_by) VALUES
('Tech Enthusiasts', 'public', 1),
('Study Group', 'private', 2),
('Gaming Squad', 'public', 3);

-- Insert group members
INSERT INTO group_members (group_id, user_id, is_admin) VALUES
(1, 1, 1), -- Alice is admin of Tech Enthusiasts
(1, 2, 0),
(1, 3, 0),
(2, 2, 1), -- Bob is admin of Study Group
(2, 1, 0),
(3, 3, 1), -- Charlie is admin of Gaming Squad
(3, 4, 0),
(3, 5, 0);

-- Insert test group messages
INSERT INTO group_messages (group_id, sender_id, message_text) VALUES
(1, 1, 'Welcome to Tech Enthusiasts group!'),
(1, 2, 'Thanks for adding me!'),
(1, 3, 'Excited to be here!'),
(2, 2, 'Let us discuss our project tonight.'),
(2, 1, 'Sounds good, what time?'),
(3, 3, 'Anyone up for a game tonight?'),
(3, 4, 'Count me in!');

-- Insert test chat requests
INSERT INTO chat_requests (sender_id, receiver_id, status) VALUES
(4, 5, 'pending'),
(5, 2, 'pending');

-- Insert test group join requests
INSERT INTO group_join_requests (group_id, user_id, status) VALUES
(2, 4, 'pending'),
(2, 5, 'pending');

-- ============================================
-- TRIGGERS FOR AUTOMATIC TIMESTAMPS
-- ============================================

-- Trigger to update last_message_at when new message is sent
DELIMITER //
CREATE TRIGGER update_chat_timestamp 
AFTER INSERT ON messages
FOR EACH ROW
BEGIN
    UPDATE chats 
    SET last_message_at = NEW.sent_at 
    WHERE chat_id = NEW.chat_id;
END//
DELIMITER ;

-- ============================================
-- VIEWS FOR EASIER QUERYING
-- ============================================

-- View for unread message counts per chat
CREATE VIEW unread_messages_count AS
SELECT 
    m.chat_id,
    c.user1_id,
    c.user2_id,
    COUNT(*) as unread_count
FROM messages m
INNER JOIN chats c ON m.chat_id = c.chat_id
WHERE m.is_read = 0 AND m.is_deleted = 0
GROUP BY m.chat_id, c.user1_id, c.user2_id;

-- View for pending requests count per user
CREATE VIEW pending_requests_count AS
SELECT 
    receiver_id as user_id,
    COUNT(*) as pending_count
FROM chat_requests
WHERE status = 'pending' AND is_seen = 0
GROUP BY receiver_id;

-- View for group message counts
CREATE VIEW group_unread_count AS
SELECT 
    gm.group_id,
    gmem.user_id,
    COUNT(*) as unread_count
FROM group_messages gm
INNER JOIN group_members gmem ON gm.group_id = gmem.group_id
WHERE gm.is_read = 0 
AND gm.sender_id != gmem.user_id
AND gm.sent_at > gmem.joined_at
GROUP BY gm.group_id, gmem.user_id;

-- ============================================
-- STORED PROCEDURES
-- ============================================

-- Procedure to clean up old deleted messages (optional - for maintenance)
DELIMITER //
CREATE PROCEDURE cleanup_deleted_messages()
BEGIN
    DELETE FROM messages 
    WHERE is_deleted = 1 
    AND sent_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
END//
DELIMITER ;

-- Procedure to get user statistics
DELIMITER //
CREATE PROCEDURE get_user_stats(IN p_user_id INT)
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM chats WHERE user1_id = p_user_id OR user2_id = p_user_id) as total_chats,
        (SELECT COUNT(*) FROM group_members WHERE user_id = p_user_id) as total_groups,
        (SELECT COUNT(*) FROM messages WHERE sender_id = p_user_id AND is_deleted = 0) as messages_sent,
        (SELECT COUNT(*) FROM chat_requests WHERE receiver_id = p_user_id AND status = 'pending') as pending_requests;
END//
DELIMITER ;

-- ============================================
-- INDEXES FOR PERFORMANCE OPTIMIZATION
-- ============================================

-- Additional composite indexes for common queries
CREATE INDEX idx_messages_chat_read ON messages(chat_id, is_read, is_deleted);
CREATE INDEX idx_messages_sender_time ON messages(sender_id, sent_at);
CREATE INDEX idx_chat_requests_receiver_status ON chat_requests(receiver_id, status, is_seen);
CREATE INDEX idx_group_join_requests_status ON group_join_requests(group_id, status, is_seen);
CREATE INDEX idx_group_messages_group_time ON group_messages(group_id, sent_at);
CREATE INDEX idx_users_mood_active ON users(current_mood, is_active);

-- ============================================
-- GRANT PERMISSIONS (OPTIONAL - ADJUST AS NEEDED)
-- ============================================

-- Create database user (uncomment and modify as needed)
-- CREATE USER 'vibemate_user'@'localhost' IDENTIFIED BY 'your_secure_password';
-- GRANT ALL PRIVILEGES ON vibemate.* TO 'vibemate_user'@'localhost';
-- FLUSH PRIVILEGES;

-- ============================================
-- DATABASE STATISTICS
-- ============================================

SELECT 'Database setup complete!' as Status;

SELECT 
    'Users' as TableName, 
    COUNT(*) as RecordCount 
FROM users
UNION ALL
SELECT 'Chats', COUNT(*) FROM chats
UNION ALL
SELECT 'Messages', COUNT(*) FROM messages
UNION ALL
SELECT 'Groups', COUNT(*) FROM groups_table
UNION ALL
SELECT 'Group Members', COUNT(*) FROM group_members
UNION ALL
SELECT 'Chat Requests', COUNT(*) FROM chat_requests
UNION ALL
SELECT 'Group Join Requests', COUNT(*) FROM group_join_requests
UNION ALL
SELECT 'Blocked Users', COUNT(*) FROM blocked_users;

