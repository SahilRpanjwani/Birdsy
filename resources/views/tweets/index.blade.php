<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Birdsy</title>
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
        
        /* Compose Tweet Styles */
        .compose-tweet {
            background-color: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }
        
        .compose-input {
            width: 100%;
            border: none;
            resize: none;
            font-size: 1rem;
            font-family: inherit;
            padding: 0.5rem;
            margin-bottom: 1rem;
            min-height: 80px;
        }
        
        .compose-input:focus {
            outline: none;
        }
        
        .compose-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .tweet-tools {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.25rem;
            color: var(--primary);
            padding: 0.5rem;
            border-radius: 50%;
            transition: background-color 0.2s;
        }
        
        .action-btn:hover {
            background-color: rgba(29, 161, 242, 0.1);
        }
        
        /* Tweet Feed Styles */
        .tweet {
            background-color: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            margin-bottom: 1rem;
            transition: transform 0.2s;
        }
        
        .tweet:hover {
            transform: translateY(-2px);
        }
        
        .tweet-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            position: relative;
        }
        
        .tweet-avatar-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
            border: 2px solid transparent;
            transition: border-color 0.2s;
        }
        
        .tweet:hover .tweet-avatar-img {
            border-color: var(--primary);
        }
        
        .tweet-user-info {
            flex: 1;
        }
        
        .tweet-name {
            font-weight: 700;
            margin-right: 0.5rem;
        }
        
        .tweet-username {
            color: var(--text-secondary);
            margin-right: 0.5rem;
        }
        
        .tweet-time {
            color: var(--text-secondary);
            font-size: 0.9rem;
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
        
        .tweet-content {
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .tweet-image-container {
            margin: 1rem 0;
            border-radius: var(--radius-md);
            overflow: hidden;
        }
        
        .tweet-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: var(--radius-md);
        }
        
        .tweet-actions {
            display: flex;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .action-btn:hover {
            color: var(--primary);
        }
        
        .action-btn.liked {
            color: var(--red);
        }
        
        .action-btn.retweeted {
            color: var(--green);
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
        
        .trending-section {
            background-color: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }
        
        .trending-header {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .trending-item {
            padding: 1rem 0;
            border-bottom: 1px solid var(--border);
        }
        
        .trending-item:last-child {
            border-bottom: none;
        }
        
        .trending-topic {
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: var(--text-primary);
        }
        
        .trending-topic:hover {
            text-decoration: underline;
            cursor: pointer;
        }
        
        .trending-tweets-count {
            color: var(--text-secondary);
            font-size: 0.9rem;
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
                <a href="{{ route('tweets.index') }}" class="sidebar-item active">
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
        <a href="{{ route('admin.dashboard') }}" class="sidebar-item admin-dashboard">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    @endif
@endauth

            </nav>

            
            <button class="tweet-btn">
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
        <main class="main-content">
            <header class="header">
                <h2>Home</h2>
            </header>

<div class="compose-tweet">
    <form id="tweet-form" action="{{ route('tweets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <textarea class="compose-input" name="content" placeholder="What's happening?" rows="3" aria-label="Compose a new tweet" required></textarea>
        <div class="compose-actions">
            <div class="tweet-tools">
                <label for="tweet-image" class="action-btn" aria-label="Upload image">
                    <i class="fas fa-image"></i>
                </label>
                <input type="file" id="tweet-image" name="image" accept="image/*" style="display: none;">
                <span id="selected-image-name" class="text-sm text-gray-500" aria-live="polite"></span>
            </div>
            <button type="submit" class="tweet-btn">Tweet</button>
        </div>
    </form>
</div>

            <div id="tweet-feed">
                @foreach ($tweets as $tweet)
                <article class="tweet">
                    <div class="tweet-content-wrapper" onclick="window.location='{{ route('tweets.show', $tweet) }}'">
                        <div class="tweet-header">
                            <div class="tweet-avatar">
                                <img src="{{ $tweet->user->avatar ? asset('storage/' . $tweet->user->avatar) : asset('images/default-avatar.png') }}" 
                                     alt="{{ $tweet->user->name }}'s Avatar" class="tweet-avatar-img" loading="lazy">
                            </div>
                            <div class="tweet-user-info">
                                <span class="tweet-name">{{ $tweet->user->name }}</span>
                                <span class="tweet-username">{{ $tweet->user->username }}</span>
                                <span class="tweet-time">· {{ $tweet->created_at->diffForHumans() }}</span>
                                
                                @auth
                                    @if(auth()->id() !== $tweet->user->id)
                                        <button id="follow-btn-{{ $tweet->user->id }}"
                                            class="follow-btn {{ auth()->user()->isFollowing($tweet->user) ? 'following' : '' }}"
                                            onclick="toggleFollow({{ $tweet->user->id }}, event)"
                                            aria-label="{{ auth()->user()->isFollowing($tweet->user) ? 'Unfollow' : 'Follow' }} {{ $tweet->user->name }}">
                                            {{ auth()->user()->isFollowing($tweet->user) ? 'Following' : 'Follow' }}
                                        </button>
                                    @endif
                                @endauth
                            </div>
                        </div>
                        <div class="tweet-content">
                            {{ $tweet->content }}
                        </div>

                        @if($tweet->image)
                            <div class="tweet-image-container">
                                <img src="{{ asset('storage/' . $tweet->image) }}" alt="Tweet image" class="tweet-image" loading="lazy">
                            </div>
                        @endif
                    </div>

                    <div class="tweet-actions">
                        <button class="action-btn comment-btn" 
                                onclick="window.location='{{ route('tweets.show', $tweet->id) }}'"
                                aria-label="Comment on tweet">
                            <i class="far fa-comment"></i>
                            <span class="comments-count">{{ $tweet->comments_count }}</span>
                        </button>

                        <button class="action-btn retweet-btn {{ auth()->check() && $tweet->retweets->contains('user_id', auth()->id()) ? 'retweeted' : '' }}" 
                                data-tweet-id="{{ $tweet->id }}"
                                aria-label="Retweet">
                            <i class="fas fa-retweet"></i>
                            <span class="retweets-count">{{ $tweet->retweets_count ?? 0 }}</span>
                        </button>

                        <button class="action-btn like-btn {{ auth()->check() && $tweet->likes->contains('user_id', auth()->id()) ? 'liked' : '' }}" 
                                data-tweet-id="{{ $tweet->id }}" 
                                aria-label="Like tweet">
                            <i class="{{ auth()->check() && $tweet->likes->contains('user_id', auth()->id()) ? 'fas' : 'far' }} fa-heart"></i>
                            <span class="likes-count">{{ $tweet->likes_count }}</span>
                        </button>

                        {{--      <button class="action-btn share-btn" aria-label="Share tweet">
                            <i class="fas fa-share"></i>
                        </button> --}}
                    </div>
                </article>
                @endforeach
            </div>
        </main>

        <!-- Right Sidebar -->
        <aside class="right-sidebar">
           <!-- <div class="search-bar">
                <input type="text" class="search-input" placeholder="Search Birdsy" aria-label="Search Birdsy">
            </div>-->
            
            <div class="trending-section">
                <h3 class="trending-header">Trends for you</h3>
                @foreach ($trendingTopics as $topic)
                    <div class="trending-item">
                        <div class="trending-topic">#{{ $topic->name }}</div>
                        <div class="trending-tweets-count">{{ $topic->count }} Tweets</div>
                    </div>
                @endforeach
                <a href="{{ route('explore') }}" class="text-primary text-sm p-2 block">Show more</a>
            </div>
        </aside>
    </div>

    <script type="module" src="{{ asset('js/birdsy.js') }}"></script>
    <script>
    const tweetStoreUrl = "{{ route('tweets.store') }}";
</script>

<script>
    

        // Follow button functionality
        function toggleFollow(userId, event) {
            event.preventDefault();
            event.stopPropagation();

            const followBtn = document.getElementById(`follow-btn-${userId}`);
            const isCurrentlyFollowing = followBtn.textContent.trim() === 'Following';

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
                        `${data.isFollowing ? 'Unfollow' : 'Follow'} ${followBtn.closest('.tweet-user-info').querySelector('.tweet-name').textContent}`);
                }
            })
            .catch(error => console.error('Error:', error));
        }

</script>

</body>

</html>