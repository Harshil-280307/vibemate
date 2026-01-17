// ============================================
// VIBEMATE - COMPLETE APPLICATION LOGIC
// Privacy-First, Mood-Based Communication
// WITH ALL FEATURES INCLUDING NEW UPDATES
// ============================================

const API = {
    // Authentication
    async signup(username, email, password, confirmPassword, gender, dateOfBirth) {
        const response = await fetch('api/auth_signup.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                username,
                email,
                password,
                confirm_password: confirmPassword,
                gender,
                date_of_birth: dateOfBirth
            })
        });
        return response.json();
    },
    
    async login(email, password) {
        const response = await fetch('api/auth_login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        return response.json();
    },
    
    async logout() {
        const response = await fetch('api/auth_logout.php', { method: 'POST' });
        return response.json();
    },
    
    async forgotPassword(email, newPassword, confirmPassword) {
        const response = await fetch('api/auth_forgot_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                email,
                new_password: newPassword,
                confirm_password: confirmPassword
            })
        });
        return response.json();
    },
    
    // User Profile
    async getProfile() {
        const response = await fetch('api/users_profile.php');
        return response.json();
    },
    
    async updateMood(mood) {
        const response = await fetch('api/users_update_mood.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mood })
        });
        return response.json();
    },
    
    async searchUsers(query, moodFilter = '') {
        const url = `api/users_search.php?q=${encodeURIComponent(query)}&mood=${encodeURIComponent(moodFilter)}`;
        const response = await fetch(url);
        return response.json();
    },
    
    async searchUsersByMood(mood, query = '') {
        const url = `api/users_search.php?q=${encodeURIComponent(query)}&mood=${encodeURIComponent(mood)}`;
        const response = await fetch(url);
        return response.json();
    },
    
    // Chat Requests
    async sendChatRequest(receiverId) {
        const response = await fetch('api/chat_send_request.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ receiver_id: receiverId })
        });
        return response.json();
    },
    
    async respondToChatRequest(requestId, action) {
        const response = await fetch('api/chat_respond_request.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ request_id: requestId, action })
        });
        return response.json();
    },
    
    // Chats
    async getChatList() {
        const response = await fetch('api/chat_list.php');
        return response.json();
    },
    
    async getChatMessages(chatId) {
        const response = await fetch(`api/chat_messages.php?chat_id=${chatId}`);
        return response.json();
    },
    
    async sendMessage(chatId, messageText) {
        const response = await fetch('api/chat_send_message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chatId, message_text: messageText })
        });
        return response.json();
    },
    
    async deleteMessage(messageId) {
        const response = await fetch('api/chat_delete_message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message_id: messageId })
        });
        return response.json();
    },
    
    async clearChat(chatId) {
        const response = await fetch('api/chat_clear_chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chatId })
        });
        return response.json();
    },
    
    async removeUser(chatId) {
        const response = await fetch('api/chat_remove_user.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chatId })
        });
        return response.json();
    },
    
    // Block/Unblock
    async blockUser(chatId, action) {
        const response = await fetch('api/chat_block_user.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chatId, action })
        });
        return response.json();
    },
    
    async checkBlockStatus(chatId) {
        const response = await fetch(`api/chat_check_block.php?chat_id=${chatId}`);
        return response.json();
    },
    
    // Mark as Read/Seen
    async markChatAsRead(chatId) {
        const response = await fetch('api/chat_mark_read.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ chat_id: chatId })
        });
        return response.json();
    },
    
    async markRequestsAsSeen() {
        const response = await fetch('api/requests_mark_seen.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        });
        return response.json();
    },
    
    // Groups
    async createGroup(groupName, groupType) {
        const response = await fetch('api/groups_create.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ group_name: groupName, group_type: groupType })
        });
        return response.json();
    },
    
    async getGroupsList() {
        const response = await fetch('api/groups_list.php');
        return response.json();
    },
    
    async searchGroups(query) {
        const response = await fetch(`api/groups_search.php?q=${encodeURIComponent(query)}`);
        return response.json();
    },
    
    async joinGroup(groupId) {
        const response = await fetch('api/groups_join_request.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ group_id: groupId })
        });
        return response.json();
    },
    
    async respondToJoinRequest(requestId, action) {
        const response = await fetch('api/groups_respond_request.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ request_id: requestId, action })
        });
        return response.json();
    },
    
    async getGroupMessages(groupId) {
        const response = await fetch(`api/groups_messages.php?group_id=${groupId}`);
        return response.json();
    },
    
    async sendGroupMessage(groupId, messageText) {
        const response = await fetch('api/groups_send_message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ group_id: groupId, message_text: messageText })
        });
        return response.json();
    },
    
    async getGroupMembers(groupId) {
        const response = await fetch(`api/groups_members.php?group_id=${groupId}`);
        return response.json();
    },
    
    async removeMember(groupId, userId) {
        const response = await fetch('api/groups_remove_member.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ group_id: groupId, user_id: userId })
        });
        return response.json();
    },
    
    async leaveGroup(groupId) {
        const response = await fetch('api/groups_leave.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ group_id: groupId })
        });
        return response.json();
    },
    
    async deleteGroup(groupId) {
        const response = await fetch('api/groups_delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ group_id: groupId })
        });
        return response.json();
    },
    
    // Notifications
    async getNotificationCounts() {
        const response = await fetch('api/notifications_count.php');
        return response.json();
    }
};

// ============================================
// APPLICATION STATE
// ============================================
const AppState = {
    currentUser: null,
    currentPage: null,
    currentChatId: null,
    currentGroupId: null,
    isLoadingMessages: false,
    messageRefreshInterval: null,
    listRefreshInterval: null
};

// ============================================
// UTILITY FUNCTIONS
// ============================================
function getUrlParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

function getCurrentPage() {
    const path = window.location.pathname;
    if (path.includes('index.php') || path === '/') return 'login';
    if (path.includes('signup.php')) return 'signup';
    if (path.includes('forgot-password.php')) return 'forgot-password';
    if (path.includes('home.php')) return 'home';
    if (path.includes('groups.php')) return 'groups';
    if (path.includes('requests.php')) return 'requests';
    if (path.includes('profile.php')) return 'profile';
    if (path.includes('chat.php')) return 'chat';
    if (path.includes('group.php')) return 'group';
    return 'unknown';
}

function getMoodEmoji(mood) {
    const emojis = {
        'Normal': '😐',
        'Happy': '😊',
        'Sad': '😔',
        'Stressed': '😰',
        'Lonely': '😢'
    };
    return emojis[mood] || '😐';
}

function getMoodClass(mood) {
    return `mood-${mood.toLowerCase()}`;
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input) {
        input.type = input.type === 'password' ? 'text' : 'password';
    }
}

