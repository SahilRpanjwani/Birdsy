<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Explore - Birdsy</title>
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
            --red: #ef4444;
            --green: #10b981;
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
            grid-template-columns: 250px 1fr 350px;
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
        
        .tweet-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-lg);
            padding: 0.75rem;
            font-weight: 700;
            font-size: 1rem;
            width: 90%;
            margin: 1rem 0;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .tweet-btn:hover {
            background-color: var(--primary-hover);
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
        
        .explore-tabs {
            display: flex;
            background-color: #f1f5f9;
            border-radius: var(--radius-md);
            padding: 0.25rem;
            margin-top: 1rem;
        }
        
        .explore-tab {
            background: transparent;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            color: var(--text-secondary);
            transition: all 0.2s ease;
            border-radius: var(--radius-sm);
        }
        
        .explore-tab.active {
            background-color: var(--card-bg);
            color: var(--primary);
            box-shadow: var(--shadow);
        }
        
        .section-block {
            background-color: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
        }
        
        .trending-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }
        
        .trending-item {
            background-color: var(--card-bg);
            padding: 1.25rem;
            border-radius: var(--radius-md);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid var(--border);
        }
        
        .trending-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .trending-rank {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }
        
        .trending-info {
            display: flex;
            flex-direction: column;
        }
        
        .trending-topic {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: var(--text-primary);
        }
        
        .trending-topic:hover {
            text-decoration: underline;
            cursor: pointer;
        }
        
        .trending-stats {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }
        
        .trending-badge {
            display: inline-block;
            background-color: #fee2e2;
            color: #dc2626;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-sm);
            margin-top: 0.5rem;
        }
        
        /* Right Sidebar Styles */
        .right-sidebar {
            position: sticky;
            top: 1rem;
            height: calc(100vh - 2rem);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .search-bar {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            font-size: 0.95rem;
            background-color: var(--card-bg);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 1rem center;
            box-shadow: var(--shadow);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .follow-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .follow-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border-radius: var(--radius-md);
            transition: background-color 0.2s;
        }
        
        .follow-item:hover {
            background-color: #f8fafc;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
        }
        
        .user-info {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 0.1rem;
        }
        
        .user-username {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        
        .follow-btn {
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
        
        .follow-btn:hover {
            background-color: var(--primary-hover);
        }
        
        .follow-btn.following {
            background-color: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }
        
        .follow-btn.following:hover {
            background-color: #fee2e2;
            color: var(--red);
            border-color: #fecaca;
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
        
        /* Responsive Styles */
        @media (max-width: 1200px) {
            .container {
                grid-template-columns: 80px 1fr 300px;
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
            
            .tweet-btn {
                width: auto;
                padding: 0.75rem;
                border-radius: 50%;
                font-size: 0;
            }
            
            .tweet-btn::before {
                content: "+";
                font-size: 1.5rem;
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
            .tweet-btn,
            .sidebar-profile {
                display: none;
            }
            
            .main-content {
                margin-bottom: 60px;
            }
            
            .right-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <img src="{{ asset('images/birdsyLogo.jpg') }}" alt="Birdsy Logo" class="logo-img" loading="lazy">
                <span>Birdsy</span>
            </div>
            
            <nav class="sidebar-menu">
                <a href="{{ route('tweets.index') }}" class="sidebar-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('explore') }}" class="sidebar-item active">
                    <i class="fas fa-search"></i>
                    <span>Explore</span>
                </a>
                <a href="{{ route('notifications.index') }}" class="sidebar-item">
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

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-item">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif
                @endauth
            </nav>

            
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
            @endauth
        </aside>

<!-- Main Content -->
<main class="main-content">
    <header class="header">
        <h2>Explore</h2>

    </header>

    <!-- Trending Section -->
    <section class="section-block">
        <h3 class="section-title">Trending Today</h3>
        <div class="trending-list">
            @foreach($trendingTopics as $topic)
            <article class="trending-item">
                <div class="trending-rank">Trending in {{ $topic->category ? $topic->category : 'Worldwide' }} · #{{ $loop->iteration }}</div>
                <div class="trending-info">
                    <h4 class="trending-topic">#{{ $topic->name }}</h4>
                    <p class="trending-stats">{{ number_format($topic->tweets_count) }} Tweets</p>
                </div>
                @if($topic->is_trending)
                <span class="trending-badge">🔥 Trending</span>
                @endif
            </article>
            @endforeach
        </div>
    </section>

    <!-- Only show pagination if it's a paginator instance -->
    @if(method_exists($trendingTopics, 'links'))
    <div class="pagination">
        {{ $trendingTopics->links() }}
    </div>
    @endif
</main>

        <!-- Right Sidebar -->
        <aside class="right-sidebar">
          <!--    <div class="search-bar">
                <input type="text" class="search-input" placeholder="Search Birdsy" aria-label="Search Birdsy">
            </div> -->
            
            <section class="section-block">
                <h3 class="section-title">Who to Follow</h3>
                <div class="follow-list">
                    @foreach($suggestedUsers as $user)
                    <article class="follow-item">
                        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}" 
                             class="user-avatar" alt="{{ $user->name }}" loading="lazy">
                        <div class="user-info">
                            <span class="user-name">{{ $user->name }}</span>
                            <span class="user-username">{{ $user->username }}</span>
                        </div>
                        <button class="follow-btn {{ auth()->user()->isFollowing($user) ? 'following' : '' }}" 
                                data-user-id="{{ $user->id }}"
                                aria-label="{{ auth()->user()->isFollowing($user) ? 'Unfollow' : 'Follow' }} {{ $user->name }}">
                            {{ auth()->user()->isFollowing($user) ? 'Following' : 'Follow' }}
                        </button>
                    </article>
                    @endforeach
                </div>
            </section>

            <section class="section-block">
                <h3 class="section-title">Trends for you</h3>
                <div class="trending-list">
                    @foreach ($trendingTopics->take(5) as $topic)
                    <article class="trending-item">
                        <div class="trending-info">
                            <h4 class="trending-topic">#{{ $topic->name }}</h4>
                            <p class="trending-stats">{{ number_format($topic->tweets_count) }} Tweets</p>
                        </div>
                    </article>
                    @endforeach
                    <a href="{{ route('explore') }}" style="color: var(--primary); text-decoration: none; font-size: 0.9rem; padding: 0.75rem; display: block; text-align: center;">Show more</a>
                </div>
            </section>
        </aside>
    </div>

    <script>
        // Follow button functionality
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('follow-btn')) {
                event.preventDefault();
                event.stopPropagation();

                const followBtn = event.target;
                const userId = followBtn.getAttribute('data-user-id');
                const isCurrentlyFollowing = followBtn.classList.contains('following');

                const endpoint = isCurrentlyFollowing
                    ? `/users/${userId}/unfollow`
                    : `/users/${userId}/follow`;

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        followBtn.textContent = data.isFollowing ? 'Following' : 'Follow';
                        followBtn.classList.toggle('following', data.isFollowing);
                        followBtn.setAttribute('aria-label', 
                            `${data.isFollowing ? 'Unfollow' : 'Follow'} ${followBtn.closest('.follow-item').querySelector('.user-name').textContent}`);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });

        // Tab switching functionality
        document.querySelectorAll('.explore-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.explore-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                // Here you would typically load content for the selected tab
            });
        });
    </script>
</body>
</html>