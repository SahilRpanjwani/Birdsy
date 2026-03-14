<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - Birdsy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1DA1F2;
            --primary-hover: #0d8bcf;
            --background: #f7f9fc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--background);
            color: var(--text-primary);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem;
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 1.5rem;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: sticky;
            top: 1rem;
            height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
            padding-right: 1rem;
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .logo-img {
            height: 40px;
            width: auto;
        }
        
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex-grow: 1;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: var(--radius-lg);
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
            position: relative;
        }
        
        .sidebar-item:hover {
            background-color: #e8f5fe;
            color: var(--primary);
        }
        
        .sidebar-item.active {
            color: var(--primary);
            font-weight: 700;
        }
        
        .sidebar-item i {
            margin-right: 1rem;
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }
        
        .unread-badge {
            background-color: var(--primary);
            color: white;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: auto;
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
        
        /* Main Content Styles */
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .header {
            background-color: var(--card-bg);
            padding: 1rem 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }
        
        .header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        /* Notification Styles */
        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .notification-item {
            background-color: var(--card-bg);
            padding: 1.25rem;
            border-radius: var(--radius-md);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .notification-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .notification-unread {
            background-color: rgba(29, 161, 242, 0.1);
            border-left: 3px solid var(--primary);
        }
        
        .notification-content {
            flex-grow: 1;
            font-size: 0.95rem;
        }
        
        .mark-read-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-lg);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .mark-read-btn:hover {
            background-color: var(--primary-hover);
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }
        
        .pagination a {
            color: var(--primary);
            text-decoration: none;
            margin: 0 0.5rem;
            padding: 0.5rem 0.75rem;
            border-radius: var(--radius-sm);
        }
        
        .pagination a:hover {
            background-color: #e0f2fe;
        }
        
        .pagination .active a {
            background-color: var(--primary);
            color: white;
        }
        
        @media (max-width: 1200px) {
            .container {
                grid-template-columns: 80px 1fr;
            }
            
            .sidebar-item span {
                display: none;
            }
            
            .sidebar-item i {
                margin-right: 0;
                font-size: 1.5rem;
            }
            
            .sidebar-logo span {
                display: none;
            }
            
            .sidebar-profile-info {
                display: none;
            }
        }
        
        @media (max-width: 992px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: auto;
                flex-direction: row;
                background-color: var(--card-bg);
                border-top: 1px solid var(--border);
                z-index: 100;
                padding: 0.5rem;
            }
            
            .sidebar-menu {
                flex-direction: row;
                justify-content: space-around;
                flex-grow: 1;
            }
            
            .sidebar-logo,
            .sidebar-profile {
                display: none;
            }
            
            .main-content {
                margin-bottom: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <img src="{{ asset('images/birdsyLogo.jpg') }}" alt="Birdsy Logo" class="logo-img">
                <span>Birdsy</span>
            </div>
            
            <nav class="sidebar-menu">
                <a href="{{ route('tweets.index') }}" class="sidebar-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('explore') }}" class="sidebar-item">
                    <i class="fas fa-search"></i>
                    <span>Explore</span>
                </a>
                <a href="{{ route('notifications.index') }}" class="sidebar-item active">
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
                <a href="{{ route('messages.index') }}" class="sidebar-item">
                    <i class="far fa-envelope"></i>
                    <span>Messages</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="sidebar-item">
                    <i class="far fa-user"></i>
                    <span>Profile</span>
                </a>
            </nav>
            
            @auth
                <div class="sidebar-profile">
                    <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                         class="sidebar-profile-img">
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
        <main class="main-content">
            <header class="header">
                <h2>Notifications</h2>
            </header>

            <div class="notification-list">
                @forelse ($notifications as $notification)
                    <div class="notification-item {{ is_null($notification->read_at) ? 'notification-unread' : '' }}">
                        <div class="notification-content">
                            {{ $notification->data['message'] }}
                            @if (is_null($notification->read_at))
                                <span class="unread-badge">New</span>
                            @endif
                        </div>
                        @if (is_null($notification->read_at))
                            <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="mark-read-btn">Mark as Read</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="notification-item">
                        <p>You have no notifications yet.</p>
                    </div>
                @endforelse
            </div>

            <div class="pagination">
                {{ $notifications->links() }}
            </div>
        </main>
    </div>

    <script>
        // Notification mark as read functionality
        document.querySelectorAll('.mark-read-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        _method: 'PATCH'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const notificationItem = form.closest('.notification-item');
                        notificationItem.classList.remove('notification-unread');
                        form.remove();
                        
                        // Update the unread count in the sidebar
                        const unreadBadge = document.querySelector('.sidebar-item.active .unread-badge');
                        if (unreadBadge) {
                            const currentCount = parseInt(unreadBadge.textContent);
                            if (currentCount > 1) {
                                unreadBadge.textContent = currentCount - 1;
                            } else {
                                unreadBadge.remove();
                            }
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });


        
    </script>
</body>
</html>