// Make togglePassword global
window.togglePassword = togglePassword;

// ============================================
// AUTHENTICATION MODULE
// ============================================
const Auth = {
    async checkSession() {
        try {
            const data = await API.getProfile();
            if (data.success) {
                AppState.currentUser = data.data.user;
                return true;
            }
            return false;
        } catch (error) {
            return false;
        }
    },
    
    async handleLogin(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        
        try {
            const data = await API.login(email, password);
            
            if (data.success) {
                window.location.href = 'home.php';
            } else {
                alert('❌ ' + (data.message || 'Login failed'));
            }
        } catch (error) {
            alert('❌ An error occurred. Please try again.');
        }
    },
    
    async handleSignup(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('signup_email').value.trim();
        const password = document.getElementById('signup_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const gender = document.querySelector('input[name="gender"]:checked')?.value;
        const dob = document.getElementById('dob').value;
        
        if (!gender) {
            alert('❌ Please select your gender');
            return;
        }
        
        if (password !== confirmPassword) {
            alert('❌ Passwords do not match');
            return;
        }
        
        try {
            const data = await API.signup(username, email, password, confirmPassword, gender, dob);
            
            if (data.success) {
                alert('✅ Account created successfully! Please login.');
                window.location.href = 'index.php';
            } else {
                alert('❌ ' + (data.message || 'Signup failed'));
            }
        } catch (error) {
            alert('❌ An error occurred. Please try again.');
        }
    },
    
    async handleForgotPassword(e) {
        e.preventDefault();
        
        const email = document.getElementById('reset_email').value.trim();
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_new_password').value;
        
        if (newPassword !== confirmPassword) {
            alert('❌ Passwords do not match');
            return;
        }
        
        try {
            const data = await API.forgotPassword(email, newPassword, confirmPassword);
            
            if (data.success) {
                alert('✅ Password reset successfully! Please login.');
                window.location.href = 'index.php';
            } else {
                alert('❌ ' + (data.message || 'Failed to reset password'));
            }
        } catch (error) {
            alert('❌ An error occurred. Please try again.');
        }
    },
    
    async handleLogout() {
        if (!confirm('Are you sure you want to logout?')) return;
        
        try {
            const data = await API.logout();
            if (data.success) {
                window.location.href = 'index.php';
            }
        } catch (error) {
            alert('❌ Logout failed');
        }
    },
    
    initAuthPage() {
        const loginForm = document.getElementById('loginForm');
        const signupForm = document.getElementById('signupForm');
        const forgotPasswordForm = document.getElementById('forgotPasswordForm');
        
        if (loginForm) {
            loginForm.addEventListener('submit', this.handleLogin);
        }
        
        if (signupForm) {
            signupForm.addEventListener('submit', this.handleSignup);
        }
        
        if (forgotPasswordForm) {
            forgotPasswordForm.addEventListener('submit', this.handleForgotPassword);
        }
        
        // Redirect if already logged in
        this.checkSession().then(isLoggedIn => {
            if (isLoggedIn && ['login', 'signup', 'forgot-password'].includes(AppState.currentPage)) {
                window.location.href = 'home.php';
            }
        });
    }
};

// ============================================
// HOME MODULE (ENHANCED WITH MOOD SEARCH)
// ============================================
const Home = {
    searchTimeout: null,
    currentMoodFilter: '',
    
    async init() {
        const isLoggedIn = await Auth.checkSession();
        if (!isLoggedIn) {
            window.location.href = 'index.php';
            return;
        }
        
        this.setupUI();
        this.loadChatList();
        this.updateNotificationBadges();
        
        // Auto-refresh every 5 seconds
        AppState.listRefreshInterval = setInterval(() => {
            this.loadChatList();
            this.updateNotificationBadges();
        }, 5000);
    },
    
    setupUI() {
        const searchBtn = document.getElementById('searchBtn');
        const moodSearchOverlay = document.getElementById('moodSearchOverlay');
        const moodSearchInput = document.getElementById('moodSearchInput');
        
        // Open mood search overlay
        if (searchBtn && moodSearchOverlay) {
            searchBtn.addEventListener('click', () => {
                moodSearchOverlay.classList.remove('hidden');
                this.loadMoodSearch(''); // Load all by default
            });
        }
        
        // Search input with debounce
        if (moodSearchInput) {
            moodSearchInput.addEventListener('input', (e) => {
                clearTimeout(this.searchTimeout);
                const query = e.target.value.trim();
                
                this.searchTimeout = setTimeout(() => {
                    this.loadMoodSearch(this.currentMoodFilter, query);
                }, 300);
            });
        }
    },
    
    async loadMoodSearch(mood, query = '') {
        const resultsContainer = document.getElementById('moodSearchResults');
        if (!resultsContainer) return;
        
        resultsContainer.innerHTML = '<p class="loading">Loading...</p>';
        
        try {
            const data = await API.searchUsersByMood(mood, query);
            
            if (data.success) {
                this.displayMoodSearchResults(data.data.users);
            } else {
                resultsContainer.innerHTML = '<p class="loading">No users found</p>';
            }
        } catch (error) {
            console.error('Mood search error:', error);
            resultsContainer.innerHTML = '<p class="loading">Error loading users</p>';
        }
    },
    
    displayMoodSearchResults(users) {
        const resultsContainer = document.getElementById('moodSearchResults');
        if (!resultsContainer) return;
        
        resultsContainer.innerHTML = '';
        
        if (users.length === 0) {
            resultsContainer.innerHTML = '<p class="loading">No users found for this mood</p>';
            return;
        }
        
        users.forEach(user => {
            const userDiv = document.createElement('div');
            userDiv.className = 'user-item';
            
            const moodEmoji = getMoodEmoji(user.current_mood);
            const moodClass = getMoodClass(user.current_mood);
            const genderIcons = { 'male': '👨', 'female': '👩', 'other': '🧑' };
            const genderIcon = genderIcons[user.gender] || '👤';
            
            userDiv.innerHTML = `
                <div class="user-info">
                    <div class="user-username">${user.username}</div>
                    <div class="user-meta">${genderIcon} ${user.gender}</div>
                    <div class="user-mood ${moodClass}">${moodEmoji} ${user.current_mood}</div>
                </div>
                <button class="btn-secondary" onclick="App.sendChatRequest(${user.user_id})">
                    📨 Request
                </button>
            `;
            
            resultsContainer.appendChild(userDiv);
        });
    },
    
    async updateNotificationBadges() {
        try {
            const data = await API.getNotificationCounts();
            
            if (data.success) {
                const counts = data.data;
                
                // Update chats badge
                const chatsBadge = document.getElementById('chatsBadge');
                if (chatsBadge) {
                    if (counts.unread_chats > 0) {
                        chatsBadge.textContent = counts.unread_chats;
                        chatsBadge.classList.remove('hidden');
                    } else {
                        chatsBadge.classList.add('hidden');
                    }
                }
                
                // Update groups badge
                const groupsBadge = document.getElementById('groupsBadge');
                if (groupsBadge) {
                    if (counts.unread_groups > 0) {
                        groupsBadge.textContent = counts.unread_groups;
                        groupsBadge.classList.remove('hidden');
                    } else {
                        groupsBadge.classList.add('hidden');
                    }
                }
                
                // Update requests badge
                const requestsBadge = document.getElementById('requestsBadge');
                if (requestsBadge) {
                    if (counts.total_requests > 0) {
                        requestsBadge.textContent = counts.total_requests;
                        requestsBadge.classList.remove('hidden');
                    } else {
                        requestsBadge.classList.add('hidden');
                    }
                }
            }
        } catch (error) {
            console.error('Error updating badges:', error);
        }
    },
    
    async loadChatList() {
        try {
            const data = await API.getChatList();
            
            if (data.success) {
                this.displayChatRequests(data.data.requests);
                this.displayChats(data.data.chats);
            }
        } catch (error) {
            console.error('Error loading chat list:', error);
        }
    },
    
    displayChatRequests(requests) {
        const requestsSection = document.getElementById('requestsSection');
        const requestsList = document.getElementById('requestsList');
        
        if (!requestsSection || !requestsList) return;
        
        if (requests.length === 0) {
            requestsSection.classList.add('hidden');
            return;
        }
        
        requestsSection.classList.remove('hidden');
        requestsList.innerHTML = '';
        
        requests.forEach(request => {
            const requestDiv = document.createElement('div');
            requestDiv.className = 'request-item';
            
            const moodEmoji = getMoodEmoji(request.current_mood);
            const genderIcons = { 'male': '👨', 'female': '👩', 'other': '🧑' };
            const genderIcon = genderIcons[request.gender] || '👤';
            
            requestDiv.innerHTML = `
                <div class="request-info">
                    <div class="request-username">${request.username} ${moodEmoji}</div>
                    <div class="request-date">${genderIcon} ${request.gender} • ${new Date(request.created_at).toLocaleDateString()}</div>
                </div>
                <div class="request-actions">
                    <button class="btn-accept" onclick="App.respondToChatRequest(${request.request_id}, 'accept')">✅</button>
                    <button class="btn-reject" onclick="App.respondToChatRequest(${request.request_id}, 'reject')">❌</button>
                </div>
            `;
            
            requestsList.appendChild(requestDiv);
        });
    },
    
    displayChats(chats) {
        const chatsList = document.getElementById('chatsList');
        if (!chatsList) return;
        
        chatsList.innerHTML = '';
        
        if (chats.length === 0) {
            chatsList.innerHTML = '<p class="loading">No chats yet. Search for users to start chatting! 💬</p>';
            return;
        }
        
        chats.forEach(chat => {
            const chatDiv = document.createElement('a');
            chatDiv.href = `chat.php?id=${chat.chat_id}`;
            chatDiv.className = 'chat-item';
            
            const moodEmoji = getMoodEmoji(chat.other_mood);
            const moodClass = getMoodClass(chat.other_mood);
            
            chatDiv.innerHTML = `
                <div class="chat-item-header">
                    <div class="chat-item-username">${chat.other_username}</div>
                    <div class="chat-item-mood ${moodClass}">${moodEmoji} ${chat.other_mood}</div>
                </div>
                <div class="chat-item-last-message">${chat.last_message || 'No messages yet'}</div>
            `;
            
            chatsList.appendChild(chatDiv);
        });
    }
};

// ============================================
// GROUPS MODULE (ENHANCED)
// ============================================
const Groups = {
    searchTimeout: null,
    
    async init() {
        const isLoggedIn = await Auth.checkSession();
        if (!isLoggedIn) {
            window.location.href = 'index.php';
            return;
        }
        
        this.setupUI();
        this.loadGroupsList();
        this.updateNotificationBadges();
        
        // Auto-refresh every 10 seconds
        AppState.listRefreshInterval = setInterval(() => {
            this.loadGroupsList();
            this.updateNotificationBadges();
        }, 10000);
    },
    
    setupUI() {
        const searchGroupBtn = document.getElementById('searchGroupBtn');
        const searchGroupPanel = document.getElementById('searchGroupPanel');
        const searchGroupInput = document.getElementById('searchGroupInput');
        const createGroupBtn = document.getElementById('createGroupBtn');
        const createGroupPanel = document.getElementById('createGroupPanel');
        const cancelCreateBtn = document.getElementById('cancelCreateBtn');
        const confirmCreateBtn = document.getElementById('confirmCreateBtn');
        
        if (searchGroupBtn && searchGroupPanel) {
            searchGroupBtn.addEventListener('click', () => {
                searchGroupPanel.classList.toggle('hidden');
                createGroupPanel?.classList.add('hidden');
                if (!searchGroupPanel.classList.contains('hidden') && searchGroupInput) {
                    searchGroupInput.focus();
                }
            });
        }
        
        if (searchGroupInput) {
            searchGroupInput.addEventListener('input', (e) => {
                clearTimeout(this.searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length < 2) {
                    document.getElementById('searchGroupResults').innerHTML = '';
                    return;
                }
                
                this.searchTimeout = setTimeout(() => {
                    this.searchGroups(query);
                }, 300);
            });
        }
        
        if (createGroupBtn && createGroupPanel) {
            createGroupBtn.addEventListener('click', () => {
                createGroupPanel.classList.toggle('hidden');
                searchGroupPanel?.classList.add('hidden');
            });
        }
        
        if (cancelCreateBtn && createGroupPanel) {
            cancelCreateBtn.addEventListener('click', () => {
                createGroupPanel.classList.add('hidden');
                document.getElementById('groupName').value = '';
            });
        }
        
        if (confirmCreateBtn) {
            confirmCreateBtn.addEventListener('click', () => this.createGroup());
        }
    },
    
    async searchGroups(query) {
        try {
            const data = await API.searchGroups(query);
            
            if (data.success) {
                this.displaySearchResults(data.data.groups);
            }
        } catch (error) {
            console.error('Search error:', error);
        }
    },
    
    displaySearchResults(groups) {
        const searchResults = document.getElementById('searchGroupResults');
        if (!searchResults) return;
        
        searchResults.innerHTML = '';
        
        if (groups.length === 0) {
            searchResults.innerHTML = '<p style="padding: 12px; color: var(--text-secondary);">No groups found</p>';
            return;
        }
        
        groups.forEach(group => {
            const groupDiv = document.createElement('div');
            groupDiv.className = 'group-item';
            
            if (group.is_member) {
                groupDiv.onclick = () => window.location.href = `group.php?id=${group.group_id}`;
                groupDiv.innerHTML = `
                    <div class="group-item-header">
                        <div class="group-name">${group.group_name}</div>
                        <div class="group-type-badge">${group.group_type}</div>
                    </div>
                    <div class="group-meta">👥 ${group.member_count} members • ✅ Joined</div>
                `;
            } else {
                groupDiv.innerHTML = `
                    <div class="group-item-header">
                        <div class="group-name">${group.group_name}</div>
                        <button class="btn-secondary" onclick="App.joinGroup(${group.group_id}, event)">
                            ${group.group_type === 'public' ? '✅ Join' : '📨 Request'}
                        </button>
                    </div>
                    <div class="group-meta">👥 ${group.member_count} members • ${group.group_type}</div>
                `;
            }
            
            searchResults.appendChild(groupDiv);
        });
    },
    
    async createGroup() {
        const groupName = document.getElementById('groupName')?.value.trim();
        const groupType = document.querySelector('input[name="groupType"]:checked')?.value;
        
        if (!groupName) {
            alert('❌ Please enter a group name');
            return;
        }
        
        try {
            const data = await API.createGroup(groupName, groupType);
            
            if (data.success) {
                alert('✅ Group created successfully!');
                document.getElementById('createGroupPanel').classList.add('hidden');
                document.getElementById('groupName').value = '';
                
                // Auto-refresh groups list
                await this.loadGroupsList();
            } else {
                alert('❌ ' + (data.message || 'Failed to create group'));
            }
        } catch (error) {
            alert('❌ An error occurred. Please try again.');
        }
    },
    
    async loadGroupsList() {
        try {
            const data = await API.getGroupsList();
            
            if (data.success) {
                this.displayJoinRequests(data.data.join_requests);
                this.displayMyGroups(data.data.my_groups);
                this.displayPublicGroups(data.data.public_groups);
            }
        } catch (error) {
            console.error('Error loading groups:', error);
        }
    },
    
    displayJoinRequests(requests) {
        const requestsSection = document.getElementById('groupRequestsSection');
        const requestsList = document.getElementById('groupRequestsList');
        
        if (!requestsSection || !requestsList) return;
        
        if (requests.length === 0) {
            requestsSection.classList.add('hidden');
            return;
        }
        
        requestsSection.classList.remove('hidden');
        requestsList.innerHTML = '';
        
        requests.forEach(request => {
            const requestDiv = document.createElement('div');
            requestDiv.className = 'request-item';
            
            const moodEmoji = getMoodEmoji(request.current_mood);
            const genderIcons = { 'male': '👨', 'female': '👩', 'other': '🧑' };
            const genderIcon = genderIcons[request.gender] || '👤';
            
            requestDiv.innerHTML = `
                <div class="request-info">
                    <div class="request-username">${request.username} ${moodEmoji}</div>
                    <div class="request-date">${genderIcon} wants to join "${request.group_name}"</div>
                </div>
                <div class="request-actions">
                    <button class="btn-accept" onclick="App.respondToJoinRequest(${request.request_id}, 'approve')">✅</button>
                    <button class="btn-reject" onclick="App.respondToJoinRequest(${request.request_id}, 'reject')">❌</button>
                </div>
            `;
            
            requestsList.appendChild(requestDiv);
        });
    },
    
    displayMyGroups(groups) {
        const myGroupsList = document.getElementById('myGroupsList');
        if (!myGroupsList) return;
        
        myGroupsList.innerHTML = '';
        
        if (groups.length === 0) {
            myGroupsList.innerHTML = '<p style="padding: 12px; color: var(--text-secondary);">No groups yet. Create one!</p>';
            return;
        }
        
        groups.forEach(group => {
            const groupDiv = document.createElement('div');
            groupDiv.className = 'group-item';
            groupDiv.onclick = () => window.location.href = `group.php?id=${group.group_id}`;
            
            groupDiv.innerHTML = `
                <div class="group-item-header">
                    <div class="group-name">${group.group_name}</div>
                    <div class="group-type-badge">${group.group_type}</div>
                </div>
                <div class="group-meta">👥 ${group.member_count} members${group.is_admin ? ' • ⭐ Admin' : ''}</div>
            `;
            
            myGroupsList.appendChild(groupDiv);
        });
    },
    
    displayPublicGroups(groups) {
        const publicGroupsList = document.getElementById('publicGroupsList');
        if (!publicGroupsList) return;
        
        publicGroupsList.innerHTML = '';
        
        if (groups.length === 0) {
            publicGroupsList.innerHTML = '<p style="padding: 12px; color: var(--text-secondary);">No public groups available</p>';
            return;
        }
        
        groups.forEach(group => {
            const groupDiv = document.createElement('div');
            groupDiv.className = 'group-item';
            
            groupDiv.innerHTML = `
                <div class="group-item-header">
                    <div class="group-name">${group.group_name}</div>
                    <button class="btn-secondary" onclick="App.joinGroup(${group.group_id}, event)">✅ Join</button>
                </div>
                <div class="group-meta">👥 ${group.member_count} members</div>
            `;
            
            publicGroupsList.appendChild(groupDiv);
        });
    },
    
    async updateNotificationBadges() {
        try {
            const data = await API.getNotificationCounts();
            
            if (data.success) {
                const counts = data.data;
                
                const chatsBadge = document.getElementById('chatsBadge');
                if (chatsBadge) {
                    if (counts.unread_chats > 0) {
                        chatsBadge.textContent = counts.unread_chats;
                        chatsBadge.classList.remove('hidden');
                    } else {
                        chatsBadge.classList.add('hidden');
                    }
                }
                
                const groupsBadge = document.getElementById('groupsBadge');
                if (groupsBadge) {
                    if (counts.unread_groups > 0) {
                        groupsBadge.textContent = counts.unread_groups;
                        groupsBadge.classList.remove('hidden');
                    } else {
                        groupsBadge.classList.add('hidden');
                    }
                }
                
                const requestsBadge = document.getElementById('requestsBadge');
                if (requestsBadge) {
                    if (counts.total_requests > 0) {
                        requestsBadge.textContent = counts.total_requests;
                        requestsBadge.classList.remove('hidden');
                    } else {
                        requestsBadge.classList.add('hidden');
                    }
                }
            }
        } catch (error) {
            console.error('Error updating badges:', error);
        }
    }
};

// ============================================
// REQUESTS MODULE (NEW TAB)
// ============================================
const Requests = {
    async init() {
        const isLoggedIn = await Auth.checkSession();
        if (!isLoggedIn) {
            window.location.href = 'index.php';
            return;
        }
        
        // Mark all requests as seen when page opens
        await API.markRequestsAsSeen();
        
        this.loadRequests();
        this.updateNotificationBadges();
        
        // Auto-refresh every 5 seconds
        AppState.listRefreshInterval = setInterval(() => {
            this.loadRequests();
            this.updateNotificationBadges();
        }, 5000);
    },
    
    async loadRequests() {
        await this.loadChatRequests();
        await this.loadGroupRequests();
    },
    
    async loadChatRequests() {
        try {
            const data = await API.getChatList();
            
            if (data.success) {
                this.displayChatRequests(data.data.requests);
            }
        } catch (error) {
            console.error('Error loading chat requests:', error);
        }
    },
    
    async loadGroupRequests() {
        try {
            const data = await API.getGroupsList();
            
            if (data.success) {
                this.displayGroupRequests(data.data.join_requests);
            }
        } catch (error) {
            console.error('Error loading group requests:', error);
        }
    },
    
    displayChatRequests(requests) {
        const chatRequestsList = document.getElementById('chatRequestsList');
        if (!chatRequestsList) return;
        
        chatRequestsList.innerHTML = '';
        
        if (requests.length === 0) {
            chatRequestsList.innerHTML = '<p class="loading">No chat requests</p>';
            return;
        }
        
        requests.forEach(request => {
            const requestDiv = document.createElement('div');
            requestDiv.className = 'request-item';
            
            const moodEmoji = getMoodEmoji(request.current_mood);
            const genderIcons = { 'male': '👨', 'female': '👩', 'other': '🧑' };
            const genderIcon = genderIcons[request.gender] || '👤';
            
            requestDiv.innerHTML = `
                <div class="request-info">
                    <div class="request-username">${request.username} ${moodEmoji}</div>
                    <div class="request-date">${genderIcon} ${request.gender} • ${new Date(request.created_at).toLocaleDateString()}</div>
                </div>
                <div class="request-actions">
                    <button class="btn-accept" onclick="App.respondToChatRequest(${request.request_id}, 'accept')">✅ Accept</button>
                    <button class="btn-reject" onclick="App.respondToChatRequest(${request.request_id}, 'reject')">❌ Reject</button>
                </div>
            `;
            
            chatRequestsList.appendChild(requestDiv);
        });
    },
    
    displayGroupRequests(requests) {
        const groupRequestsList = document.getElementById('groupRequestsList');
        if (!groupRequestsList) return;
        
        groupRequestsList.innerHTML = '';
        
        if (requests.length === 0) {
            groupRequestsList.innerHTML = '<p class="loading">No group join requests</p>';
            return;
        }
        
        requests.forEach(request => {
            const requestDiv = document.createElement('div');
            requestDiv.className = 'request-item';
            
            const moodEmoji = getMoodEmoji(request.current_mood);
            const genderIcons = { 'male': '👨', 'female': '👩', 'other': '🧑' };
            const genderIcon = genderIcons[request.gender] || '👤';
            
            requestDiv.innerHTML = `
                <div class="request-info">
                    <div class="request-username">${request.username} ${moodEmoji}</div>
                    <div class="request-date">${genderIcon} wants to join "${request.group_name}"</div>
                </div>
                <div class="request-actions">
                    <button class="btn-accept" onclick="App.respondToJoinRequest(${request.request_id}, 'approve')">✅ Approve</button>
                    <button class="btn-reject" onclick="App.respondToJoinRequest(${request.request_id}, 'reject')">❌ Reject</button>
                </div>
            `;
            
            groupRequestsList.appendChild(requestDiv);
        });
    },
    
    async updateNotificationBadges() {
        try {
            const data = await API.getNotificationCounts();
            
            if (data.success) {
                const counts = data.data;
                
                const chatsBadge = document.getElementById('chatsBadge');
                if (chatsBadge) {
                    if (counts.unread_chats > 0) {
                        chatsBadge.textContent = counts.unread_chats;
                        chatsBadge.classList.remove('hidden');
                    } else {
                        chatsBadge.classList.add('hidden');
                    }
                }
                
                const groupsBadge = document.getElementById('groupsBadge');
                if (groupsBadge) {
                    if (counts.unread_groups > 0) {
                        groupsBadge.textContent = counts.unread_groups;
                        groupsBadge.classList.remove('hidden');
                    } else {
                        groupsBadge.classList.add('hidden');
                    }
                }
                
                const requestsBadge = document.getElementById('requestsBadge');
                if (requestsBadge) {
                    if (counts.total_requests > 0) {
                        requestsBadge.textContent = counts.total_requests;
                        requestsBadge.classList.remove('hidden');
                    } else {
                        requestsBadge.classList.add('hidden');
                    }
                }
            }
        } catch (error) {
            console.error('Error updating badges:', error);
        }
    }
};

// ============================================
// CHAT MODULE (ENHANCED WITH BLOCK & READ STATUS)
// ============================================
const ChatModule = {
    isBlocked: false,
    isBlockedByThem: false,
    
    async init() {
        const isLoggedIn = await Auth.checkSession();
        if (!isLoggedIn) {
            window.location.href = 'index.php';
            return;
        }
        
        AppState.currentChatId = getUrlParam('id');
        if (!AppState.currentChatId) {
            window.location.href = 'home.php';
            return;
        }
        
        this.setupUI();
        await this.checkBlockStatus();
        this.loadChatInfo();
        this.loadMessages();
        
        // Mark messages as read when chat opens
        await API.markChatAsRead(AppState.currentChatId);
        
        // Update notification badges immediately
        if (typeof Home !== 'undefined' && Home.updateNotificationBadges) {
            Home.updateNotificationBadges();
        }
        
        // Auto-refresh messages every 3 seconds
        AppState.messageRefreshInterval = setInterval(() => {
            this.loadMessages();
        }, 3000);
    },
    
    setupUI() {
        const backBtn = document.getElementById('backBtn');
        const chatMenuBtn = document.getElementById('chatMenuBtn');
        const chatMenu = document.getElementById('chatMenu');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        
        if (backBtn) {
            backBtn.addEventListener('click', () => {
                window.location.href = 'home.php';
            });
        }
        
        if (chatMenuBtn && chatMenu) {
            chatMenuBtn.addEventListener('click', () => {
                chatMenu.classList.toggle('hidden');
            });
            
            document.addEventListener('click', (e) => {
                if (!chatMenuBtn.contains(e.target) && !chatMenu.contains(e.target)) {
                    chatMenu.classList.add('hidden');
                }
            });
        }
        
        if (messageInput) {
            messageInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });
            
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });
        }
        
        if (sendBtn) {
            sendBtn.addEventListener('click', () => this.sendMessage());
        }
    },
    
    async checkBlockStatus() {
        try {
            const data = await API.checkBlockStatus(AppState.currentChatId);
            
            if (data.success) {
                this.isBlocked = data.data.is_blocked_by_me;
                this.isBlockedByThem = data.data.is_blocked_by_them;
                
                // Update UI
                const blockWarning = document.getElementById('blockWarning');
                const blockUserBtn = document.getElementById('blockUserBtn');
                const messageInput = document.getElementById('messageInput');
                const sendBtn = document.getElementById('sendBtn');
                
                if (this.isBlocked) {
                    if (blockWarning) blockWarning.classList.remove('hidden');
                    if (blockUserBtn) blockUserBtn.innerHTML = '✅ Unblock User';
                    if (messageInput) messageInput.disabled = true;
                    if (sendBtn) sendBtn.disabled = true;
                } else if (this.isBlockedByThem) {
                    if (blockWarning) {
                        blockWarning.textContent = '⚠️ This user has blocked you. Messages cannot be sent.';
                        blockWarning.classList.remove('hidden');
                    }
                    if (messageInput) messageInput.disabled = true;
                    if (sendBtn) sendBtn.disabled = true;
                } else {
                    if (blockWarning) blockWarning.classList.add('hidden');
                    if (blockUserBtn) blockUserBtn.innerHTML = '🚫 Block User';
                    if (messageInput) messageInput.disabled = false;
                    if (sendBtn) sendBtn.disabled = false;
                }
            }
        } catch (error) {
            console.error('Error checking block status:', error);
        }
    },
    
    async loadChatInfo() {
        try {
            const data = await API.getChatList();
            
            if (data.success) {
                const chat = data.data.chats.find(c => c.chat_id == AppState.currentChatId);
                if (chat) {
                    const chatUsername = document.getElementById('chatUsername');
                    const chatMood = document.getElementById('chatMood');
                    const moodEmoji = getMoodEmoji(chat.other_mood);
                    
                    if (chatUsername) chatUsername.textContent = chat.other_username;
                    if (chatMood) chatMood.textContent = `${moodEmoji} ${chat.other_mood}`;
                }
            }
        } catch (error) {
            console.error('Error loading chat info:', error);
        }
    },
    
    async loadMessages() {
        if (AppState.isLoadingMessages) return;
        AppState.isLoadingMessages = true;
        
        try {
            const data = await API.getChatMessages(AppState.currentChatId);
            
            if (data.success) {
                this.displayMessages(data.data.messages);
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        } finally {
            AppState.isLoadingMessages = false;
        }
    },
    
    displayMessages(messages) {
        const container = document.getElementById('messagesContainer');
        if (!container) return;
        
        const wasAtBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 100;
        
        container.innerHTML = '';
        
        if (messages.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: var(--text-secondary); margin-top: 20px;">No messages yet. Start the conversation! 💬</p>';
            return;
        }
        
        messages.forEach(msg => {
            const messageDiv = document.createElement('div');
            const isSent = msg.sender_id == AppState.currentUser.user_id;
            messageDiv.className = `message ${isSent ? 'message-sent' : 'message-received'}`;
            
            const timestamp = new Date(msg.sent_at).toLocaleString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            
            let content = msg.message_text;
            
            if (isSent) {
                content += `
                    <div class="message-meta">
                        ${timestamp}
                        <button onclick="App.deleteMessage(${msg.message_id})" style="margin-left: 8px; background: transparent; border: none; color: inherit; cursor: pointer; opacity: 0.7;">🗑️</button>
                    </div>
                `;
            } else {
                content += `<div class="message-meta">${msg.username} • ${timestamp}</div>`;
            }
            
            messageDiv.innerHTML = content;
            container.appendChild(messageDiv);
        });
        
        if (wasAtBottom) {
            container.scrollTop = container.scrollHeight;
        }
    },
    
    async sendMessage() {
        if (this.isBlocked || this.isBlockedByThem) {
            alert('❌ Cannot send messages. User is blocked.');
            return;
        }
        
        const messageInput = document.getElementById('messageInput');
        const text = messageInput?.value.trim();
        
        if (!text) return;
        
        try {
            const data = await API.sendMessage(AppState.currentChatId, text);
            
            if (data.success) {
                messageInput.value = '';
                messageInput.style.height = 'auto';
                
                // Auto-refresh messages
                await this.loadMessages();
            } else {
                alert('❌ ' + (data.message || 'Failed to send message'));
            }
        } catch (error) {
            alert('❌ Failed to send message');
        }
    }
};

