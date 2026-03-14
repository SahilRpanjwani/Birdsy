<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twitter Clone Sidebar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Chirp', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #fff;
        }
        
        .sidebar {
            width: 275px;
            height: 100vh;
            padding: 0 12px;
            position: fixed;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-logo {
            padding: 16px;
        }
        
        .sidebar-logo svg {
            width: 28px;
            height: 28px;
            fill: #1d9bf0;
        }
        
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            margin-top: 8px;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin: 4px 0;
            border-radius: 9999px;
            text-decoration: none;
            color: #0f1419;
            font-weight: 700;
            font-size: 20px;
            transition: background-color 0.2s;
        }
        
        .sidebar-item:hover {
            background-color: #e8f5fe;
        }
        
        .sidebar-item.active {
            color: #1d9bf0;
        }
        
        .sidebar-item i {
            margin-right: 16px;
            font-size: 26px;
        }
        
        .sidebar-item span {
            display: inline-block;
        }
        
        .tweet-btn {
            background-color: #1d9bf0;
            color: white;
            border: none;
            border-radius: 9999px;
            padding: 16px;
            font-weight: 700;
            font-size: 17px;
            width: 90%;
            margin: 16px 0;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .tweet-btn:hover {
            background-color: #1a8cd8;
        }
        
        .sidebar-profile {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-top: auto;
            margin-bottom: 12px;
            border-radius: 9999px;
            transition: background-color 0.2s;
            cursor: pointer;
        }
        
        .sidebar-profile:hover {
            background-color: #f7f7f7;
        }
        
        .sidebar-profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .sidebar-profile-info {
            margin-left: 12px;
            margin-right: 12px;
            flex-grow: 1;
        }
        
        .sidebar-profile-name {
            font-weight: 700;
            font-size: 15px;
        }
        
        .sidebar-profile-handle {
            color: #536471;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <g><path d="M23.643 4.937c-.835.37-1.732.62-2.675.733.962-.576 1.7-1.49 2.048-2.578-.9.534-1.897.922-2.958 1.13-.85-.904-2.06-1.47-3.4-1.47-2.572 0-4.658 2.086-4.658 4.66 0 .364.042.718.12 1.06-3.873-.195-7.304-2.05-9.602-4.868-.4.69-.63 1.49-.63 2.342 0 1.616.823 3.043 2.072 3.878-.764-.025-1.482-.234-2.11-.583v.06c0 2.257 1.605 4.14 3.737 4.568-.392.106-.803.162-1.227.162-.3 0-.593-.028-.877-.082.593 1.85 2.313 3.198 4.352 3.234-1.595 1.25-3.604 1.995-5.786 1.995-.376 0-.747-.022-1.112-.065 2.062 1.323 4.51 2.093 7.14 2.093 8.57 0 13.255-7.098 13.255-13.254 0-.2-.005-.402-.014-.602.91-.658 1.7-1.477 2.323-2.41z"></path></g>
            </svg>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('tweets.index') }}" class="sidebar-item">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('explore') }}" class="sidebar-item">
                <i class="fas fa-search"></i>
                <span>Explore</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="sidebar-item">
                <i class="far fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="#" class="sidebar-item">
                <i class="far fa-envelope"></i>
                <span>Messages</span>
            </a>
            <a href="#" class="sidebar-item">
                <i class="far fa-bookmark"></i>
                <span>Bookmarks</span>
            </a>
            <a href="#" class="sidebar-item">
                <i class="fas fa-list-alt"></i>
                <span>Lists</span>
            </a>
            <a href="#" class="sidebar-item active">
                <i class="far fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="#" class="sidebar-item">
                <i class="fas fa-ellipsis-h"></i>
                <span>More</span>
            </a>
        </div>
        
        <button class="tweet-btn">
            <span>Tweet</span>
        </button>
        
        <div class="sidebar-profile">
            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                 class="sidebar-profile-img">
            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-profile-handle">@{{ auth()->user()->username }}</div>
            </div>
            <i class="fas fa-ellipsis-h"></i>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tweet button functionality
            const tweetBtn = document.querySelector('.tweet-btn');
            
            if (tweetBtn) {
                tweetBtn.addEventListener('click', function() {
                    window.location.href = '/compose/tweet';
                });
            }
        });
    </script>
</body>
</html>