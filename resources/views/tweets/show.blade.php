<!-- resources/views/tweets/show.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $tweet->user->name }} on Tweeter</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1DA1F2;
            --text-color: #14171A;
            --secondary-text: #657786;
            --border-color: #E1E8ED;
            --bg-color: #F5F8FA;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .container {
            display: grid;
            grid-template-columns: 275px 1fr 350px;
            min-height: 100vh;
            max-width: 1280px;
            margin: 0 auto;
        }

        .sidebar {
            padding: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            border-right: 1px solid var(--border-color);
            background-color: var(--white);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 30px;
            padding-left: 15px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 9999px;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            color: var(--text-color);
        }

        .nav-item:hover {
            background-color: rgba(29, 161, 242, 0.1);
        }

        .nav-item.active {
            font-weight: 600;
        }

        .nav-icon {
            margin-right: 15px;
        }

        .main-content {
            border-right: 1px solid var(--border-color);
            background-color: var(--white);
        }

        .header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
        }

        .tweet-detail {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            background-color: var(--white);
        }

        .tweet-detail .tweet-content {
            font-size: 1.5rem;
            margin: 20px 0;
            line-height: 1.8;
        }

        .tweet-header {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 12px;
        }

        .tweet-image {
            max-width: 100%;
            border-radius: 16px;
            margin: 10px 0;
        }

        .tweet-metadata {
            color: var(--secondary-text);
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .back-button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            cursor: pointer;
            border: none;
            background: none;
            color: var(--text-color);
            font-size: 1.1rem;
        }

        .tweet-stats {
            display: flex;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            color: var(--secondary-text);
        }

        .tweet-actions {
            display: flex;
            justify-content: space-between;
            max-width: 425px;
            margin-top: 15px;
        }

        .action-btn {
            color: var(--secondary-text);
            display: flex;
            align-items: center;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            transition: color 0.2s;
        }

        .action-btn:hover {
            color: var(--primary-color);
        }

        .liked {
            color: #e0245e !important;
        }

        .retweeted {
            color: #17bf63 !important;
        }

        .compose-input {
            width: 100%;
            border: none;
            resize: none;
            font-size: 1.2rem;
            margin-bottom: 15px;
            font-family: inherit;
            padding: 10px 0;
        }

        .compose-input:focus {
            outline: none;
        }

        .tweet-btn {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 9999px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .comment {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .right-sidebar {
            padding: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .search-bar {
            background-color: var(--bg-color);
            border-radius: 9999px;
            padding: 12px 20px;
            margin-bottom: 20px;
        }

        .search-input {
            width: 100%;
            border: none;
            background: none;
            font-size: 1rem;
        }

        .search-input:focus {
            outline: none;
        }

        .trending-section {
            background-color: var(--bg-color);
            border-radius: 15px;
            padding: 15px;
        }

        .trending-header {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .trending-item {
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color);
        }

        @media (max-width: 1200px) {
            .container {
                grid-template-columns: 88px 1fr 350px;
            }

            .nav-text {
                display: none;
            }

            .logo {
                padding-left: 0;
                text-align: center;
            }
        }

        @media (max-width: 850px) {
            .container {
                grid-template-columns: 88px 1fr;
            }

            .right-sidebar {
                display: none;
            }
        }

        @media (max-width: 500px) {
            .container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }
        }

        .tweet-user-link {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: inherit;
}

.tweet-user-link:hover {
    text-decoration: underline;
}

        .tweet-avatar-img {
    width: 50px; /* Set fixed width */
    height: 50px; /* Set fixed height */
    border-radius: 50%; /* Make it circular */
    object-fit: cover; /* Prevent distortion */
}

.tweet-image {
    max-width: 100%; /* Ensure it fits within the container */
    border-radius: 10px; /* Add rounded corners */
    margin-top: 10px; /* Add spacing */
}


    </style>
</head>
<body>
    <div class="container">
        <!-- Left Sidebar -->
        <aside class="sidebar">
            <div class="logo">Tweeter</div>
            <nav>
                <a href="{{ route('tweets.index') }}" class="nav-item">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">Home</span>
                </a>
                <a href="#" class="nav-item">
                    <span class="nav-icon">🔍</span>
                    <span class="nav-text">Explore</span>
                </a>
                <a href="#" class="nav-item">
                    <span class="nav-icon">🔔</span>
                    <span class="nav-text">Notifications</span>
                </a>
                <a href="#" class="nav-item">
                    <span class="nav-icon">✉️</span>
                    <span class="nav-text">Messages</span>
                </a>
                <a href="#" class="nav-item">
                    <span class="nav-icon">👤</span>
                    <span class="nav-text">Profile</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <button class="back-button" onclick="history.back()">
                    ← <span>Tweet</span>
                </button>
            </header>


<article class="tweet-detail">
    <div class="tweet-header">
        <a href="{{ route('profile.show', $tweet->user->username) }}" class="tweet-user-link">
            <img src="{{ $tweet->user->avatar ? asset('storage/' . $tweet->user->avatar) : asset('images/default-avatar.png') }}" 
                 alt="User Avatar" class="tweet-avatar-img">
        </a>
        <div class="tweet-user-info">
            <a href="{{ route('profile.show', $tweet->user->username) }}" class="tweet-user-link">
                <span class="tweet-name">{{ $tweet->user->name }}</span>
                <span class="tweet-username">{{ $tweet->user->username }}</span>
            </a>
        </div>
    </div>


                <div class="tweet-content">
                    {{ $tweet->content }}
                </div>

                @if($tweet->image)
                    <img src="{{ asset('storage/' . $tweet->image) }}" alt="Tweet image" class="tweet-image">
                @endif

                @if($tweet->hashtags->count() > 0)
                    <div class="hashtags">
                        @foreach($tweet->hashtags as $hashtag)
                            <a href="{{ route('hashtags.show', $hashtag->name) }}" class="hashtag">
                                #{{ $hashtag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="tweet-metadata">
                    {{ $tweet->created_at->format('g:i A · M d, Y') }}
                </div>

                <div class="tweet-stats">
                    <div class="tweet-stat">
                        <span>{{ $tweet->comments_count }}</span>
                        <span>Comments</span>
                    </div>
                    <div class="tweet-stat">
                        <span>{{ $tweet->retweets_count }}</span>
                        <span>Retweets</span>
                    </div>
                    <div class="tweet-stat">
                        <span>{{ $tweet->likes_count }}</span>
                        <span>Likes</span>
                    </div>
                </div>

                <div class="tweet-actions">
                        <button class="action-btn like-btn" 
                                data-tweet-id="{{ $tweet->id }}" 
                                data-liked="{{ auth()->check() && $tweet->likes->contains('user_id', auth()->id()) ? 'true' : 'false' }}"
                                aria-label="Like tweet">
                            <span class="action-icon">{{ auth()->check() && $tweet->likes->contains('user_id', auth()->id()) ? '❤️' : '🤍' }}</span>
                            <span class="likes-count">{{ $tweet->likes_count }}</span>
                        </button>

                        <button class="action-btn retweet-btn" 
        data-tweet-id="{{ $tweet->id }}"
        data-retweeted="{{ auth()->check() && $tweet->retweets->contains('user_id', auth()->id()) ? 'true' : 'false' }}"
        aria-label="Retweet">
    <span class="action-icon">🔄</span>
    <span class="retweets-count">{{ $tweet->retweets_count ?? 0 }}</span>
</button>


                        <button class="action-btn comment-btn" 
                                onclick="window.location='{{ route('tweets.show', $tweet->id) }}'"
                                aria-label="View comments">
                         <span class="action-icon">💬</span>
                         <span class="comments-count">{{ $tweet->comments_count }}</span>
                        </button>
                    </div>

                <!-- Comment Form -->
                <div class="comment-form">
                    <form action="{{ route('tweets.storeComment', $tweet) }}" method="POST" id="comment-form">
                        @csrf
                        <textarea 
                            class="compose-input" 
                            name="content" 
                            placeholder="Tweet your reply" 
                            rows="2"
                            required
                        ></textarea>
                        <div class="compose-actions">
                            <button type="submit" class="tweet-btn">Reply</button>
                        </div>
                    </form>
                </div>

                <!-- Comments Section -->
                <div class="comments-section">
                    @foreach($tweet->comments->sortByDesc('created_at') as $comment)
                        <article class="comment">
                            <div class="tweet-header">
                            <img src="{{ $comment->user->avatar ? asset('storage/' . $comment->user->avatar) : asset('images/default-avatar.png') }}" 
                            alt="User Avatar" class="tweet-avatar-img">
                                <div class="tweet-user-info">
                                    <span class="tweet-name">{{ $comment->user->name }}</span>
                                    <span class="tweet-username">{{ $comment->user->username }}</span>
                                    <span class="tweet-time">· {{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="tweet-content">
                                {{ $comment->content }}
                            </div>
                        </article>
                    @endforeach
                </div>
            </article>
        </main>

        <!-- Right Sidebar -->
        <aside class="right-sidebar">
            <div class="search-bar">    
                <input type="text" class="search-input" placeholder="Search Tweeter">
            </div>
            <div class="trending-section">
                <h3 class="trending-header">Trends for you</h3>
                @foreach ($trendingTopics as $topic)
                    <div class="trending-item">
                        <div class="trending-topic">#{{ $topic->name }}</div>
                        <div class="trending-tweets-count">{{ $topic->count }} Tweets</div>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>

    <script>
        // Handle comment form submission
        document.getElementById('comment-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (!response.ok) throw new Error('Comment submission failed');

                // Reload the page to show the new comment
                window.location.reload();
            } catch (error) {
                console.error('Error:', error);
                alert('Error posting comment. Please try again.');
            }
        });




        
    </script>


<script type="module" src="{{ asset('js/birdsy.js') }}"></script>
    <script>
    const tweetStoreUrl = "{{ route('tweets.store') }}";
</script>

</body>
</html>