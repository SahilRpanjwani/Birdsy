<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Twitter Clone</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --twitter-blue: #1DA1F2;
            --twitter-blue-dark: #1a91da;
            --twitter-black: #14171A;
            --twitter-dark-gray: #657786;
            --twitter-light-gray: #AAB8C2;
            --twitter-extra-light-gray: #E1E8ED;
            --twitter-background: #F5F8FA;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--twitter-background);
            color: var(--twitter-black);
            line-height: 1.4;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            min-height: 100vh;
            border-left: 1px solid var(--twitter-extra-light-gray);
            border-right: 1px solid var(--twitter-extra-light-gray);
        }
        
        /* Header */
        .header {
            position: sticky;
            top: 0;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            z-index: 10;
            border-bottom: 1px solid var(--twitter-extra-light-gray);
        }
        
        .header-content {
            display: flex;
            align-items: center;
            padding: 12px 15px;
        }
        
        .back-button {
            margin-right: 20px;
            color: var(--twitter-black);
            font-size: 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .profile-info {
            display: flex;
            flex-direction: column;
        }
        
        .profile-name {
            font-weight: 700;
            font-size: 18px;
        }
        
        .tweet-count {
            color: var(--twitter-dark-gray);
            font-size: 13px;
        }
        
        /* Profile Avatar */
        .profile-avatar-container {
            padding: 15px;
            position: relative;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            background-color: white;
            overflow: hidden;
        }
        
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Profile Action */
        .profile-action {
            display: flex;
            justify-content: flex-end;
            padding: 12px 15px;
            margin-bottom: 15px;
        }
        
        .follow-button {
            background-color: var(--twitter-black);
            color: white;
            border: none;
            border-radius: 9999px;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .follow-button:hover {
            background-color: rgba(20, 23, 26, 0.9);
        }
        
        /* Profile Details */
        .profile-details {
            padding: 0 15px;
            margin-bottom: 20px;
        }
        
        .user-name {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 2px;
        }
        
        .user-handle {
            font-size: 15px;
            color: var(--twitter-dark-gray);
            margin-bottom: 12px;
        }
        
        .user-bio {
            margin-bottom: 12px;
            font-size: 15px;
        }
        
        .user-metadata {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 12px;
            font-size: 14px;
            color: var(--twitter-dark-gray);
        }
        
        .metadata-item {
            display: flex;
            align-items: center;
            margin-right: 20px;
            margin-bottom: 8px;
        }
        
        .metadata-item i {
            margin-right: 4px;
            font-size: 16px;
        }
        
        /* Profile Stats */
        .profile-stats {
            display: flex;
            margin-bottom: 15px;
        }
        
        .stat-item {
            margin-right: 20px;
            cursor: pointer;
        }
        
        .stat-item:hover .stat-value,
        .stat-item:hover .stat-label {
            color: var(--twitter-blue);
        }
        
        .stat-value {
            font-weight: 700;
        }
        
        .stat-label {
            color: var(--twitter-dark-gray);
            font-size: 14px;
        }
        
        /* Tab Navigation */
        .profile-tabs {
            display: flex;
            border-bottom: 1px solid var(--twitter-extra-light-gray);
            margin-bottom: 10px;
        }
        
        .tab {
            flex: 1;
            text-align: center;
            padding: 15px 0;
            font-weight: 600;
            font-size: 15px;
            color: var(--twitter-dark-gray);
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .tab.active {
            color: var(--twitter-blue);
            border-bottom: 2px solid var(--twitter-blue);
        }
        
        /* Tweets */
        .tweets {
            border-top: 1px solid var(--twitter-extra-light-gray);
        }
        
        .tweet {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid var(--twitter-extra-light-gray);
        }
        
        .tweet-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .tweet-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        
        .tweet-content {
            flex: 1;
        }
        
        .tweet-header {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }
        
        .tweet-user-name {
            font-weight: 700;
            margin-right: 4px;
        }
        
        .tweet-user-handle, .tweet-time {
            color: var(--twitter-dark-gray);
            font-size: 14px;
        }
        
        .tweet-text {
            margin-bottom: 10px;
        }
        
        .tweet-actions {
            display: flex;
            justify-content: space-between;
            max-width: 425px;
            margin-top: 8px;
        }
        
        .tweet-action {
            display: flex;
            align-items: center;
            color: var(--twitter-dark-gray);
            font-size: 14px;
            cursor: pointer;
        }
        
        .tweet-action i {
            margin-right: 8px;
            font-size: 16px;
            transition: color 0.2s;
        }
        
        .tweet-action:hover .fa-comment {
            color: var(--twitter-blue);
        }
        
        .tweet-action:hover .fa-retweet {
            color: #17BF63;
        }
        
        .tweet-action:hover .fa-heart {
            color: #E0245E;
        }
        
        .tweet-action:hover .fa-share-alt {
            color: var(--twitter-blue);
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        
        .pagination-link {
            color: var(--twitter-blue);
            padding: 8px 12px;
            text-decoration: none;
            border: 1px solid var(--twitter-extra-light-gray);
            margin: 0 4px;
            border-radius: 4px;
        }
        
        .pagination-link.active {
            background-color: var(--twitter-blue);
            color: white;
        }
        
        .no-tweets {
            padding: 30px 15px;
            text-align: center;
            color: var(--twitter-dark-gray);
        }
        
        /* Following/Followers List */
        .connections-list {
            display: none;
            padding: 15px;
        }
        
        .connection-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--twitter-extra-light-gray);
        }
        
        .connection-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 12px;
            overflow: hidden;
        }
        
        .connection-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .connection-info {
            flex: 1;
        }
        
        .connection-name {
            font-weight: 700;
            margin-bottom: 2px;
        }
        
        .connection-handle {
            color: var(--twitter-dark-gray);
            font-size: 14px;
        }
        
        .connection-follow-button {
            background-color: var(--twitter-black);
            color: white;
            border: none;
            border-radius: 9999px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .connection-follow-button:hover {
            background-color: rgba(20, 23, 26, 0.9);
        }
        
        .connections-header {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid var(--twitter-extra-light-gray);
        }
        
        .connections-back-button {
            margin-right: 20px;
            color: var(--twitter-black);
            font-size: 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .connections-title {
            font-weight: 700;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <a href="javascript:history.back()" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="profile-info">
                    <div class="profile-name">{{ $user->name }}</div>
                    <div class="tweet-count">{{ $user->tweets_count }} Tweets</div>
                </div>
            </div>
        </div>
        
        <!-- Profile Avatar -->
        <div class="profile-avatar-container">
            <div class="profile-avatar">
                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}" 
                     alt="{{ $user->name }}'s profile picture" loading="lazy">
            </div>
        </div>
        
        <!-- Profile Action -->
        <div class="profile-action">
            <button class="follow-button">Follow</button>
        </div>
        
        <!-- Profile Details -->
        <div class="profile-details">
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-handle">{{ $user->username }}</div>
            
            <div class="user-bio">
                {{ $user->bio ?? 'Welcome to my Twitter profile!' }}
            </div>
            
            <div class="user-metadata">
                <div class="metadata-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $user->location ?? 'Earth' }}</span>
                </div>
                <div class="metadata-item">
                    <i class="fas fa-link"></i>
                    <span>{{ $user->website ?? '' }}</span>
                </div>
                <div class="metadata-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Joined {{ $user->created_at->format('F Y') }}</span>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="stat-item" id="following-stat">
                    <span class="stat-value">{{ $user->following_count }}</span>
                    <span class="stat-label">Following</span>
                </div>
                <div class="stat-item" id="followers-stat">
                    <span class="stat-value">{{ $user->followers_count }}</span>
                    <span class="stat-label">Followers</span>
                </div>
            </div>
        </div>
        
        <!-- Tab Navigation -->
        <div class="profile-tabs">
            <div class="tab active" data-tab="tweets">Tweets</div>
        </div>
        
        <!-- Tweets Section -->
        <div class="tweets" id="tweets-section">
            @if($tweets->count() > 0)
                @foreach($tweets as $tweet)
                    <div class="tweet">
                        <div class="tweet-avatar">
                            <img src="{{ $tweet->user->avatar ? asset('storage/' . $tweet->user->avatar) : asset('images/default-avatar.png') }}" 
                                 alt="{{ $tweet->user->name }}'s profile picture">
                        </div>
                        <div class="tweet-content">
                            <div class="tweet-header">
                                <span class="tweet-user-name">{{ $tweet->user->name }}</span>
                                <span class="tweet-user-handle">{{ $tweet->user->username }}</span>
                                <span class="tweet-time">· {{ $tweet->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="tweet-text">
                                {{ $tweet->content }}
                            </div>
                            <div class="tweet-actions">
                                <div class="tweet-action">
                                    <i class="far fa-comment"></i>
                                    <span>{{ $tweet->comments_count ?? 0 }}</span>
                                </div>
                                <div class="tweet-action">
                                    <i class="fas fa-retweet"></i>
                                    <span>{{ $tweet->retweets_count ?? 0 }}</span>
                                </div>
                                <div class="tweet-action">
                                    <i class="far fa-heart"></i>
                                    <span>{{ $tweet->likes_count ?? 0 }}</span>
                                </div>
                                <div class="tweet-action">
                                    <i class="fas fa-share-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Pagination -->
                <div class="pagination">
                    {{ $tweets->links() }}
                </div>
            @else
                <div class="no-tweets">
                    <p>{{ $user->username }} hasn't Tweeted yet</p>
                </div>
            @endif
        </div>
        
        <!-- Following List (Hidden by default) -->
        <div id="following-section" class="connections-list">
            <div class="connections-header">
                <a href="javascript:void(0)" class="connections-back-button" onclick="showTweetsSection()">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="connections-title">Following</div>
            </div>
            
            @if($user->following->count() > 0)
                @foreach($user->following as $following)
                    <div class="connection-item">
                        <div class="connection-avatar">
                            <img src="{{ $following->avatar ? asset('storage/' . $following->avatar) : asset('images/default-avatar.png') }}" 
                                 alt="{{ $following->name }}'s profile picture">
                        </div>
                        <div class="connection-info">
                            <div class="connection-name">{{ $following->name }}</div>
                            <div class="connection-handle">{{ $following->username }}</div>
                        </div>
                        <button class="connection-follow-button">Follow</button>
                    </div>
                @endforeach
            @else
                <div class="no-tweets">
                    <p>{{ $user->username }} isn't following anyone yet</p>
                </div>
            @endif
        </div>
        
        <!-- Followers List (Hidden by default) -->
        <div id="followers-section" class="connections-list">
            <div class="connections-header">
                <a href="javascript:void(0)" class="connections-back-button" onclick="showTweetsSection()">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="connections-title">Followers</div>
            </div>
            
            @if($user->followers->count() > 0)
                @foreach($user->followers as $follower)
                    <div class="connection-item">
                        <div class="connection-avatar">
                            <img src="{{ $follower->avatar ? asset('storage/' . $follower->avatar) : asset('images/default-avatar.png') }}" 
                                 alt="{{ $follower->name }}'s profile picture">
                        </div>
                        <div class="connection-info">
                            <div class="connection-name">{{ $follower->name }}</div>
                            <div class="connection-handle">{{ $follower->username }}</div>
                        </div>
                        <button class="connection-follow-button">Follow</button>
                    </div>
                @endforeach
            @else
                <div class="no-tweets">
                    <p>{{ $user->username }} doesn't have any followers yet</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Interactive elements
        document.querySelector('.follow-button').addEventListener('click', function() {
            this.textContent = this.textContent === 'Follow' ? 'Following' : 'Follow';
            this.style.backgroundColor = this.textContent === 'Following' ? 'transparent' : '#14171A';
            this.style.color = this.textContent === 'Following' ? '#14171A' : 'white';
            this.style.border = this.textContent === 'Following' ? '1px solid #AAB8C2' : 'none';
        });

        // Like action
        document.querySelectorAll('.fa-heart').forEach(heart => {
            heart.addEventListener('click', function() {
                this.classList.toggle('far');
                this.classList.toggle('fas');
                this.style.color = this.classList.contains('fas') ? '#E0245E' : '';
                
                const countElement = this.nextElementSibling;
                let count = parseInt(countElement.textContent);
                
                if (this.classList.contains('fas')) {
                    countElement.textContent = count + 1;
                } else {
                    countElement.textContent = count - 1;
                }
            });
        });

        // Show following list
        document.getElementById('following-stat').addEventListener('click', function() {
            document.getElementById('tweets-section').style.display = 'none';
            document.getElementById('followers-section').style.display = 'none';
            document.getElementById('following-section').style.display = 'block';
        });

        // Show followers list
        document.getElementById('followers-stat').addEventListener('click', function() {
            document.getElementById('tweets-section').style.display = 'none';
            document.getElementById('following-section').style.display = 'none';
            document.getElementById('followers-section').style.display = 'block';
        });

        // Show tweets section
        function showTweetsSection() {
            document.getElementById('tweets-section').style.display = 'block';
            document.getElementById('following-section').style.display = 'none';
            document.getElementById('followers-section').style.display = 'none';
        }

        // Follow buttons in connections list
        document.querySelectorAll('.connection-follow-button').forEach(button => {
            button.addEventListener('click', function() {
                this.textContent = this.textContent === 'Follow' ? 'Following' : 'Follow';
                this.style.backgroundColor = this.textContent === 'Following' ? 'transparent' : '#14171A';
                this.style.color = this.textContent === 'Following' ? '#14171A' : 'white';
                this.style.border = this.textContent === 'Following' ? '1px solid #AAB8C2' : 'none';
            });
        });
    </script>
</body>
</html>