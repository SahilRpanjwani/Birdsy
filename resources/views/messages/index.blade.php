<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Messages | Birdsy</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1da1f2;
            --primary-color-dark: #1991db;
            --text-color: #0f1419;
            --text-gray: #536471;
            --border-color: #eff3f4;
            --bg-light: #f7f9f9;
            --bg-hover: #f7f7f7;
            --bg-active: #e8f5fe;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        
        body {
            background-color: white;
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .messages-sidebar {
            width: 275px;
            border-right: 1px solid var(--border-color);
            padding: 8px 12px;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: sticky;
            top: 0;
        }
        
        .sidebar-header {
            padding: 12px;
            display: flex;
            align-items: center;
            margin-bottom: 16px;
        }
        
        .sidebar-header img {
            width: 40px;
            height: 40px;
            margin-right: 12px;
        }
        
        .sidebar-nav {
            flex-grow: 1;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin: 4px 0;
            border-radius: 9999px;
            text-decoration: none;
            color: var(--text-color);
            font-weight: 700;
            font-size: 20px;
            transition: background-color 0.2s;
        }
        
        .nav-item:hover {
            background-color: var(--bg-hover);
        }
        
        .nav-item.active {
            color: var(--primary-color);
        }
        
        .nav-item i {
            margin-right: 16px;
            font-size: 24px;
        }
        
        .unread-badge {
            background-color: var(--primary-color);
            color: white;
            border-radius: 9999px;
            padding: 0 6px;
            font-size: 12px;
            margin-left: 8px;
        }
        
        /* Main Content Styles */
        .messages-main {
            flex-grow: 1;
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            height: 100vh;
        }
        
        .conversations-panel {
            width: 350px;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
        }
        
        .panel-header {
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }
        
        .panel-header h2 {
            font-size: 20px;
            font-weight: 800;
        }
        
        .new-message-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 9999px;
            padding: 8px 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .new-message-btn:hover {
            background-color: var(--primary-color-dark);
        }
        
        .search-container {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
        }
        
        .search-box input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border-radius: 9999px;
            border: 1px solid var(--border-color);
            background-color: var(--bg-light);
            font-size: 15px;
        }
        
        .conversations-list {
            overflow-y: auto;
            flex-grow: 1;
        }
        
        .conversation-item {
            display: flex;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .conversation-item:hover {
            background-color: var(--bg-hover);
        }
        
        .conversation-item.active {
            background-color: var(--bg-active);
        }
        
        .conversation-avatar {
            position: relative;
            margin-right: 12px;
        }
        
        .conversation-avatar img {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 14px;
            height: 14px;
            background-color: #4CAF50;
            border-radius: 50%;
            border: 2px solid white;
        }
        
        .conversation-info {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .conversation-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        
        .conversation-name {
            font-weight: 800;
        }
        
        .conversation-time {
            font-size: 13px;
            color: var(--text-gray);
        }
        
        .conversation-preview {
            color: var(--text-gray);
            font-size: 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .sent-indicator {
            color: var(--text-gray);
        }
        
        .unread-indicator {
            width: 12px;
            height: 12px;
            background-color: var(--primary-color);
            border-radius: 50%;
            margin-left: 8px;
        }
        
        /* Message View Styles */
        .message-view {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .message-header {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .message-user-info {
            display: flex;
            align-items: center;
        }
        
        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            object-fit: cover;
        }
        
        .message-name {
            font-weight: 800;
        }
        
        .message-username {
            color: var(--text-gray);
            font-size: 14px;
        }
        
        .message-actions button {
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 20px;
            cursor: pointer;
        }
        
        .message-thread {
            flex-grow: 1;
            padding: 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        
        .messages-date-separator {
            text-align: center;
            margin: 16px 0;
            position: relative;
        }
        
        .messages-date-separator span {
            background-color: white;
            padding: 0 16px;
            position: relative;
            color: var(--text-gray);
            font-size: 14px;
        }
        
        .messages-date-separator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: var(--border-color);
            z-index: -1;
        }
        
        .message {
            display: flex;
            max-width: 75%;
            margin-bottom: 16px;
        }
        
        .message.sent {
            align-self: flex-end;
            justify-content: flex-end;
        }
        
        .message.received {
            align-self: flex-start;
        }
        
        .message-bubble-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin-right: 8px;
            align-self: flex-end;
        }
        
        .message-bubble {
            border-radius: 18px;
            padding: 12px 16px;
            position: relative;
        }
        
        .message.sent .message-bubble {
            background-color: var(--primary-color);
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .message.received .message-bubble {
            background-color: var(--bg-light);
            border-bottom-left-radius: 4px;
        }
        
        .message-content {
            margin-bottom: 4px;
            font-size: 15px;
            line-height: 1.4;
        }
        
        .message-time {
            font-size: 12px;
            text-align: right;
        }
        
        .message.sent .message-time {
            color: rgba(255, 255, 255, 0.8);
        }
        
        .message.received .message-time {
            color: var(--text-gray);
        }
        
        .message-composer {
            padding: 16px;
            border-top: 1px solid var(--border-color);
        }
        
        .message-form {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .message-input-container {
            flex-grow: 1;
            position: relative;
        }
        
        .message-input {
            width: 100%;
            border-radius: 9999px;
            padding: 12px 48px 12px 16px;
            border: 1px solid var(--border-color);
            background-color: var(--bg-light);
            font-size: 15px;
        }
        
        .message-tools {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            gap: 16px;
        }
        
        .message-tool-btn {
            background: none;
            border: none;
            color: var(--primary-color);
            cursor: pointer;
            font-size: 18px;
        }
        
        .send-message-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .send-message-btn:hover {
            background-color: var(--primary-color-dark);
        }
        
        /* Welcome Screen */
        .welcome-screen {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px;
        }
        
        .welcome-icon {
            font-size: 48px;
            color: var(--primary-color);
            margin-bottom: 24px;
        }
        
        .welcome-screen h3 {
            font-size: 24px;
            margin-bottom: 12px;
        }
        
        .welcome-screen p {
            color: var(--text-gray);
            margin-bottom: 24px;
            max-width: 350px;
            line-height: 1.5;
        }
        
        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            overflow: hidden;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .close-modal-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--text-gray);
        }
        
        .modal-body {
            padding: 16px;
        }
        
        .recipient-search {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .recipient-search label {
            margin-right: 12px;
            font-weight: bold;
        }
        
        .recipient-search input {
            flex: 1;
            padding: 8px;
            border: none;
            border-bottom: 2px solid var(--border-color);
            outline: none;
            font-size: 15px;
        }
        
        .mutual-followers-list h4 {
            margin-bottom: 16px;
            color: var(--text-gray);
            font-size: 16px;
        }
        
        .follower-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .follower-item:hover {
            background-color: var(--bg-hover);
        }
        
        .follower-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            object-fit: cover;
        }
        
        .follower-info {
            display: flex;
            flex-direction: column;
        }
        
        .follower-name {
            font-weight: bold;
        }
        
        .follower-username {
            color: var(--text-gray);
            font-size: 14px;
        }
        
        .no-mutual-followers {
            color: var(--text-gray);
            text-align: center;
            padding: 20px 0;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            margin-top: auto;
            border-radius: var(--radius-lg);
            transition: background-color 0.2s;
            cursor: pointer;
        }
        
        .sidebar-profile:hover {
            background-color: #f1f5f9;
        }
        
        .sidebar-profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 0.75rem;
        }
        
        .sidebar-profile-info {
            flex: 1;
        }
        
        .sidebar-profile-name {
            font-weight: 700;
            font-size: 0.95rem;
        }
        
        .sidebar-profile-handle {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }


    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="messages-sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/birdsyLogo.jpg') }}" alt="Birdsy Logo" class="logo-img" loading="lazy">
            <h1>Birdsy</h1>
        </div>
        
        <nav class="sidebar-nav">
            <a href="{{ route('tweets.index') }}" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('explore') }}" class="nav-item">
                <i class="fas fa-search"></i>
                <span>Explore</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="nav-item">
                <i class="far fa-bell"></i>
                <span>Notifications</span>
                @auth
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="unread-badge">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    @endif
                @endauth
            </a>
            <a href="{{ route('messages.index') }}" class="nav-item active">
                <i class="far fa-envelope"></i>
                <span>Messages</span>
                @auth
                    @if(auth()->user()->unreadMessages > 0)
                        <span class="unread-badge">
                            {{ auth()->user()->unreadMessages }}
                        </span>
                    @endif
                @endauth
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-item">
                <i class="far fa-user"></i>
                <span>Profile</span>
            </a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-item">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                @endif
            @endauth

        </nav>
        
        <button class="new-message-btn" style="margin: 16px 0;">
            <span>Tweet</span>
        </button>
        
        @auth
                <div class="sidebar-profile">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                         class="sidebar-profile-img" alt="Your avatar" loading="lazy">
                    <div class="sidebar-profile-info">
                        <div class="sidebar-profile-name">{{ auth()->user()->name }}</div>
                        <div class="sidebar-profile-handle">{{ auth()->user()->username }}</div>
                    </div>
                    <i class="fas fa-ellipsis-h"></i>
                </div>
            @else
                <p>User not logged in.</p>
            @endauth
    </aside>

    <!-- Main Content -->
    <main class="messages-main">
        <div class="conversations-panel">
            <div class="panel-header">
                <h2>Messages</h2>
                <button id="new-message-btn" class="new-message-btn">
                    <i class="fas fa-envelope"></i>
                    <span>New Message</span>
                </button>
            </div>

            <div class="search-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search direct messages" aria-label="Search direct messages">
                </div>
            </div>

            <div class="conversations-list">
                @forelse($conversations as $conversation)
                    @php
                        $otherUser = $conversation->otherParticipant;
                        $latestMessage = $conversation->latestMessage;
                        $hasUnread = $conversation->unread_count > 0;
                    @endphp
                    
                    @if($otherUser)
                        <div class="conversation-item {{ isset($activeConversation) && $activeConversation->id == $conversation->id ? 'active' : '' }} {{ $hasUnread ? 'unread' : '' }}"
                             data-conversation-id="{{ $conversation->id }}">
                            <div class="conversation-avatar">
                                <img src="{{ $otherUser->avatar ? asset('storage/' . $otherUser->avatar) : asset('images/default-avatar.png') }}" 
                                     alt="{{ $otherUser->name }}'s Avatar" loading="lazy">
                                @if($otherUser->isOnline())
                                    <span class="online-indicator"></span>
                                @endif
                            </div>
                            <div class="conversation-info">
                                <div class="conversation-header">
                                    <span class="conversation-name">{{ $otherUser->name }}</span>
                                    <span class="conversation-time">
                                        {{ $latestMessage && $latestMessage->created_at ? $latestMessage->created_at->diffForHumans() : '' }}
                                    </span>
                                </div>
                                <div class="conversation-preview">
                                    @if($latestMessage)
                                        @if($latestMessage->sender_id == auth()->id())
                                            <span class="sent-indicator">You: </span>
                                        @endif
                                        {{ Str::limit($latestMessage->content, 30) }}
                                    @else
                                        <span class="no-messages">No messages yet</span>
                                    @endif
                                </div>
                            </div>
                            @if($hasUnread)
                                <span class="unread-indicator"></span>
                            @endif
                        </div>
                    @endif
                @empty
                    <div class="welcome-screen" style="border: none;">
                        <div class="welcome-icon">
                            <i class="far fa-envelope"></i>
                        </div>
                        <h3>No conversations yet</h3>
                        <p>Start a new message with your mutual followers.</p>
                        <button id="welcome-new-message-btn" class="new-message-btn">
                            <i class="fas fa-envelope"></i>
                            <span>New Message</span>
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Message View -->
        <div class="message-view">
            @if(isset($activeConversation) && $activeConversation)
                @php
                    $otherUser = $activeConversation->otherParticipant;
                    $otherUserName = $otherUser->name ?? 'Unknown User';
                    $otherUserUsername = $otherUser->username ?? '';
                    $otherUserAvatar = $otherUser->avatar ?? null;
                @endphp
                
                <div class="message-header">
                    <div class="message-user-info">
                        <img src="{{ $otherUserAvatar ? asset('storage/' . $otherUserAvatar) : asset('images/default-avatar.png') }}"
                             alt="{{ $otherUserName }}'s Avatar" class="message-avatar" loading="lazy">
                        <div>
                            <span class="message-name">{{ $otherUserName }}</span>
                            <span class="message-username">{{ $otherUserUsername }}</span>
                        </div>
                    </div>
                    <div class="message-actions">
                        <button class="info-btn" aria-label="Conversation information">
                            <i class="fas fa-info-circle"></i>
                        </button>
                    </div>
                </div>
                
                <div class="message-thread" id="message-thread">
                    <div class="messages-date-separator">
                        <span>{{ now()->format('F j, Y') }}</span>
                    </div>
                    
                    @forelse($messages ?? [] as $message)
                        <div class="message {{ $message->sender_id == auth()->id() ? 'sent' : 'received' }}">
                            @if($message->sender_id != auth()->id())
                                <img src="{{ $otherUserAvatar ? asset('storage/' . $otherUserAvatar) : asset('images/default-avatar.png') }}"
                                     alt="{{ $otherUserName }}'s Avatar" class="message-bubble-avatar" loading="lazy">
                            @endif
                            <div class="message-bubble">
                                <div class="message-content">{{ $message->content }}</div>
                                <div class="message-time">{{ $message->created_at->format('h:i A') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="welcome-screen" style="border: none;">
                            <div class="welcome-icon">
                                <i class="far fa-comment-dots"></i>
                            </div>
                            <h3>No messages yet</h3>
                            <p>Send your first message to start the conversation!</p>
                        </div>
                    @endforelse
                </div>
                
                <div class="message-composer">
                    <form id="message-form" action="{{ route('messages.send', $activeConversation->id) }}" method="POST">
                        @csrf
                        <div class="message-input-container">
                            <input type="text" name="message" class="message-input" placeholder="Start a new message" aria-label="Type a message" autocomplete="off" required>
                            <div class="message-tools">
                                <button type="button" class="message-tool-btn" aria-label="Add emoji">
                                    <i class="far fa-smile"></i>
                                </button>
                                <button type="button" class="message-tool-btn" aria-label="Add image">
                                    <i class="far fa-image"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="send-message-btn" aria-label="Send message">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            @else
                <div class="welcome-screen">
                    <div class="welcome-icon">
                        <i class="far fa-envelope"></i>
                    </div>
                    <h3>Select a conversation</h3>
                    <p>Choose an existing conversation or start a new message with your mutual followers.</p>
                    <button id="welcome-new-message-btn" class="new-message-btn">
                        <i class="fas fa-envelope"></i>
                        <span>New Message</span>
                    </button>
                </div>
            @endif
        </div>
    </main>

    <!-- New Message Modal -->
    <div id="new-message-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>New Message</h3>
                <button class="close-modal-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="recipient-search">
                    <label for="recipient-search-input">To:</label>
                    <input type="text" id="recipient-search-input" placeholder="Search for people" aria-label="Search for people">
                </div>
                <div class="mutual-followers-list">
                    <h4>Mutual Followers</h4>
                    @forelse($mutualFollowers ?? [] as $follower)
                        <div class="follower-item" data-user-id="{{ $follower->id }}">
                            <img src="{{ $follower->avatar ? asset('storage/' . $follower->avatar) : asset('images/default-avatar.png') }}" 
                                 alt="{{ $follower->name }}'s Avatar" loading="lazy">
                            <div class="follower-info">
                                <span class="follower-name">{{ $follower->name }}</span>
                                <span class="follower-username">{{ $follower->username }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="no-mutual-followers">You don't have any mutual followers yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal functionality
            const newMessageBtn = document.getElementById('new-message-btn');
            const welcomeNewMessageBtn = document.getElementById('welcome-new-message-btn');
            const newMessageModal = document.getElementById('new-message-modal');
            const closeModalBtn = document.querySelector('.close-modal-btn');
            const followerItems = document.querySelectorAll('.follower-item');
            
            // Open modal when clicking new message button
            if (newMessageBtn) {
                newMessageBtn.addEventListener('click', function() {
                    newMessageModal.style.display = 'flex';
                });
            }
            
            // Open modal from welcome screen
            if (welcomeNewMessageBtn) {
                welcomeNewMessageBtn.addEventListener('click', function() {
                    newMessageModal.style.display = 'flex';
                });
            }
            
            // Close modal
            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', function() {
                    newMessageModal.style.display = 'none';
                });
            }
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === newMessageModal) {
                    newMessageModal.style.display = 'none';
                }
            });
            
            // Handle follower selection
            followerItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    window.location.href = `/messages/new/${userId}`;
                });
            });
            
            // Make conversation items clickable
            const conversationItems = document.querySelectorAll('.conversation-item');
            conversationItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    const conversationId = this.getAttribute('data-conversation-id');
                    window.location.href = `/messages/${conversationId}`;
                });
            });
            
            // Real-time messaging (placeholder for WebSockets)
            const messageForm = document.getElementById('message-form');
            if (messageForm) {
                messageForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const form = this;
                    const formData = new FormData(form);
                    const messageInput = form.querySelector('.message-input');
                    const message = messageInput.value.trim();
                    
                    if (!message) return;
                    
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            message: message
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Clear input
                            messageInput.value = '';
                            
                            // Add message to thread (will be replaced by WebSockets)
                            const messageThread = document.getElementById('message-thread');
                            const newMessage = document.createElement('div');
                            newMessage.className = 'message sent';
                            newMessage.innerHTML = `
                                <div class="message-bubble">
                                    <div class="message-content">${data.message.content}</div>
                                    <div class="message-time">${data.message.time}</div>
                                </div>
                            `;
                            messageThread.appendChild(newMessage);
                            
                            // Scroll to bottom
                            messageThread.scrollTop = messageThread.scrollHeight;
                        }
                    })
                    .catch(error => console.error('Error:', error));
                });
            }
            
            // Scroll message thread to bottom on load
            const messageThread = document.getElementById('message-thread');
            if (messageThread) {
                messageThread.scrollTop = messageThread.scrollHeight;
            }
            
            // Filter conversations with search
            const searchInput = document.querySelector('.search-box input');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const conversationItems = document.querySelectorAll('.conversation-item');
                    
                    conversationItems.forEach(function(item) {
                        const conversationName = item.querySelector('.conversation-name').textContent.toLowerCase();
                        const conversationPreview = item.querySelector('.conversation-preview').textContent.toLowerCase();
                        
                        if (conversationName.includes(searchTerm) || conversationPreview.includes(searchTerm)) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
            
            // Filter mutual followers in new message modal
            const recipientSearchInput = document.getElementById('recipient-search-input');
            if (recipientSearchInput) {
                recipientSearchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const followerItems = document.querySelectorAll('.follower-item');
                    
                    followerItems.forEach(function(item) {
                        const followerName = item.querySelector('.follower-name').textContent.toLowerCase();
                        const followerUsername = item.querySelector('.follower-username').textContent.toLowerCase();
                        
                        if (followerName.includes(searchTerm) || followerUsername.includes(searchTerm)) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>