// ============================================
// GROUP CHAT MODULE (WITH PRIVATE GROUP RESTRICTION)
// ============================================
const GroupChatModule = {
    isAdmin: false,
    isPrivateGroup: false,
    
    async init() {
        const isLoggedIn = await Auth.checkSession();
        if (!isLoggedIn) {
            window.location.href = 'index.php';
            return;
        }
        
        AppState.currentGroupId = getUrlParam('id');
        if (!AppState.currentGroupId) {
            window.location.href = 'groups.php';
            return;
        }
        
        this.setupUI();
        await this.loadGroupInfo();
        this.loadMessages();
        
        // Auto-refresh messages every 3 seconds
        AppState.messageRefreshInterval = setInterval(() => {
            this.loadMessages();
        }, 3000);
    },
    
    setupUI() {
        const backBtn = document.getElementById('backBtn');
        const groupMenuBtn = document.getElementById('groupMenuBtn');
        const groupMenu = document.getElementById('groupMenu');
        const viewMembersBtn = document.getElementById('viewMembersBtn');
        const leaveGroupBtn = document.getElementById('leaveGroupBtn');
        const deleteGroupBtn = document.getElementById('deleteGroupBtn');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        
        if (backBtn) {
            backBtn.addEventListener('click', () => {
                window.location.href = 'groups.php';
            });
        }
        
        if (groupMenuBtn && groupMenu) {
            groupMenuBtn.addEventListener('click', () => {
                groupMenu.classList.toggle('hidden');
            });
            
            document.addEventListener('click', (e) => {
                if (!groupMenuBtn.contains(e.target) && !groupMenu.contains(e.target)) {
                    groupMenu.classList.add('hidden');
                }
            });
        }
        
        if (viewMembersBtn) {
            viewMembersBtn.addEventListener('click', () => this.openMembersModal());
        }
        
        if (leaveGroupBtn) {
            leaveGroupBtn.addEventListener('click', () => App.leaveGroup());
        }
        
        if (deleteGroupBtn) {
            deleteGroupBtn.addEventListener('click', () => App.deleteGroup());
        }
        
        if (messageInput) {
            messageInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });
            
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });
        }
        
        if (sendBtn) {
            sendBtn.addEventListener('click', () => this.sendMessage());
        }
    },
    
    async loadGroupInfo() {
        try {
            const data = await API.getGroupsList();
            
            if (data.success) {
                const group = data.data.my_groups.find(g => g.group_id == AppState.currentGroupId);
                if (group) {
                    const groupName = document.getElementById('groupName');
                    const groupMembers = document.getElementById('groupMembers');
                    const deleteGroupBtn = document.getElementById('deleteGroupBtn');
                    
                    if (groupName) groupName.textContent = group.group_name;
                    if (groupMembers) groupMembers.textContent = `👥 ${group.member_count} members • ${group.group_type}`;
                    
                    this.isAdmin = group.is_admin;
                    this.isPrivateGroup = group.group_type === 'private';
                    
                    if (deleteGroupBtn && this.isAdmin) {
                        deleteGroupBtn.classList.remove('hidden');
                    }
                }
            }
        } catch (error) {
            console.error('Error loading group info:', error);
        }
    },
    
    async openMembersModal() {
        const modal = document.getElementById('membersModal');
        if (!modal) return;
        
        modal.classList.remove('hidden');
        
        try {
            const data = await API.getGroupMembers(AppState.currentGroupId);
            
            if (data.success) {
                this.displayMembers(data.data.members, data.data.is_admin);
            }
        } catch (error) {
            console.error('Error loading members:', error);
        }
    },
    
    displayMembers(members, isAdmin) {
        const membersList = document.getElementById('membersList');
        if (!membersList) return;
        
        membersList.innerHTML = '';
        
        members.forEach(member => {
            const memberDiv = document.createElement('div');
            memberDiv.style.cssText = 'padding: 12px; background: var(--bg-tertiary); border-radius: 8px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;';
            
            const moodEmoji = getMoodEmoji(member.current_mood);
            const genderIcons = { 'male': '👨', 'female': '👩', 'other': '🧑' };
            const genderIcon = genderIcons[member.gender] || '👤';
            const isCurrentUser = member.user_id == AppState.currentUser.user_id;
            
            let content = `
                <div>
                    <div style="font-weight: 600;">${member.username} ${isCurrentUser ? '(You)' : ''}</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">
                        ${genderIcon} ${member.gender} • ${moodEmoji} ${member.current_mood}
                        ${member.is_admin ? ' • ⭐ Admin' : ''}
                    </div>
                </div>
            `;
            
            // ONLY SHOW REMOVE BUTTON IN PRIVATE GROUPS
            if (isAdmin && !isCurrentUser && !member.is_admin && this.isPrivateGroup) {
                content += `<button class="btn-reject" onclick="App.removeMember(${member.user_id})">Remove</button>`;
            }
            
            memberDiv.innerHTML = content;
            membersList.appendChild(memberDiv);
        });
    },
    
    async loadMessages() {
        if (AppState.isLoadingMessages) return;
        AppState.isLoadingMessages = true;
        
        try {
            const data = await API.getGroupMessages(AppState.currentGroupId);
            
            if (data.success) {
                this.displayMessages(data.data.messages);
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        } finally {
            AppState.isLoadingMessages = false;
        }
    },
    
    displayMessages(messages) {
        const container = document.getElementById('messagesContainer');
        if (!container) return;
        
        const wasAtBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 100;
        
        container.innerHTML = '';
        
        if (messages.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: var(--text-secondary); margin-top: 20px;">No messages yet. Start the conversation! 💬</p>';
            return;
        }
        
        messages.forEach(msg => {
            const messageDiv = document.createElement('div');
            const isSent = msg.sender_id == AppState.currentUser.user_id;
            messageDiv.className = `message ${isSent ? 'message-sent' : 'message-received'}`;
            
            const timestamp = new Date(msg.sent_at).toLocaleString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            
            messageDiv.innerHTML = `
                ${msg.message_text}
                <div class="message-meta">${isSent ? '' : msg.username + ' • '}${timestamp}</div>
            `;
            
            container.appendChild(messageDiv);
        });
        
        if (wasAtBottom) {
            container.scrollTop = container.scrollHeight;
        }
    },
    
    async sendMessage() {
        const messageInput = document.getElementById('messageInput');
        const text = messageInput?.value.trim();
        
        if (!text) return;
        
        try {
            const data = await API.sendGroupMessage(AppState.currentGroupId, text);
            
            if (data.success) {
                messageInput.value = '';
                messageInput.style.height = 'auto';
                
                // Auto-refresh messages
                await this.loadMessages();
            } else {
                alert('❌ ' + (data.message || 'Failed to send message'));
            }
        } catch (error) {
            alert('❌ Failed to send message');
        }
    }
};

// ============================================
// PROFILE MODULE
// ============================================
const Profile = {
    currentMood: 'Normal',
    
    async init() {
        const isLoggedIn = await Auth.checkSession();
        if (!isLoggedIn) {
            window.location.href = 'index.php';
            return;
        }
        
        await this.loadProfile();
        this.setupUI();
    },
    
    async loadProfile() {
        try {
            const data = await API.getProfile();
            
            if (data.success) {
                const user = data.data.user;
                
                const profileUsername = document.getElementById('profileUsername');
                const profileEmail = document.getElementById('profileEmail');
                const profileGender = document.getElementById('profileGender');
                const profileDOB = document.getElementById('profileDOB');
                
                if (profileUsername) profileUsername.textContent = user.username;
                if (profileEmail) profileEmail.textContent = user.email;
                
                if (profileGender) {
                    const genderIcons = { 'male': '👨 Male', 'female': '👩 Female', 'other': '🧑 Other' };
                    profileGender.textContent = genderIcons[user.gender] || user.gender;
                }
                
                if (profileDOB) {
                    const date = new Date(user.date_of_birth);
                    profileDOB.textContent = date.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                }
                
                this.currentMood = user.current_mood;
                this.updateMoodButtons();
            }
        } catch (error) {
            console.error('Error loading profile:', error);
        }
    },
    
    setupUI() {
        const moodButtons = document.querySelectorAll('.mood-btn');
        const logoutBtn = document.getElementById('logoutBtn');
        
        moodButtons.forEach(btn => {
            btn.addEventListener('click', async () => {
                const mood = btn.dataset.mood;
                
                try {
                    const data = await API.updateMood(mood);
                    
                    if (data.success) {
                        this.currentMood = mood;
                        this.updateMoodButtons();
                        alert(`✅ Mood updated to ${mood}`);
                        
                        // Auto-refresh profile
                        await this.loadProfile();
                    }
                } catch (error) {
                    alert('❌ Failed to update mood');
                }
            });
        });
        
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => Auth.handleLogout());
        }
    },
    
    updateMoodButtons() {
        const moodButtons = document.querySelectorAll('.mood-btn');
        moodButtons.forEach(btn => {
            if (btn.dataset.mood === this.currentMood) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }
};

// ============================================
// MAIN APP CONTROLLER (WITH ALL NEW METHODS)
// ============================================
const App = {
    async init() {
        AppState.currentPage = getCurrentPage();
        
        // Clear existing intervals
        if (AppState.messageRefreshInterval) clearInterval(AppState.messageRefreshInterval);
        if (AppState.listRefreshInterval) clearInterval(AppState.listRefreshInterval);
        
        // Route to appropriate module
        switch (AppState.currentPage) {
            case 'login':
            case 'signup':
            case 'forgot-password':
                Auth.initAuthPage();
                break;
            case 'home':
                await Home.init();
                break;
            case 'groups':
                await Groups.init();
                break;
            case 'requests':
                await Requests.init();
                break;
            case 'profile':
                await Profile.init();
                break;
            case 'chat':
                await ChatModule.init();
                break;
            case 'group':
                await GroupChatModule.init();
                break;
        }
    },
    
    // ============================================
    // GLOBAL ACTION METHODS (WITH AUTO-REFRESH)
    // ============================================
    
    filterByMood(mood) {
        // Update active button
        document.querySelectorAll('.mood-filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
        
        // Store current mood filter
        Home.currentMoodFilter = mood;
        
        // Clear search input
        const searchInput = document.getElementById('moodSearchInput');
        if (searchInput) searchInput.value = '';
        
        // Load users for selected mood (WORKS WITHOUT SEARCH)
        Home.loadMoodSearch(mood, '');
    },
    
    closeMoodSearch() {
        const overlay = document.getElementById('moodSearchOverlay');
        if (overlay) {
            overlay.classList.add('hidden');
        }
        
        // Reset mood filter
        Home.currentMoodFilter = '';
        document.querySelectorAll('.mood-filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector('.mood-filter-btn[data-mood=""]')?.classList.add('active');
    },
    
    async sendChatRequest(userId) {
        try {
            const data = await API.sendChatRequest(userId);
            alert(data.success ? '✅ ' + data.message : '❌ ' + data.message);
            
            if (data.success) {
                const searchInput = document.getElementById('moodSearchInput');
                if (searchInput) searchInput.value = '';
                
                // Auto-refresh search results
                if (Home.currentMoodFilter !== undefined) {
                    await Home.loadMoodSearch(Home.currentMoodFilter);
                }
            }
        } catch (error) {
            alert('❌ Failed to send request');
        }
    },
    
    async respondToChatRequest(requestId, action) {
        try {
            const data = await API.respondToChatRequest(requestId, action);
            
            if (data.success) {
                // Auto-refresh without page reload
                if (AppState.currentPage === 'home') {
                    await Home.loadChatList();
                    await Home.updateNotificationBadges();
                } else if (AppState.currentPage === 'requests') {
                    await Requests.loadRequests();
                    await Requests.updateNotificationBadges();
                }
                
                if (action === 'accept') {
                    alert('✅ Request accepted! Chat is now available.');
                }
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to respond');
        }
    },
    
    async joinGroup(groupId, event) {
        if (event) event.stopPropagation();
        
        try {
            const data = await API.joinGroup(groupId);
            alert(data.success ? '✅ ' + data.message : '❌ ' + data.message);
            
            if (data.success) {
                // Auto-refresh groups list
                await Groups.loadGroupsList();
            }
        } catch (error) {
            alert('❌ Failed to join group');
        }
    },
    
    async respondToJoinRequest(requestId, action) {
        try {
            const data = await API.respondToJoinRequest(requestId, action);
            
            if (data.success) {
                // Auto-refresh without page reload
                if (AppState.currentPage === 'groups') {
                    await Groups.loadGroupsList();
                    await Groups.updateNotificationBadges();
                } else if (AppState.currentPage === 'requests') {
                    await Requests.loadRequests();
                    await Requests.updateNotificationBadges();
                }
                alert('✅ ' + data.message);
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to respond');
        }
    },
    
    async deleteMessage(messageId) {
        if (!confirm('Delete this message?')) return;
        
        try {
            const data = await API.deleteMessage(messageId);
            
            if (data.success) {
                // Auto-refresh messages
                await ChatModule.loadMessages();
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to delete message');
        }
    },
    
    async clearChat() {
        if (!confirm('Clear all messages in this chat?')) return;
        
        try {
            const data = await API.clearChat(AppState.currentChatId);
            
            if (data.success) {
                alert('✅ Chat cleared');
                // Auto-refresh messages
                await ChatModule.loadMessages();
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to clear chat');
        }
    },
    
    async removeUser() {
        if (!confirm('Remove this user from your chat list? This will delete all messages.')) return;
        
        try {
            const data = await API.removeUser(AppState.currentChatId);
            
            if (data.success) {
                alert('✅ User removed');
                window.location.href = 'home.php';
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to remove user');
        }
    },
    
    async toggleBlockUser() {
        const action = ChatModule.isBlocked ? 'unblock' : 'block';
        const confirmMsg = action === 'block' 
            ? 'Are you sure you want to block this user? They will not be able to send you messages.' 
            : 'Are you sure you want to unblock this user?';
        
        if (!confirm(confirmMsg)) return;
        
        try {
            const data = await API.blockUser(AppState.currentChatId, action);
            
            if (data.success) {
                alert('✅ ' + data.message);
                
                // Auto-refresh UI without page reload
                await ChatModule.checkBlockStatus();
                await ChatModule.loadMessages();
                
                // Update chat list if exists
                if (typeof Home !== 'undefined' && Home.loadChatList) {
                    await Home.loadChatList();
                }
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to ' + action + ' user');
        }
    },
    
    async removeMember(userId) {
        if (!confirm('Remove this member from the group? (Only works in private groups)')) return;
        
        try {
            const data = await API.removeMember(AppState.currentGroupId, userId);
            
            if (data.success) {
                alert('✅ Member removed');
                // Auto-refresh member list
                await GroupChatModule.openMembersModal();
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to remove member');
        }
    },
    
    async leaveGroup() {
        if (!confirm('Are you sure you want to leave this group?')) return;
        
        try {
            const data = await API.leaveGroup(AppState.currentGroupId);
            
            if (data.success) {
                alert('✅ Left group');
                window.location.href = 'groups.php';
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to leave group');
        }
    },
    
    async deleteGroup() {
        if (!confirm('Are you sure you want to DELETE this group? This cannot be undone!')) return;
        
        try {
            const data = await API.deleteGroup(AppState.currentGroupId);
            
            if (data.success) {
                alert('✅ Group deleted');
                window.location.href = 'groups.php';
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            alert('❌ Failed to delete group');
        }
    },
    
    closeMembersModal() {
        const modal = document.getElementById('membersModal');
        if (modal) modal.classList.add('hidden');
    }
};

// Make App globally accessible
window.App = App;

// ============================================
// INITIALIZE ON PAGE LOAD
// ============================================
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => App.init());
} else {
    App.init();
}